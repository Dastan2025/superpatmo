<?php
/**
 * Resend Verification Email Page
 * PatmoGPS Tanzania
 */
require_once __DIR__ . '/bootstrap.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(APP_URL . '/dashboard.php');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf_token)) {
        $errors[] = 'Security token mismatch. Please try again.';
    } elseif (empty($email)) {
        $errors[] = 'Email address is required.';
    } elseif (!validate_email($email)) {
        $errors[] = 'Please enter a valid email address.';
    } else {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND email_verified = 0");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                if (send_verification_email($user['id'], $email)) {
                    $success = true;
                    set_flash_message('success', 'Verification email sent successfully. Please check your inbox.');
                } else {
                    $errors[] = 'Failed to send verification email. Please try again or contact support.';
                }
            } else {
                $errors[] = 'No unverified account found with this email address.';
            }
        } catch (PDOException $e) {
            log_error('Database error during resend verification: ' . $e->getMessage());
            $errors[] = 'A system error occurred. Please try again later.';
        }
    }
}

$page_title = get_page_title('Resend Verification Email');
$page_description = 'Resend the verification email to activate your PatmoGPS Tanzania account.';
$body_class = 'resend-verification-page';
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
        .input-focus { transition: all 0.3s ease; }
        .input-focus:focus { ring: 2px solid #3b82f6; border-color: #3b82f6; }
    </style>
</head>
<body class="<?php echo htmlspecialchars($body_class); ?> bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Resend Verification Email</h1>

        <?php if ($success): ?>
            <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-6">
                <p class="text-green-700">Verification email sent successfully! Please check your inbox.</p>
            </div>
        <?php elseif (!empty($errors)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6">
                <?php foreach ($errors as $error): ?>
                    <p class="text-red-700"><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars(APP_URL . '/resend-verification.php'); ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
            
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" id="email" name="email" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       required />
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-300">
                Resend Email
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            <a href="/login.php" class="text-blue-600 hover:underline">Back to login</a>
        </p>
    </div>
</body>
</html>