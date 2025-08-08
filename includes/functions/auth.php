<?php
/**
 * Authentication Functions
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

if (!function_exists('hash_password')) {
    /**
     * Hash password securely using PHP's password_hash
     */
    function hash_password($password) {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536, // 64 MB
            'time_cost' => 4,       // 4 iterations
            'threads' => 3,         // 3 threads
        ]);
    }
}

if (!function_exists('verify_password')) {
    /**
     * Verify password against hash
     */
    function verify_password($password, $hash) {
        return password_verify($password, $hash);
    }
}

if (!function_exists('generate_secure_token')) {
    /**
     * Generate a secure random token
     */
    function generate_secure_token($length = 32) {
        return bin2hex(random_bytes($length));
    }
}

if (!function_exists('validate_email')) {
    /**
     * Validate email address
     */
    function validate_email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('validate_password_strength')) {
    /**
     * Validate password strength
     */
    function validate_password_strength($password) {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one special character';
        }
        
        return $errors;
    }
}

if (!function_exists('validate_phone_number')) {
    /**
     * Validate Tanzanian phone number
     */
    function validate_phone_number($phone) {
        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Check if it's a valid Tanzanian number
        if (preg_match('/^(255|0)(6[0-9]|7[0-9])[0-9]{7}$/', $phone)) {
            return true;
        }
        
        return false;
    }
}

if (!function_exists('format_phone_number')) {
    /**
     * Format Tanzanian phone number to international format
     */
    function format_phone_number($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Convert to international format
        if (substr($phone, 0, 1) === '0') {
            $phone = '255' . substr($phone, 1);
        } elseif (substr($phone, 0, 3) !== '255') {
            $phone = '255' . $phone;
        }
        
        return $phone;
    }
}

if (!function_exists('is_logged_in')) {
    /**
     * Check if user is logged in
     */
    function is_logged_in() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}

