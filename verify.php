<?php
/**
 * Email Verification Page
 * PatmoGPS Tanzania
 */
require_once __DIR__ . '/bootstrap.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(APP_URL . '/dashboard.php');
}

$errors = [];
$success = false;
$token = $_GET['token'] ?? '';
$user_id = $_GET['user_id'] ?? '';

if ($token && $user_id) {
    try {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND verification_token = ? AND email_verified = 0");
        $stmt->execute([$user_id, $token]);
        $user = $stmt->fetch();

        if ($user) {
            // Verify the email
            $stmt = $pdo->prepare("UPDATE users SET email_verified = 1, verification_token = NULL WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = true;
            set_flash_message('success', 'Email verified successfully! You can now log in.');
            login_user($user_id, false);
            redirect(APP_URL . '/dashboard.php');
        } else {
            $errors[] = 'Invalid or expired verification token.';
        }
    } catch (PDOException $e) {
        log_error('Database error during email verification: ' . $e->getMessage());
        $errors[] = 'A system error occurred. Please try again later.';
    }
} else {
    $errors[] = 'No verification token provided.';
}

$page_title = get_page_title('Verify Your Email');
$page_description = 'Verify your email address to activate your PatmoGPS Tanzania account.';
$body_class = 'verify-email-page';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .error { color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem; }
        .success { color: #22c55e; font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body class="<?php echo htmlspecialchars($body_class); ?> bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Email Verification</h1>

        <?php if ($success): ?>
            <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-6">
                <p class="text-green-700">Email verified successfully! Redirecting to dashboard...</p>
            </div>
        <?php elseif (!empty($errors)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6">
                <?php foreach ($errors as $error): ?>
                    <p class="text-red-700"><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <p class="text-center text-sm text-gray-600">
            <a href="/resend-verification.php" class="text-blue-600 hover:underline">Resend verification email</a> | 
            <a href="/login.php" class="text-blue-600 hover:underline">Back to login</a>
        </p>
    </div>
</body>
</html>