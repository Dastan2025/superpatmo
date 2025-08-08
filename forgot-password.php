<?php
/**
 * Forgot Password Page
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
$success = false;
$email = '';

// Handle forgot password form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $errors[] = 'Security token mismatch. Please try again.';
    } else {
        // Validate email
        if (empty($email)) {
            $errors[] = 'Email address is required.';
        } elseif (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        // Check rate limiting for password reset attempts
        if (!check_login_attempts('reset_' . $email, 3, 3600)) { // 3 attempts per hour
            $errors[] = 'Too many password reset attempts. Please try again later.';
        }
        
        if (empty($errors)) {
            try {
                $pdo = get_db_connection();
                $stmt = $pdo->prepare("SELECT id, email, full_name, status FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user) {
                    // Check if account is active
                    if ($user['status'] === 'active') {
                        // Always show success message for security (prevent email enumeration)
                        $success = true;
                        
                        // Send password reset email
                        if (send_password_reset_email($user['id'], $user['email'])) {
                            record_login_attempt('reset_' . $email, true);
                            log_error('Password reset requested for user: ' . $user['email'], [
                                'user_id' => $user['id'],
                                'ip' => $_SERVER['REMOTE_ADDR']
                            ]);
                        } else {
                            record_login_attempt('reset_' . $email, false);
                            log_error('Failed to send password reset email for: ' . $user['email'], [
                                'user_id' => $user['id']
                            ]);
                        }
                    } else {
                        // Account not active, but still show success for security
                        $success = true;
                        record_login_attempt('reset_' . $email, false);
                        log_error('Password reset attempted for inactive account: ' . $user['email'], [
                            'user_id' => $user['id'],
                            'status' => $user['status']
                        ]);
                    }
                } else {
                    // User not found, but still show success for security (prevent email enumeration)
                    $success = true;
                    record_login_attempt('reset_' . $email, false);
                    log_error('Password reset attempted for non-existent email: ' . $email, [
                        'ip' => $_SERVER['REMOTE_ADDR']
                    ]);
                }
                
            } catch (PDOException $e) {
                log_error('Database error during password reset: ' . $e->getMessage());
                $errors[] = 'A system error occurred. Please try again later.';
            }
        }
    }
}

// Set page data
$page_title = get_page_title('Forgot Password - Reset Your Account Password');
$page_description = 'Reset your PatmoGPS Tanzania account password. Enter your email address to receive password reset instructions and regain access to your GPS tracking dashboard.';
$page_keywords = 'PatmoGPS password reset, forgot password, account recovery, GPS tracking login help Tanzania';
$body_class = 'forgot-password-page';

// Render the forgot password page
render_view('auth/forgot-password', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class,
    'errors' => $errors,
    'success' => $success,
    'email' => $email,
    'csrf_token' => generate_csrf_token()
]);