if (!function_exists('get_current_user')) {
    /**
     * Get current user data
     */
    function get_current_user() {
        if (!is_logged_in()) {
            return null;
        }
        
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("SELECT id, email, full_name, phone, company, role, email_verified, created_at FROM users WHERE id = ? AND status = 'active'");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            log_error('Failed to get current user: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('login_user')) {
    /**
     * Login user and create session
     */
    function login_user($user_id, $remember = false) {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user_id;
        $_SESSION['login_time'] = time();
        
        // Update last login
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW(), login_count = login_count + 1 WHERE id = ?");
            $stmt->execute([$user_id]);
        } catch (PDOException $e) {
            log_error('Failed to update login info: ' . $e->getMessage());
        }
        
        // Set remember me cookie if requested
        if ($remember) {
            $token = generate_secure_token(64);
            $expires = time() + (30 * 24 * 60 * 60); // 30 days
            
            try {
                $pdo = get_db_connection();
                $stmt = $pdo->prepare("INSERT INTO user_tokens (user_id, token, type, expires_at) VALUES (?, ?, 'remember', FROM_UNIXTIME(?))");
                $stmt->execute([$user_id, hash('sha256', $token), $expires]);
                
                setcookie('remember_token', $token, $expires, '/', '', true, true);
            } catch (PDOException $e) {
                log_error('Failed to create remember token: ' . $e->getMessage());
            }
        }
    }
}

if (!function_exists('logout_user')) {
    /**
     * Logout user and destroy session
     */
    function logout_user() {
        // Clear remember token if exists
        if (isset($_COOKIE['remember_token'])) {
            try {
                $pdo = get_db_connection();
                $token_hash = hash('sha256', $_COOKIE['remember_token']);
                $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE token = ? AND type = 'remember'");
                $stmt->execute([$token_hash]);
            } catch (PDOException $e) {
                log_error('Failed to clear remember token: ' . $e->getMessage());
            }
            
            setcookie('remember_token', '', time() - 3600, '/', '', true, true);
        }
        
        // Clear session
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
}

if (!function_exists('require_auth')) {
    /**
     * Require authentication - redirect if not logged in
     */
    function require_auth($redirect_to = '/login.php') {
        if (!is_logged_in()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            redirect(APP_URL . $redirect_to);
        }
    }
}

if (!function_exists('require_role')) {
    /**
     * Require specific role
     */
    function require_role($required_roles, $redirect_to = '/403.php') {
        require_auth();
        
        $user = get_current_user();
        if (!$user) {
            redirect(APP_URL . '/login.php');
        }
        
        if (is_string($required_roles)) {
            $required_roles = [$required_roles];
        }
        
        if (!in_array($user['role'], $required_roles)) {
            redirect(APP_URL . $redirect_to);
        }
    }
}

if (!function_exists('send_verification_email')) {
    /**
     * Send email verification
     */
    function send_verification_email($user_id, $email) {
        $token = generate_secure_token(64);
        $expires = time() + (24 * 60 * 60); // 24 hours
        
        try {
            $pdo = get_db_connection();
            
            // Delete old tokens
            $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE user_id = ? AND type = 'email_verification'");
            $stmt->execute([$user_id]);
            
            // Insert new token
            $stmt = $pdo->prepare("INSERT INTO user_tokens (user_id, token, type, expires_at) VALUES (?, ?, 'email_verification', FROM_UNIXTIME(?))");
            $stmt->execute([$user_id, hash('sha256', $token), $expires]);
            
            // Create verification URL
            $verification_url = APP_URL . "/verify-email.php?token=" . urlencode($token);
            
            // Email content
            $subject = APP_NAME . " - Email Verification Required";
            $message = "
                <h2>Email Verification Required</h2>
                <p>Thank you for registering with " . APP_NAME . "!</p>
                <p>Please click the link below to verify your email address:</p>
                <p><a href='{$verification_url}' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verify Email</a></p>
                <p>If the button doesn't work, copy and paste this link into your browser:</p>
                <p>{$verification_url}</p>
                <p>This link will expire in 24 hours.</p>
                <hr>
                <p><small>If you didn't create an account, please ignore this email.</small></p>
            ";
            
            return send_email($email, $subject, $message);
            
        } catch (PDOException $e) {
            log_error('Failed to create verification token: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('send_password_reset_email')) {
    /**
     * Send password reset email
     */
    function send_password_reset_email($user_id, $email) {
        $token = generate_secure_token(64);
        $expires = time() + (60 * 60); // 1 hour
        
        try {
            $pdo = get_db_connection();
            
            // Delete old tokens
            $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE user_id = ? AND type = 'password_reset'");
            $stmt->execute([$user_id]);
            
            // Insert new token
            $stmt = $pdo->prepare("INSERT INTO user_tokens (user_id, token, type, expires_at) VALUES (?, ?, 'password_reset', FROM_UNIXTIME(?))");
            $stmt->execute([$user_id, hash('sha256', $token), $expires]);
            
            // Create reset URL
            $reset_url = APP_URL . "/reset-password.php?token=" . urlencode($token);
            
            // Email content
            $subject = APP_NAME . " - Password Reset Request";
            $message = "
                <h2>Password Reset Request</h2>
                <p>We received a request to reset your password for your " . APP_NAME . " account.</p>
                <p>Click the link below to reset your password:</p>
                <p><a href='{$reset_url}' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p>
                <p>If the button doesn't work, copy and paste this link into your browser:</p>
                <p>{$reset_url}</p>
                <p>This link will expire in 1 hour.</p>
                <hr>
                <p><small>If you didn't request this, please ignore this email. Your password will remain unchanged.</small></p>
            ";
            
            return send_email($email, $subject, $message);
            
        } catch (PDOException $e) {
            log_error('Failed to create reset token: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('send_email')) {
    /**
     * Send email using configured method
     */
    function send_email($to, $subject, $message, $from = null) {
        if (!$from) {
            $from = COMPANY_EMAIL_MAIN;
        }
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . APP_NAME . ' <' . $from . '>',
            'Reply-To: ' . $from,
            'X-Mailer: PHP/' . phpversion()
        ];
        
        try {
            return mail($to, $subject, $message, implode("\r\n", $headers));
        } catch (Exception $e) {
            log_error('Failed to send email: ' . $e->getMessage(), [
                'to' => $to,
                'subject' => $subject
            ]);
            return false;
        }
    }
}

if (!function_exists('cleanup_expired_tokens')) {
    /**
     * Cleanup expired tokens (should be called periodically)
     */
    function cleanup_expired_tokens() {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("DELETE FROM user_tokens WHERE expires_at < NOW()");
            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            log_error('Failed to cleanup expired tokens: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('check_login_attempts')) {
    /**
     * Check and limit login attempts
     */
    function check_login_attempts($identifier, $max_attempts = 5, $lockout_time = 900) { // 15 minutes
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = "login_attempts_{$ip}_{$identifier}";
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'last_attempt' => 0];
        }
        
        $attempts = $_SESSION[$key];
        
        // Reset if lockout time has passed
        if (time() - $attempts['last_attempt'] > $lockout_time) {
            $_SESSION[$key] = ['count' => 0, 'last_attempt' => 0];
            return true;
        }
        
        // Check if locked out
        if ($attempts['count'] >= $max_attempts) {
            return false;
        }
        
        return true;
    }
}

if (!function_exists('record_login_attempt')) {
    /**
     * Record failed login attempt
     */
    function record_login_attempt($identifier, $success = false) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = "login_attempts_{$ip}_{$identifier}";
        
        if ($success) {
            // Clear attempts on successful login
            unset($_SESSION[$key]);
        } else {
            // Increment failed attempts
            if (!isset($_SESSION[$key])) {
                $_SESSION[$key] = ['count' => 0, 'last_attempt' => 0];
            }
            
            $_SESSION[$key]['count']++;
            $_SESSION[$key]['last_attempt'] = time();
        }
    }
}

if (!function_exists('asset')) {
    /**
     * Generate asset URL with versioning
     */
    function asset($path) {
        $full_path = ASSETS_PATH . '/' . ltrim($path, '/');
        $url = ASSETS_URL . '/' . ltrim($path, '/');
        
        // Add version parameter if file exists
        if (file_exists($full_path)) {
            $url .= '?v=' . filemtime($full_path);
        }
        
        return $url;
    }
}
?>
