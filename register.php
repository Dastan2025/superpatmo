<?php
/**
 * Registration Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 * Refactored with improved UX/UI
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Define FEATURE_EMAIL_VERIFICATION if not already defined
if (!defined('FEATURE_EMAIL_VERIFICATION')) {
    define('FEATURE_EMAIL_VERIFICATION', false); // Set to true if email verification is required
}

// Redirect if already logged in
if (is_logged_in()) {
    redirect(APP_URL . '/dashboard.php');
}

$errors = [];
$success = false;
$form_data = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'company' => '',
    'password' => '',
    'confirm_password' => '',
    'agree_terms' => false,
    'newsletter' => false
];

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and collect form data
    $form_data['full_name'] = sanitize_input($_POST['full_name'] ?? '');
    $form_data['email'] = sanitize_input($_POST['email'] ?? '');
    $form_data['phone'] = sanitize_input($_POST['phone'] ?? '');
    $form_data['company'] = sanitize_input($_POST['company'] ?? '');
    $form_data['password'] = $_POST['password'] ?? '';
    $form_data['confirm_password'] = $_POST['confirm_password'] ?? '';
    $form_data['agree_terms'] = isset($_POST['agree_terms']);
    $form_data['newsletter'] = isset($_POST['newsletter']);
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $errors[] = 'Security token mismatch. Please try again.';
    } else {
        // Validate full name
        if (empty($form_data['full_name'])) {
            $errors[] = 'Full name is required.';
        } elseif (strlen($form_data['full_name']) < 2) {
            $errors[] = 'Full name must be at least 2 characters long.';
        } elseif (strlen($form_data['full_name']) > 255) {
            $errors[] = 'Full name must be less than 255 characters.';
        } elseif (!preg_match('/^[a-zA-Z\s\'-]+$/', $form_data['full_name'])) {
            $errors[] = 'Full name can only contain letters, spaces, hyphens, and apostrophes.';
        }
        
        // Validate email
        if (empty($form_data['email'])) {
            $errors[] = 'Email address is required.';
        } elseif (!validate_email($form_data['email'])) {
            $errors[] = 'Please enter a valid email address.';
        } else {
            try {
                $pdo = get_db_connection();
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$form_data['email']]);
                if ($stmt->fetch()) {
                    $errors[] = 'An account with this email address already exists. <a href="/login.php">Login instead</a>?';
                }
            } catch (PDOException $e) {
                log_error('Database error during email check: ' . $e->getMessage());
                $errors[] = 'A system error occurred. Please try again later.';
            }
        }
        
        // Validate phone number (optional but if provided must be valid)
        if (!empty($form_data['phone'])) {
            if (!validate_phone_number($form_data['phone'])) {
                $errors[] = 'Please enter a valid Tanzanian phone number (e.g., +255712345678 or 0712345678).';
            }
        }
        
        // Validate company (optional)
        if (!empty($form_data['company']) && strlen($form_data['company']) > 255) {
            $errors[] = 'Company name must be less than 255 characters.';
        }
        
        // Validate password
        if (empty($form_data['password'])) {
            $errors[] = 'Password is required.';
        } else {
            $password_errors = validate_password_strength($form_data['password']);
            $errors = array_merge($errors, $password_errors);
        }
        
        // Validate password confirmation
        if ($form_data['password'] !== $form_data['confirm_password']) {
            $errors[] = 'Passwords do not match.';
        }
        
        // Validate terms agreement
        if (!$form_data['agree_terms']) {
            $errors[] = 'You must agree to the Terms of Service and Privacy Policy.';
        }
        
        // If no errors, create the account
        if (empty($errors)) {
            try {
                $pdo = get_db_connection();
                $pdo->beginTransaction();
                
                // Hash password
                $password_hash = hash_password($form_data['password']);
                
                // Format phone number if provided
                $phone = !empty($form_data['phone']) ? format_phone_number($form_data['phone']) : null;
                
                // Generate username from email
                $username = explode('@', $form_data['email'])[0];
                
                // Insert user
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, password_hash, full_name, phone, company, email_verified, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')
                ");
                $stmt->execute([
                    $username,
                    $form_data['email'],
                    $password_hash, // Keep backward compatibility with 'password' field
                    $password_hash,
                    $form_data['full_name'],
                    $phone,
                    $form_data['company'],
                    !FEATURE_EMAIL_VERIFICATION
                ]);
                
                $user_id = $pdo->lastInsertId();
                
                // Create user profile
                $stmt = $pdo->prepare("
                    INSERT INTO user_profiles (user_id, notification_email) 
                    VALUES (?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    $form_data['newsletter']
                ]);
                
                $pdo->commit();
                
                // Send verification email if enabled
                if (FEATURE_EMAIL_VERIFICATION) {
                    if (send_verification_email($user_id, $form_data['email'])) {
                        set_flash_message('info', 
                            'Registration successful! Please check your email and click the verification link to activate your account.'
                        );
                    } else {
                        set_flash_message('warning', 
                            'Registration successful, but we couldn\'t send the verification email. Please contact support.'
                        );
                    }
                    redirect(APP_URL . '/login.php');
                } else {
                    // Auto-login if email verification is disabled
                    login_user($user_id, false);
                    set_flash_message('success', 'Welcome to PatmoGPS Tanzania! Your account has been created successfully.');
                    redirect(APP_URL . '/dashboard.php');
                }
                
            } catch (PDOException $e) {
                $pdo->rollback();
                log_error('Database error during registration: ' . $e->getMessage(), [
                    'email' => $form_data['email'],
                    'full_name' => $form_data['full_name']
                ]);
                $errors[] = 'A system error occurred during registration. Please try again later.';
            }
        }
    }
}

// Set page data
$page_title = get_page_title('Register - Start Your GPS Tracking Journey');
$page_description = 'Create your PatmoGPS Tanzania account to access advanced GPS tracking solutions, fleet management tools, and comprehensive vehicle monitoring services.';
$page_keywords = 'PatmoGPS registration, GPS tracking signup, fleet management account, vehicle tracking registration Tanzania';
$body_class = 'register-page';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-color: #764ba2;
            --success-color: #22c55e;
            --danger-color: #dc2626;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --light-color: #f8fafc;
            --dark-color: #1e293b;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-radius-sm: 0.125rem;
            --border-radius-md: 0.375rem;
            --border-radius-lg: 0.5rem;
            --border-radius-xl: 0.75rem;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .error { 
            color: var(--danger-color); 
            font-size: 0.875rem; 
            margin-top: 0.25rem; 
        }
        .valid { 
            border-color: var(--success-color); 
            box-shadow: 0 0 0 1px var(--success-color);
        }
        .invalid { 
            border-color: var(--danger-color); 
            box-shadow: 0 0 0 1px var(--danger-color);
        }
        .input-focus { 
            transition: all 0.3s ease; 
        }
        .input-focus:focus { 
            ring: 2px solid var(--primary-color); 
            border-color: var(--primary-color); 
            outline: none;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-1px);
        }
        
        .register-card {
            background: white;
            border-radius: var(--border-radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .floating-label {
            position: relative;
        }
        
        .floating-label input {
            padding-top: 1.5rem;
            padding-bottom: 0.5rem;
        }
        
        .floating-label label {
            position: absolute;
            left: 0.75rem;
            top: 1rem;
            color: var(--text-light);
            font-size: 0.875rem;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label {
            top: 0.25rem;
            font-size: 0.75rem;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .nav-links {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .register-card {
                margin: 1rem;
                width: calc(100% - 2rem);
            }
        }
    </style>
</head>
<body class="<?php echo htmlspecialchars($body_class); ?>">
    <!-- Navigation Header -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?php echo APP_URL; ?>/" class="text-2xl font-bold text-transparent bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text">
                        <i class="fas fa-satellite-dish mr-2"></i>
                        <?php echo APP_NAME; ?>
                    </a>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo APP_URL; ?>/" class="nav-link text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="<?php echo APP_URL; ?>/about.php" class="nav-link text-gray-700 hover:text-blue-600">
                        <i class="fas fa-info-circle"></i> About
                    </a>
                    <a href="<?php echo APP_URL; ?>/features.php" class="nav-link text-gray-700 hover:text-blue-600">
                        <i class="fas fa-star"></i> Features
                    </a>
                    <a href="<?php echo APP_URL; ?>/solutions.php" class="nav-link text-gray-700 hover:text-blue-600">
                        <i class="fas fa-lightbulb"></i> Solutions
                    </a>
                    <a href="<?php echo APP_URL; ?>/contact.php" class="nav-link text-gray-700 hover:text-blue-600">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                    <a href="<?php echo APP_URL; ?>/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="<?php echo APP_URL; ?>/" class="nav-link block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="<?php echo APP_URL; ?>/about.php" class="nav-link block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md">
                    <i class="fas fa-info-circle"></i> About
                </a>
                <a href="<?php echo APP_URL; ?>/features.php" class="nav-link block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md">
                    <i class="fas fa-star"></i> Features
                </a>
                <a href="<?php echo APP_URL; ?>/solutions.php" class="nav-link block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md">
                    <i class="fas fa-lightbulb"></i> Solutions
                </a>
                <a href="<?php echo APP_URL; ?>/contact.php" class="nav-link block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md">
                    <i class="fas fa-envelope"></i> Contact
                </a>
                <a href="<?php echo APP_URL; ?>/login.php" class="block px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center py-20 px-4 sm:px-6 lg:px-8">
        <div class="register-card w-full max-w-md p-8">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Create Your PatmoGPS Account</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6">
                <?php foreach ($errors as $error): ?>
                    <p class="text-red-700"><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="registrationForm" action="<?php echo htmlspecialchars(APP_URL . '/register.php'); ?>" method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
            
            <div class="mb-4">
                <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($form_data['full_name']); ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       required minlength="2" maxlength="255" pattern="[a-zA-Z\s\'-]+" />
                <p id="full_name_error" class="error hidden"></p>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_data['email']); ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       required />
                <p id="email_error" class="error hidden"></p>
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number (Optional)</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($form_data['phone']); ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       pattern="(\+255[67][0-9]{8}|0[67][0-9]{8})?" />
                <p id="phone_error" class="error hidden"></p>
            </div>

            <div class="mb-4">
                <label for="company" class="block text-sm font-medium text-gray-700">Company (Optional)</label>
                <input type="text" id="company" name="company" value="<?php echo htmlspecialchars($form_data['company']); ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       maxlength="255" />
                <p id="company_error" class="error hidden"></p>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       required minlength="8" />
                <p id="password_error" class="error hidden"></p>
            </div>

            <div class="mb-4">
                <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm input-focus"
                       required />
                <p id="confirm_password_error" class="error hidden"></p>
            </div>

            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" id="agree_terms" name="agree_terms" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm" 
                           <?php echo $form_data['agree_terms'] ? 'checked' : ''; ?> required />
                    <span class="ml-2 text-sm text-gray-600">
                        I agree to the <a href="/terms" class="text-blue-600 hover:underline">Terms of Service</a> 
                        and <a href="/privacy" class="text-blue-600 hover:underline">Privacy Policy</a>
                    </span>
                </label>
                <p id="agree_terms_error" class="error hidden"></p>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" id="newsletter" name="newsletter" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm" 
                           <?php echo $form_data['newsletter'] ? 'checked' : ''; ?> />
                    <span class="ml-2 text-sm text-gray-600">
                        Subscribe to our newsletter for updates and promotions
                    </span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-300">
                Create Account
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already have an account? 
            <a href="/login.php" class="text-blue-600 hover:underline">Sign in</a>
        </p>
        </div>
    </div>

    <script>
        const form = document.getElementById('registrationForm');
        const inputs = {
            full_name: document.getElementById('full_name'),
            email: document.getElementById('email'),
            phone: document.getElementById('phone'),
            company: document.getElementById('company'),
            password: document.getElementById('password'),
            confirm_password: document.getElementById('confirm_password'),
            agree_terms: document.getElementById('agree_terms')
        };
        const errors = {
            full_name: document.getElementById('full_name_error'),
            email: document.getElementById('email_error'),
            phone: document.getElementById('phone_error'),
            company: document.getElementById('company_error'),
            password: document.getElementById('password_error'),
            confirm_password: document.getElementById('confirm_password_error'),
            agree_terms: document.getElementById('agree_terms_error')
        };

        // Real-time validation
        inputs.full_name.addEventListener('input', () => {
            const value = inputs.full_name.value;
            if (!value) {
                showError('full_name', 'Full name is required.');
            } else if (value.length < 2) {
                showError('full_name', 'Full name must be at least 2 characters long.');
            } else if (value.length > 255) {
                showError('full_name', 'Full name must be less than 255 characters.');
            } else if (!/^[a-zA-Z\s'-]+$/.test(value)) {
                showError('full_name', 'Full name can only contain letters, spaces, hyphens, and apostrophes.');
            } else {
                clearError('full_name');
            }
        });

        inputs.email.addEventListener('input', () => {
            const value = inputs.email.value;
            if (!value) {
                showError('email', 'Email address is required.');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                showError('email', 'Please enter a valid email address.');
            } else {
                clearError('email');
            }
        });

        inputs.phone.addEventListener('input', () => {
            const value = inputs.phone.value;
            if (value && !/(\+255[67][0-9]{8}|0[67][0-9]{8})/.test(value)) {
                showError('phone', 'Please enter a valid Tanzanian phone number (e.g., +255712345678 or 0712345678).');
            } else {
                clearError('phone');
            }
        });

        inputs.company.addEventListener('input', () => {
            const value = inputs.company.value;
            if (value.length > 255) {
                showError('company', 'Company name must be less than 255 characters.');
            } else {
                clearError('company');
            }
        });

        inputs.password.addEventListener('input', () => {
            const value = inputs.password.value;
            if (!value) {
                showError('password', 'Password is required.');
            } else if (value.length < 8) {
                showError('password', 'Password must be at least 8 characters long.');
            } else {
                clearError('password');
            }
        });

        inputs.confirm_password.addEventListener('input', () => {
            if (inputs.confirm_password.value !== inputs.password.value) {
                showError('confirm_password', 'Passwords do not match.');
            } else {
                clearError('confirm_password');
            }
        });

        inputs.agree_terms.addEventListener('change', () => {
            if (!inputs.agree_terms.checked) {
                showError('agree_terms', 'You must agree to the Terms of Service and Privacy Policy.');
            } else {
                clearError('agree_terms');
            }
        });

        function showError(field, message) {
            errors[field].textContent = message;
            errors[field].classList.remove('hidden');
            inputs[field].classList.add('invalid');
            inputs[field].classList.remove('valid');
        }

        function clearError(field) {
            errors[field].textContent = '';
            errors[field].classList.add('hidden');
            inputs[field].classList.remove('invalid');
            inputs[field].classList.add('valid');
        }

        form.addEventListener('submit', (e) => {
            let hasErrors = false;

            // Validate all fields on submit
            Object.keys(inputs).forEach(field => {
                inputs[field].dispatchEvent(new Event('input'));
                if (field === 'agree_terms') {
                    inputs[field].dispatchEvent(new Event('change'));
                }
                if (errors[field].textContent) {
                    hasErrors = true;
                }
            });

            if (hasErrors) {
                e.preventDefault();
            }
        });
        
        // Mobile menu functionality
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            
            if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                mobileMenu.classList.add('hidden');
            }
        });
        
        // Add loading state to submit button
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating Account...';
        });
    </script>
</body>
</html>