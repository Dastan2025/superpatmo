<?php
/**
 * Login Page View
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */
?>

<!-- Login Section -->
<section class="auth-section">
    <div class="auth-container">
        <div class="auth-wrapper">
            <!-- Left side - Branding -->
            <div class="auth-brand">
                <div class="brand-content">
                    <div class="brand-logo">
                        <i class="fas fa-satellite-dish"></i>
                    </div>
                    <h1><?= APP_NAME ?></h1>
                    <p><?= COMPANY_SLOGAN ?></p>
                    <div class="brand-features">
                        <div class="feature-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Real-time Tracking</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure & Reliable</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-clock"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                </div>
                <div class="auth-bg-animation">
                    <div class="floating-shape shape-1"></div>
                    <div class="floating-shape shape-2"></div>
                    <div class="floating-shape shape-3"></div>
                </div>
            </div>
            
            <!-- Right side - Login Form -->
            <div class="auth-form-section">
                <div class="auth-form-container">
                    <div class="auth-header">
                        <h2>Welcome Back</h2>
                        <p>Sign in to your account to access your GPS tracking dashboard</p>
                    </div>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div class="alert-content">
                                <?php foreach ($errors as $error): ?>
                                    <p><?= $error ?></p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Flash Messages -->
                    <?php
                    $flash_messages = get_flash_messages();
                    foreach ($flash_messages as $message):
                    ?>
                        <div class="alert alert-<?= $message['type'] ?>">
                            <i class="fas fa-info-circle"></i>
                            <div class="alert-content">
                                <p><?= $message['message'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <form method="POST" action="<?= APP_URL ?>/login.php" class="auth-form" id="loginForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i>
                                Email Address
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="<?= htmlspecialchars($email) ?>" 
                                   placeholder="Enter your email address"
                                   required
                                   autocomplete="email">
                            <div class="form-feedback"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i>
                                Password
                            </label>
                            <div class="password-input-wrapper">
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Enter your password"
                                       required
                                       autocomplete="current-password">
                                <button type="button" class="password-toggle" data-target="password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-feedback"></div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group-inline">
                                <div class="checkbox-wrapper">
                                    <input type="checkbox" id="remember" name="remember" <?= $remember ? 'checked' : '' ?>>
                                    <label for="remember" class="checkbox-label">
                                        <span class="checkbox-custom"></span>
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            <div class="form-group-inline">
                                <a href="<?= APP_URL ?>/forgot-password.php" class="forgot-password-link">
                                    Forgot Password?
                                </a>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block" id="loginBtn">
                            <span class="btn-text">
                                <i class="fas fa-sign-in-alt"></i>
                                Sign In
                            </span>
                            <span class="btn-loading">
                                <i class="fas fa-spinner fa-spin"></i>
                                Signing In...
                            </span>
                        </button>
                    </form>
                    
                    <div class="auth-footer">
                        <p>Don't have an account? 
                            <a href="<?= APP_URL ?>/register.php" class="auth-link">Create Account</a>
                        </p>
                        
                        <div class="auth-divider">
                            <span>Or continue with</span>
                        </div>
                        
                        <div class="social-login">
                            <a href="<?= whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I need help with login to my GPS tracking account.') ?>" 
                               target="_blank" 
                               class="social-btn whatsapp">
                                <i class="fab fa-whatsapp"></i>
                                Get Help via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Authentication Section Styles */
.auth-section {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.auth-container {
    width: 100%;
    max-width: 1200px;
}

.auth-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    min-height: 600px;
}

/* Left Side - Branding */
.auth-brand {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 4rem 3rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.brand-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.brand-logo {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    margin: 0 auto 2rem;
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.brand-content h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.brand-content p {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 3rem;
}

.brand-features {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    align-items: flex-start;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 1.1rem;
}

.feature-item i {
    width: 24px;
    text-align: center;
    opacity: 0.9;
}

/* Background Animation */
.auth-bg-animation {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.floating-shape {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

.shape-1 {
    width: 80px;
    height: 80px;
    top: 20%;
    right: 10%;
    animation-delay: -2s;
}

.shape-2 {
    width: 60px;
    height: 60px;
    top: 60%;
    right: 20%;
    animation-delay: -4s;
}

.shape-3 {
    width: 40px;
    height: 40px;
    top: 80%;
    left: 15%;
    animation-delay: -1s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
        opacity: 0.7;
    }
    50% {
        transform: translateY(-20px);
        opacity: 1;
    }
}

/* Right Side - Form */
.auth-form-section {
    padding: 4rem 3rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.auth-form-container {
    max-width: 400px;
    margin: 0 auto;
    width: 100%;
}

.auth-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.auth-header h2 {
    font-size: 2rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 0.5rem;
}

.auth-header p {
    color: #666;
    font-size: 1rem;
}

/* Form Styles */
.auth-form {
    margin-bottom: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.form-group label i {
    margin-right: 0.5rem;
    color: #007bff;
    width: 16px;
}

.form-group input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-group input:focus {
    border-color: #007bff;
    background: white;
    outline: none;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.password-input-wrapper {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 0.5rem;
    transition: color 0.3s ease;
}

.password-toggle:hover {
    color: #007bff;
}

.form-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.checkbox-wrapper {
    display: flex;
    align-items: center;
}

.checkbox-wrapper input[type="checkbox"] {
    display: none;
}

.checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 0.9rem;
    color: #333;
    user-select: none;
}

.checkbox-custom {
    width: 18px;
    height: 18px;
    border: 2px solid #e1e5e9;
    border-radius: 4px;
    margin-right: 0.75rem;
    position: relative;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.checkbox-wrapper input[type="checkbox"]:checked + .checkbox-label .checkbox-custom {
    background: #007bff;
    border-color: #007bff;
}

.checkbox-wrapper input[type="checkbox"]:checked + .checkbox-label .checkbox-custom::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 6px;
    width: 4px;
    height: 8px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.forgot-password-link {
    color: #007bff;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: color 0.3s ease;
}

.forgot-password-link:hover {
    color: #0056b3;
    text-decoration: underline;
}

.btn-block {
    width: 100%;
    padding: 1rem 1.5rem;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-block:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
}

.btn-loading {
    display: none;
}

.btn-block.loading .btn-text {
    display: none;
}

.btn-block.loading .btn-loading {
    display: inline-block;
}

/* Alerts */
.alert {
    padding: 1rem 1.25rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.alert-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert i {
    margin-top: 0.125rem;
}

.alert-content p {
    margin: 0;
}

.alert-content p:not(:last-child) {
    margin-bottom: 0.5rem;
}

/* Auth Footer */
.auth-footer {
    text-align: center;
}

.auth-footer p {
    color: #666;
    margin-bottom: 1.5rem;
}

.auth-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.auth-link:hover {
    color: #0056b3;
    text-decoration: underline;
}

.auth-divider {
    position: relative;
    margin: 2rem 0;
    text-align: center;
}

.auth-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e1e5e9;
}

.auth-divider span {
    background: white;
    padding: 0 1rem;
    color: #666;
    font-size: 0.9rem;
}

.social-login {
    margin-top: 1rem;
}

.social-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid #25d366;
    border-radius: 10px;
    color: #25d366;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.social-btn.whatsapp:hover {
    background: #25d366;
    color: white;
    transform: translateY(-1px);
}

/* Responsive Design */
@media (max-width: 992px) {
    .auth-wrapper {
        grid-template-columns: 1fr;
        max-width: 500px;
        margin: 0 auto;
    }
    
    .auth-brand {
        padding: 3rem 2rem;
        text-align: center;
    }
    
    .brand-features {
        align-items: center;
    }
    
    .auth-form-section {
        padding: 3rem 2rem;
    }
}

@media (max-width: 768px) {
    .auth-section {
        padding: 10px;
    }
    
    .auth-wrapper {
        border-radius: 15px;
    }
    
    .auth-brand {
        padding: 2rem 1.5rem;
    }
    
    .brand-content h1 {
        font-size: 2rem;
    }
    
    .auth-form-section {
        padding: 2rem 1.5rem;
    }
    
    .form-row {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const passwordToggle = document.querySelector('.password-toggle');
    
    // Password visibility toggle
    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });
    }
    
    // Form submission handling
    if (loginForm) {
        loginForm.addEventListener('submit', function() {
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
        });
    }
    
    // Real-time form validation
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            validateEmail(this);
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            validatePassword(this);
        });
    }
    
    function validateEmail(input) {
        const email = input.value.trim();
        const feedback = input.parentNode.querySelector('.form-feedback');
        
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            input.classList.add('error');
            feedback.textContent = 'Please enter a valid email address';
            feedback.className = 'form-feedback error';
            return false;
        } else {
            input.classList.remove('error');
            feedback.textContent = '';
            feedback.className = 'form-feedback';
            return true;
        }
    }
    
    function validatePassword(input) {
        const password = input.value;
        const feedback = input.parentNode.querySelector('.form-feedback');
        
        if (password && password.length < 6) {
            input.classList.add('error');
            feedback.textContent = 'Password must be at least 6 characters';
            feedback.className = 'form-feedback error';
            return false;
        } else {
            input.classList.remove('error');
            feedback.textContent = '';
            feedback.className = 'form-feedback';
            return true;
        }
    }
});
</script>
