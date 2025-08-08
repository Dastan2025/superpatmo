<?php
/**
 * Login Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(APP_URL . '/dashboard.php');
}

$errors = [];
$email = '';
$remember = false;

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $errors[] = 'Security token mismatch. Please try again.';
    } else {
        // Validate input
        if (empty($email)) {
            $errors[] = 'Email address is required.';
        } elseif (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required.';
        }
        
        // Check rate limiting
        if (!check_login_attempts($email)) {
            $errors[] = 'Too many failed login attempts. Please try again in 15 minutes.';
        }
        
        if (empty($errors)) {
            try {
                $pdo = get_db_connection();
                $stmt = $pdo->prepare("SELECT id, password_hash, full_name, status, email_verified FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && verify_password($password, $user['password_hash'])) {
                    // Check user status
                    if ($user['status'] !== 'active') {
                        $errors[] = 'Your account has been suspended. Please contact support.';
                    } elseif (!$user['email_verified'] && FEATURE_EMAIL_VERIFICATION) {
                        $errors[] = 'Please verify your email address before logging in. <a href="/resend-verification.php?email=' . urlencode($email) . '">Resend verification email</a>';
                    } else {
                        // Successful login
                        login_user($user['id'], $remember);
                        record_login_attempt($email, true);
                        
                        // Log successful login
                        try {
                            $stmt = $pdo->prepare("INSERT INTO login_attempts (ip_address, email, user_agent, success) VALUES (?, ?, ?, TRUE)");
                            $stmt->execute([
                                $_SERVER['REMOTE_ADDR'],
                                $email,
                                $_SERVER['HTTP_USER_AGENT'] ?? ''
                            ]);
                        } catch (Exception $e) {
                            log_error('Failed to log login attempt: ' . $e->getMessage());
                        }
                        
                        // Set welcome message
                        set_flash_message('success', 'Welcome back, ' . htmlspecialchars($user['full_name']) . '!');
                        
                        // Redirect to intended page or dashboard
                        $redirect_to = $_SESSION['redirect_after_login'] ?? '/dashboard.php';
                        unset($_SESSION['redirect_after_login']);
                        redirect(APP_URL . $redirect_to);
                    }
                } else {
                    // Invalid credentials
                    $errors[] = 'Invalid email address or password.';
                    record_login_attempt($email, false);
                    
                    // Log failed login attempt
                    try {
                        $stmt = $pdo->prepare("INSERT INTO login_attempts (ip_address, email, user_agent, success) VALUES (?, ?, ?, FALSE)");
                        $stmt->execute([
                            $_SERVER['REMOTE_ADDR'],
                            $email,
                            $_SERVER['HTTP_USER_AGENT'] ?? ''
                        ]);
                    } catch (Exception $e) {
                        log_error('Failed to log failed login attempt: ' . $e->getMessage());
                    }
                }
            } catch (PDOException $e) {
                log_error('Database error during login: ' . $e->getMessage());
                $errors[] = 'A system error occurred. Please try again later.';
            }
        }
    }
}

// Set page data
$page_title = get_page_title('Login - Access Your GPS Tracking Dashboard');
$page_description = 'Login to your PatmoGPS Tanzania account to access real-time vehicle tracking, fleet management tools, and comprehensive reporting features.';
$page_keywords = 'PatmoGPS login, GPS tracking login, fleet management dashboard, vehicle tracking access Tanzania';
$body_class = 'login-page';

// Render the login page
render_view('auth/login', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class,
    'errors' => $errors,
    'email' => $email,
    'remember' => $remember,
    'csrf_token' => generate_csrf_token()
]);
