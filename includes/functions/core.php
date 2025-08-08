<?php
/**
 * Core Functions
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

if (!function_exists('sanitize_input')) {
    function sanitize_input($data) {
        if (is_array($data)) {
            return array_map('sanitize_input', $data);
        }
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}

if (!function_exists('redirect')) {
    function redirect($url, $permanent = false) {
        $status_code = $permanent ? 301 : 302;
        header("Location: $url", true, $status_code);
        exit();
    }
}

if (!function_exists('asset_url')) {
    function asset_url($path = '') {
        return ASSETS_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('img_url')) {
    function img_url($path = '') {
        return IMG_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('css_url')) {
    function css_url($path = '') {
        return CSS_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('js_url')) {
    function js_url($path = '') {
        return JS_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('get_page_title')) {
    function get_page_title($title = '', $separator = ' - ') {
        if (empty($title)) {
            return SITE_TITLE;
        }
        return $title . $separator . APP_NAME;
    }
}

if (!function_exists('is_maintenance_mode')) {
    function is_maintenance_mode() {
        return FEATURE_MAINTENANCE_MODE || file_exists(ROOT_PATH . '/maintenance.lock');
    }
}

if (!function_exists('format_phone')) {
    function format_phone($phone) {
        return str_replace(['+', ' ', '-', '(', ')'], '', $phone);
    }
}

if (!function_exists('whatsapp_url')) {
    function whatsapp_url($phone, $message = '') {
        $clean_phone = format_phone($phone);
        $url = "https://wa.me/{$clean_phone}";
        if (!empty($message)) {
            $url .= "?text=" . urlencode($message);
        }
        return $url;
    }
}

if (!function_exists('get_current_year')) {
    function get_current_year() {
        return date('Y');
    }
}

if (!function_exists('get_current_page')) {
    function get_current_page() {
        return basename($_SERVER['PHP_SELF'], '.php');
    }
}

if (!function_exists('is_active_page')) {
    function is_active_page($page) {
        $current = get_current_page();
        if (is_array($page)) {
            return in_array($current, $page);
        }
        return $current === $page;
    }
}

if (!function_exists('truncate_text')) {
    function truncate_text($text, $length = 150, $suffix = '...') {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $format = 'M j, Y') {
        return date($format, is_string($date) ? strtotime($date) : $date);
    }
}

if (!function_exists('generate_csrf_token')) {
    function generate_csrf_token() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('set_flash_message')) {
    function set_flash_message($type, $message) {
        $_SESSION['flash_messages'][] = [
            'type' => $type,
            'message' => $message
        ];
    }
}

if (!function_exists('get_flash_messages')) {
    function get_flash_messages() {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $messages;
    }
}

if (!function_exists('dd')) {
    function dd(...$vars) {
        if (!DEBUG_MODE) {
            return;
        }
        
        echo '<pre style="background: #000; color: #fff; padding: 20px; margin: 20px 0; border-radius: 5px; font-family: monospace;">';
        foreach ($vars as $var) {
            var_dump($var);
            echo "\n" . str_repeat('-', 50) . "\n";
        }
        echo '</pre>';
        die();
    }
}

if (!function_exists('log_error')) {
    function log_error($message, $context = []) {
        $log_message = '[' . date('Y-m-d H:i:s') . '] ' . $message;
        if (!empty($context)) {
            $log_message .= ' Context: ' . json_encode($context);
        }
        $log_message .= "\n";
        
        $log_file = STORAGE_PATH . '/logs/app.log';
        if (!is_dir(dirname($log_file))) {
            mkdir(dirname($log_file), 0755, true);
        }
        
        file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
    }
}

if (!function_exists('load_template')) {
    function load_template($template, $data = []) {
        $template_file = TEMPLATES_PATH . '/' . ltrim($template, '/') . '.php';
        
        if (!file_exists($template_file)) {
            log_error("Template not found: {$template}");
            return false;
        }
        
        // Extract data to variables
        if (!empty($data)) {
            extract($data, EXTR_SKIP);
        }
        
        ob_start();
        include $template_file;
        return ob_get_clean();
    }
}

if (!function_exists('render_view')) {
    function render_view($view, $data = [], $layout = 'main') {
        $view_file = VIEWS_PATH . '/' . ltrim($view, '/') . '.php';
        $layout_file = VIEWS_PATH . '/layouts/' . $layout . '.php';
        
        if (!file_exists($view_file)) {
            log_error("View not found: {$view}");
            http_response_code(404);
            echo "View not found: {$view}";
            return;
        }
        
        // Extract data to variables
        if (!empty($data)) {
            extract($data, EXTR_SKIP);
        }
        
        // Capture view content
        ob_start();
        include $view_file;
        $content = ob_get_clean();
        
        // Render with layout if exists
        if (file_exists($layout_file)) {
            include $layout_file;
        } else {
            echo $content;
        }
    }
}

if (!function_exists('get_db_connection')) {
    function get_db_connection() {
        static $pdo = null;
        
        if ($pdo === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                log_error("Database connection failed: " . $e->getMessage());
                if (DEBUG_MODE) {
                    die("Database connection failed: " . $e->getMessage());
                } else {
                    die("Database connection error. Please try again later.");
                }
            }
        }
        
        return $pdo;
    }
}
?>
