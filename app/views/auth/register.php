<?php
/**
 * Register Page View
 * PatmoGPS Tanzania
 * 
 * Developed by: <?= COMPANY_EMAIL_MAIN ?>
 */
?>

<div class="wp-register-page">
    <div class="register-container">
        <!-- Header Section -->
        <div class="register-header">
            <div class="brand-section">
                <div class="brand-logo">
                    <span class="logo-icon">🚛</span>
                    <h1 class="brand-name"><?= APP_NAME ?></h1>
                </div>
                <p class="brand-tagline"><?= COMPANY_SLOGAN ?></p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="register-content">
            <!-- Form Section -->
            <div class="form-section">
                <div class="form-header">
                    <h2>Create Your Account</h2>
                    <p>Join hundreds of businesses across Tanzania who trust PatmoGPS for their fleet management needs.</p>
                </div>
                
                <?php if (!empty($errors)): ?>
                    <div class="notice notice-error">
                        <div class="notice-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="notice-content">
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
                    <div class="notice notice-<?= $message['type'] ?>">
                        <div class="notice-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="notice-content">
                            <p><?= $message['message'] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <form method="POST" action="<?= APP_URL ?>/register.php" class="wp-form" id="registerForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" 
                                       id="full_name" 
                                       name="full_name" 
                                       value="<?= htmlspecialchars($form_data['full_name'] ?? '') ?>" 
                                       placeholder="Enter your full name"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="field-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="<?= htmlspecialchars($form_data['email'] ?? '') ?>" 
                                       placeholder="your@email.com"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="field-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>" 
                                       placeholder="+255753587561"
                                       class="form-control">
                            </div>
                            <div class="field-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="company">Company Name (Optional)</label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-building"></i>
                                </span>
                                <input type="text" 
                                       id="company" 
                                       name="company" 
                                       value="<?= htmlspecialchars($form_data['company'] ?? '') ?>" 
                                       placeholder="Your company name"
                                       class="form-control">
                            </div>
                            <div class="field-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="form-row password-row">
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <div class="input-group password-input">
                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Create a strong password"
                                       class="form-control"
                                       required
                                       minlength="8">
                                <button type="button" class="input-toggle" data-target="password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength-indicator">
                                <div class="strength-bar"><div class="strength-fill"></div></div>
                                <span class="strength-text">Password strength</span>
                            </div>
                            <div class="field-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password *</label>
                            <div class="input-group password-input">
                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" 
                                       id="confirm_password" 
                                       name="confirm_password" 
                                       placeholder="Confirm your password"
                                       class="form-control"
                                       required>
                                <button type="button" class="input-toggle" data-target="confirm_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="field-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <label class="checkbox-container">
                                    <input type="checkbox" id="terms" name="terms" required>
                                    <span class="checkmark"></span>
                                    <span class="checkbox-text">
                                        I agree to the <a href="#" class="link" data-modal="terms">Terms of Service</a> 
                                        and <a href="#" class="link" data-modal="privacy">Privacy Policy</a> *
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <label class="checkbox-container">
                                    <input type="checkbox" id="newsletter" name="newsletter">
                                    <span class="checkmark"></span>
                                    <span class="checkbox-text">
                                        Subscribe to our newsletter for GPS tracking tips and updates
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-large" id="submitBtn">
                            <span class="btn-text">
                                <i class="fas fa-user-plus"></i>
                                Create Account
                            </span>
                            <span class="btn-loading">
                                <i class="fas fa-spinner fa-spin"></i>
                                Creating...
                            </span>
                        </button>
                    </div>
                </form>
                
                <div class="form-footer">
                    <div class="login-link">
                        <p>Already have an account? <a href="<?= APP_URL ?>/login.php" class="link-primary">Sign In</a></p>
                    </div>
                    
                    <div class="help-section">
                        <div class="divider"><span>Need Help?</span></div>
                        <a href="<?= whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I need help with creating a GPS tracking account.') ?>" 
                           target="_blank" 
                           class="btn btn-whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            Get Help via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Features Sidebar -->
            <div class="features-section">
                <div class="features-content">
                    <h3>Why Choose PatmoGPS?</h3>
                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Real-Time Tracking</h4>
                                <p>Monitor your entire fleet in real-time with accurate GPS positioning</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Smart Alerts</h4>
                                <p>Get instant notifications for speeding, routes, and security</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Analytics & Reports</h4>
                                <p>Generate comprehensive reports to optimize your operations</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Secure & Reliable</h4>
                                <p>Enterprise-grade security with 99.9% uptime guarantee</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial">
                        <blockquote>
                            "PatmoGPS has transformed our logistics operations. Real-time tracking and detailed reports help us serve our customers better."
                        </blockquote>
                        <cite>- Tanzanian Transport Company</cite>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms of Service Modal -->
<div id="termsModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-file-contract"></i> Terms of Service</h3>
            <button class="modal-close" data-modal="terms">&times;</button>
        </div>
        <div class="modal-body">
            <div class="terms-content">
                <h4>1. Acceptance of Terms</h4>
                <p>By accessing and using PatmoGPS Tanzania's GPS tracking services, you accept and agree to be bound by the terms and provision of this agreement.</p>
                
                <h4>2. Service Description</h4>
                <p>PatmoGPS Tanzania provides real-time GPS tracking solutions for vehicles and fleet management. Our services include:</p>
                <ul>
                    <li>Real-time vehicle location tracking</li>
                    <li>Route history and reporting</li>
                    <li>Speed monitoring and alerts</li>
                    <li>Geo-fence alerts</li>
                    <li>Maintenance scheduling</li>
                    <li>24/7 customer support</li>
                </ul>
                
                <h4>3. User Responsibilities</h4>
                <p>Users are responsible for:</p>
                <ul>
                    <li>Providing accurate account information</li>
                    <li>Maintaining the security of their login credentials</li>
                    <li>Using the service in compliance with Tanzanian laws</li>
                    <li>Proper installation and maintenance of GPS devices</li>
                    <li>Timely payment of service fees</li>
                </ul>
                
                <h4>4. Privacy and Data Protection</h4>
                <p>We are committed to protecting your privacy and handling your data in accordance with Tanzanian data protection laws. Location data is encrypted and stored securely.</p>
                
                <h4>5. Service Limitations</h4>
                <p>GPS tracking accuracy may be affected by weather conditions, satellite availability, and device placement. PatmoGPS Tanzania is not liable for any indirect damages resulting from service interruptions.</p>
                
                <h4>6. Payment Terms</h4>
                <p>Service fees are due monthly in advance. Late payments may result in service suspension. All prices are in Tanzanian Shillings (TZS) unless otherwise specified.</p>
                
                <h4>7. Termination</h4>
                <p>Either party may terminate this agreement with 30 days written notice. Upon termination, access to tracking data will be provided for 90 days for data export purposes.</p>
                
                <h4>8. Contact Information</h4>
                <p>For questions about these terms, contact us at:</p>
                <ul>
                    <li>Email: <?= COMPANY_EMAIL_MAIN ?></li>
                    <li>Phone: <?= COMPANY_PHONE_PRIMARY ?></li>
                    <li>Address: <?= COMPANY_ADDRESS ?>, <?= COMPANY_CITY ?></li>
                </ul>
                
                <p><em>Last updated: <?= date('F j, Y') ?></em></p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" data-modal="terms">I Understand</button>
        </div>
    </div>
</div>

<!-- Privacy Policy Modal -->
<div id="privacyModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-shield-alt"></i> Privacy Policy</h3>
            <button class="modal-close" data-modal="privacy">&times;</button>
        </div>
        <div class="modal-body">
            <div class="privacy-content">
                <h4>Information We Collect</h4>
                <p>We collect the following types of information:</p>
                <ul>
                    <li><strong>Account Information:</strong> Name, email, phone number, company details</li>
                    <li><strong>Vehicle Information:</strong> Vehicle details, registration numbers, driver information</li>
                    <li><strong>Location Data:</strong> GPS coordinates, routes, speed, and movement patterns</li>
                    <li><strong>Usage Data:</strong> How you interact with our platform and services</li>
                </ul>
                
                <h4>How We Use Your Information</h4>
                <p>Your information is used to:</p>
                <ul>
                    <li>Provide GPS tracking services</li>
                    <li>Generate reports and analytics</li>
                    <li>Send alerts and notifications</li>
                    <li>Provide customer support</li>
                    <li>Improve our services</li>
                    <li>Process payments</li>
                </ul>
                
                <h4>Data Security</h4>
                <p>We implement robust security measures including:</p>
                <ul>
                    <li>SSL encryption for data transmission</li>
                    <li>Secure data centers with 24/7 monitoring</li>
                    <li>Regular security audits and updates</li>
                    <li>Access controls and authentication</li>
                    <li>Data backup and recovery procedures</li>
                </ul>
                
                <h4>Data Sharing</h4>
                <p>We do not sell your personal information. We may share data with:</p>
                <ul>
                    <li>Authorized personnel within your organization</li>
                    <li>Service providers who assist in our operations</li>
                    <li>Law enforcement when legally required</li>
                    <li>Emergency services for safety purposes</li>
                </ul>
                
                <h4>Data Retention</h4>
                <p>We retain your data for as long as your account is active and for 12 months after account closure for legal and operational purposes.</p>
                
                <h4>Your Rights</h4>
                <p>You have the right to:</p>
                <ul>
                    <li>Access your personal data</li>
                    <li>Correct inaccurate information</li>
                    <li>Request data deletion</li>
                    <li>Export your data</li>
                    <li>Opt-out of marketing communications</li>
                </ul>
                
                <h4>Cookies and Tracking</h4>
                <p>We use cookies to improve user experience and analyze usage patterns. You can control cookie settings in your browser.</p>
                
                <h4>Third-Party Services</h4>
                <p>Our service may integrate with third-party mapping and communication services. These have their own privacy policies.</p>
                
                <h4>Contact Us</h4>
                <p>For privacy-related questions or to exercise your rights:</p>
                <ul>
                    <li>Email: <?= COMPANY_EMAIL_SUPPORT ?></li>
                    <li>Phone: <?= COMPANY_PHONE_PRIMARY ?></li>
                    <li>WhatsApp: <?= COMPANY_WHATSAPP_1 ?></li>
                </ul>
                
                <p><em>Last updated: <?= date('F j, Y') ?></em></p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" data-modal="privacy">I Understand</button>
        </div>
    </div>
</div>

<style>
/* WordPress-inspired Register Page */
:root {
    --wp-primary: #0073aa;
    --wp-primary-dark: #005a87;
    --wp-success: #00a32a;
    --wp-warning: #dba617;
    --wp-error: #d63638;
    --wp-gray-900: #1e1e1e;
    --wp-gray-800: #2c3338;
    --wp-gray-700: #3c434a;
    --wp-gray-600: #50575e;
    --wp-gray-500: #646970;
    --wp-gray-400: #8c8f94;
    --wp-gray-300: #a7aaad;
    --wp-gray-200: #c3c4c7;
    --wp-gray-100: #e0e0e0;
    --wp-gray-50: #f6f7f7;
    --wp-white: #ffffff;
    --wp-border-radius: 4px;
    --wp-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.13);
    --wp-font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
}

/* WordPress Register Page Layout */
body {
    font-family: var(--wp-font-family);
    margin: 0;
    padding: 0;
    background: var(--wp-gray-50);
    color: var(--wp-gray-900);
    line-height: 1.6;
}

.wp-register-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #f6f7f7 0%, #e9ecef 100%);
    padding: 2rem 1rem;
}

.register-container {
    max-width: 1200px;
    margin: 0 auto;
}

.register-header {
    text-align: center;
    margin-bottom: 3rem;
}

.brand-section {
    background: var(--wp-white);
    padding: 2rem;
    border-radius: var(--wp-border-radius);
    box-shadow: var(--wp-box-shadow);
    display: inline-block;
}

.brand-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.logo-icon {
    font-size: 3rem;
    color: var(--wp-primary);
}

.brand-name {
    font-size: 2rem;
    font-weight: 600;
    color: var(--wp-gray-900);
    margin: 0;
}

.brand-tagline {
    color: var(--wp-gray-600);
    font-size: 1.1rem;
    margin: 0;
}

.register-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    align-items: start;
}

/* Form Section */
.form-section {
    background: var(--wp-white);
    border-radius: var(--wp-border-radius);
    box-shadow: var(--wp-box-shadow);
    padding: 2rem;
}

.form-header {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--wp-gray-200);
}

.form-header h2 {
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--wp-gray-900);
    margin: 0 0 0.5rem 0;
}

.form-header p {
    color: var(--wp-gray-600);
    margin: 0;
}

/* WordPress-style Notices */
.notice {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
    border-radius: var(--wp-border-radius);
    margin-bottom: 1.5rem;
    border-left: 4px solid;
}

.notice-error {
    background: #fcf0f1;
    border-left-color: var(--wp-error);
    color: #3c434a;
}

.notice-success {
    background: #edfaef;
    border-left-color: var(--wp-success);
    color: #3c434a;
}

.notice-info {
    background: #e5f6ff;
    border-left-color: var(--wp-primary);
    color: #3c434a;
}

.notice-icon {
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.notice-error .notice-icon {
    color: var(--wp-error);
}

.notice-success .notice-icon {
    color: var(--wp-success);
}

.notice-info .notice-icon {
    color: var(--wp-primary);
}

.notice-content p {
    margin: 0;
    line-height: 1.5;
}

/* WordPress Form Styles */
.wp-form {
    margin-top: 1.5rem;
}

.form-row {
    margin-bottom: 1.5rem;
}

.form-row:last-of-type {
    margin-bottom: 0;
}

.form-group {
    position: relative;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--wp-gray-900);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--wp-gray-300);
    border-radius: var(--wp-border-radius);
    font-size: 1rem;
    font-family: inherit;
    transition: all 0.2s ease;
    background: var(--wp-white);
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: var(--wp-primary);
    box-shadow: 0 0 0 1px var(--wp-primary);
}

.form-control:disabled {
    background: var(--wp-gray-100);
    color: var(--wp-gray-500);
}

/* Professional Input Groups */
.input-group {
    position: relative;
    display: flex;
    align-items: center;
    border: 1px solid var(--wp-gray-300);
    border-radius: var(--wp-border-radius);
    background: var(--wp-white);
    transition: all 0.2s ease;
    overflow: hidden;
}

.input-group:focus-within {
    border-color: var(--wp-primary);
    box-shadow: 0 0 0 1px var(--wp-primary);
}

.input-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2.75rem;
    background: var(--wp-gray-50);
    color: var(--wp-gray-500);
    border-right: 1px solid var(--wp-gray-200);
    flex-shrink: 0;
}

.input-group:focus-within .input-icon {
    color: var(--wp-primary);
    background: rgba(0, 115, 170, 0.05);
}

.input-group .form-control {
    border: none;
    box-shadow: none;
    flex: 1;
    padding: 0.75rem 1rem;
}

.input-group .form-control:focus {
    border: none;
    box-shadow: none;
    outline: none;
}

.password-input .form-control {
    padding-right: 3rem;
}

.input-toggle {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--wp-gray-500);
    cursor: pointer;
    padding: 0.25rem;
    border-radius: var(--wp-border-radius);
    transition: color 0.2s ease;
}

.input-toggle:hover {
    color: var(--wp-primary);
}

.input-toggle:focus {
    outline: none;
    box-shadow: 0 0 0 1px var(--wp-primary);
}

/* Password Strength */
.password-strength-indicator {
    margin-top: 0.5rem;
}

.strength-bar {
    height: 4px;
    background: var(--wp-gray-200);
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 0.25rem;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-text {
    font-size: 0.75rem;
    color: var(--wp-gray-600);
}

/* Field Feedback */
.field-feedback {
    font-size: 0.8rem;
    margin-top: 0.5rem;
    min-height: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.field-feedback.error {
    color: var(--wp-error);
}

.field-feedback.success {
    color: var(--wp-success);
}

/* Validation States */
.form-group.error .input-group {
    border-color: var(--wp-error);
    box-shadow: 0 0 0 1px var(--wp-error);
}

.form-group.success .input-group {
    border-color: var(--wp-success);
    box-shadow: 0 0 0 1px var(--wp-success);
}

.form-group.error .input-icon {
    color: var(--wp-error);
    background: rgba(214, 54, 56, 0.05);
}

.form-group.success .input-icon {
    color: var(--wp-success);
    background: rgba(0, 163, 42, 0.05);
}

/* Legacy form control validation (fallback) */
.form-group.error .form-control:not(.input-group .form-control) {
    border-color: var(--wp-error);
    box-shadow: 0 0 0 1px var(--wp-error);
}

.form-group.success .form-control:not(.input-group .form-control) {
    border-color: var(--wp-success);
    box-shadow: 0 0 0 1px var(--wp-success);
}

/* Checkbox Styles */
.checkbox-group {
    margin: 1rem 0;
}

.checkbox-container {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    position: relative;
}

.checkbox-container input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
}

.checkmark {
    height: 18px;
    width: 18px;
    background-color: var(--wp-white);
    border: 2px solid var(--wp-gray-300);
    border-radius: var(--wp-border-radius);
    position: relative;
    flex-shrink: 0;
    margin-top: 0.125rem;
    transition: all 0.2s ease;
}

.checkbox-container:hover input ~ .checkmark {
    border-color: var(--wp-primary);
}

.checkbox-container input:checked ~ .checkmark {
    background-color: var(--wp-primary);
    border-color: var(--wp-primary);
}

.checkmark:after {
    content: "";
    position: absolute;
    display: none;
    left: 5px;
    top: 1px;
    width: 4px;
    height: 8px;
    border: solid var(--wp-white);
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.checkbox-container input:checked ~ .checkmark:after {
    display: block;
}

.checkbox-text {
    font-size: 0.9rem;
    color: var(--wp-gray-700);
    line-height: 1.5;
}

.link {
    color: var(--wp-primary);
    text-decoration: none;
    font-weight: 500;
}

.link:hover {
    text-decoration: underline;
}

/* Button Styles */
.form-actions {
    margin-top: 2rem;
    text-align: center;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: var(--wp-border-radius);
    font-size: 0.95rem;
    font-weight: 600;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: var(--wp-primary);
    color: var(--wp-white);
    border: 1px solid var(--wp-primary);
}

.btn-primary:hover:not(:disabled) {
    background: var(--wp-primary-dark);
    border-color: var(--wp-primary-dark);
}

.btn-primary:focus {
    outline: none;
    box-shadow: 0 0 0 2px var(--wp-primary), 0 0 0 4px rgba(0, 115, 170, 0.15);
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1rem;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn .btn-loading {
    display: none;
}

.btn.loading .btn-text {
    display: none;
}

.btn.loading .btn-loading {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-whatsapp {
    background: #25d366;
    color: var(--wp-white);
    border: 1px solid #25d366;
    margin-top: 1rem;
}

.btn-whatsapp:hover {
    background: #1da851;
    border-color: #1da851;
}

/* Form Footer */
.form-footer {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--wp-gray-200);
    text-align: center;
}

.login-link p {
    margin: 0 0 1rem 0;
    color: var(--wp-gray-600);
}

.link-primary {
    color: var(--wp-primary);
    text-decoration: none;
    font-weight: 600;
}

.link-primary:hover {
    text-decoration: underline;
}

.help-section {
    margin-top: 1.5rem;
}

.divider {
    position: relative;
    margin: 1.5rem 0;
    text-align: center;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    height: 1px;
    background: var(--wp-gray-200);
}

.divider span {
    background: var(--wp-white);
    padding: 0 1rem;
    color: var(--wp-gray-600);
    font-size: 0.85rem;
    position: relative;
    z-index: 1;
}

/* Features Section */
.features-section {
    background: var(--wp-white);
    border-radius: var(--wp-border-radius);
    box-shadow: var(--wp-box-shadow);
    padding: 2rem;
    position: sticky;
    top: 2rem;
}

.features-content h3 {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--wp-gray-900);
    margin: 0 0 1.5rem 0;
    text-align: center;
}

.feature-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem;
    background: var(--wp-gray-50);
    border-radius: var(--wp-border-radius);
    border-left: 3px solid var(--wp-primary);
    transition: all 0.2s ease;
}

.feature-item:hover {
    background: #f0f6ff;
    transform: translateY(-1px);
}

.feature-icon {
    flex-shrink: 0;
    width: 2.5rem;
    height: 2.5rem;
    background: var(--wp-primary);
    color: var(--wp-white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.feature-content {
    flex: 1;
}

.feature-content h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--wp-gray-900);
    margin: 0 0 0.5rem 0;
}

.feature-content p {
    font-size: 0.85rem;
    color: var(--wp-gray-600);
    line-height: 1.4;
    margin: 0;
}

/* Testimonial */
.testimonial {
    background: linear-gradient(135deg, var(--wp-primary) 0%, var(--wp-primary-dark) 100%);
    color: var(--wp-white);
    padding: 1.5rem;
    border-radius: var(--wp-border-radius);
    text-align: center;
}

.testimonial blockquote {
    font-style: italic;
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0 0 1rem 0;
    position: relative;
}

.testimonial blockquote::before {
    content: '"';
    font-size: 2rem;
    position: absolute;
    left: -0.5rem;
    top: -0.5rem;
    opacity: 0.5;
}

.testimonial cite {
    font-size: 0.8rem;
    opacity: 0.9;
    font-style: normal;
}

/* Form Styles */
.auth-form {
    margin-bottom: 2rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.form-group label i {
    color: #007bff;
    width: 16px;
}

.form-group input {
    width: 100%;
    padding: 1rem 1.2rem;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form-group input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.form-group input:valid {
    border-color: #28a745;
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
    border-radius: 5px;
    transition: color 0.3s ease;
}

.password-toggle:hover {
    color: #007bff;
}

/* Password Strength Indicator */
.password-strength {
    margin-top: 0.5rem;
}

.strength-bar {
    height: 4px;
    background: #e1e5e9;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-text {
    font-size: 0.8rem;
    color: #666;
}

/* Checkbox Styles */
.checkbox-wrapper {
    display: flex;
    align-items: flex-start;
    gap: 0.8rem;
}

.checkbox-wrapper input[type="checkbox"] {
    display: none;
}

.checkbox-custom {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #e1e5e9;
    border-radius: 4px;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
    flex-shrink: 0;
    margin-top: 2px;
}

.checkbox-wrapper input[type="checkbox"]:checked + .checkbox-label .checkbox-custom {
    background: #007bff;
    border-color: #007bff;
}

.checkbox-wrapper input[type="checkbox"]:checked + .checkbox-label .checkbox-custom::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 12px;
    font-weight: bold;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 0.8rem;
    cursor: pointer;
    font-size: 0.9rem;
    line-height: 1.5;
    color: #555;
}

.terms-link,
.privacy-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
}

.terms-link:hover,
.privacy-link:hover {
    text-decoration: underline;
}

/* Button Styles */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 123, 255, 0.3);
}

.btn-block {
    width: 100%;
}

.btn-loading {
    display: none;
}

.btn.loading .btn-text {
    display: none;
}

.btn.loading .btn-loading {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Alert Styles */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 0.8rem;
    padding: 1rem 1.2rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    line-height: 1.5;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-info {
    background: #cce7ff;
    color: #004085;
    border: 1px solid #b3d7ff;
}

.alert i {
    flex-shrink: 0;
    margin-top: 2px;
}

.alert-content p {
    margin: 0;
}

/* Footer Styles */
.auth-footer {
    text-align: center;
    margin-top: 2rem;
}

.auth-footer p {
    color: #666;
    margin-bottom: 1.5rem;
}

.auth-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 600;
}

.auth-link:hover {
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
    width: 100%;
    height: 1px;
    background: #e1e5e9;
}

.auth-divider span {
    background: white;
    padding: 0 1rem;
    color: #666;
    font-size: 0.9rem;
    position: relative;
    z-index: 1;
}

.social-login {
    display: flex;
    justify-content: center;
}

.social-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.5rem;
    background: #25d366;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.social-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
}

/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-content {
    background: white;
    border-radius: 15px;
    max-width: 800px;
    width: 100%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    animation: modalFadeIn 0.3s ease;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #e1e5e9;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    border-radius: 15px 15px 0 0;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-close {
    background: none;
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: rotate(90deg);
}

.modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 2rem;
    line-height: 1.6;
}

.modal-body h4 {
    color: #007bff;
    font-size: 1.2rem;
    font-weight: 600;
    margin: 1.5rem 0 0.8rem 0;
    border-left: 4px solid #007bff;
    padding-left: 1rem;
}

.modal-body h4:first-child {
    margin-top: 0;
}

.modal-body p {
    color: #555;
    margin-bottom: 1rem;
    text-align: justify;
}

.modal-body ul {
    margin: 0.5rem 0 1rem 1.5rem;
    color: #666;
}

.modal-body li {
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

.modal-body strong {
    color: #333;
    font-weight: 600;
}

.modal-body em {
    color: #888;
    font-style: italic;
    text-align: center;
    display: block;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #e1e5e9;
}

.modal-footer {
    padding: 1.5rem 2rem;
    border-top: 1px solid #e1e5e9;
    background: #f8f9fa;
    border-radius: 0 0 15px 15px;
    text-align: center;
}

.modal-footer .btn {
    min-width: 150px;
}

/* Form Validation Improvements */
.form-group.error input {
    border-color: #dc3545 !important;
    background-color: #fff5f5;
}

.form-group.success input {
    border-color: #28a745 !important;
    background-color: #f8fff9;
}

.form-feedback {
    font-size: 0.85rem;
    margin-top: 0.5rem;
    min-height: 20px;
    color: #666;
    transition: all 0.3s ease;
}

.form-feedback.error {
    color: #dc3545;
    font-weight: 500;
}

.form-feedback.success {
    color: #28a745;
    font-weight: 500;
}

.form-feedback i {
    margin-right: 0.3rem;
}

/* Improved color contrast */
.auth-brand {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: #ecf0f1;
}

.auth-brand h1 {
    color: #ffffff;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.auth-brand p {
    color: #bdc3c7;
}

.feature-item {
    color: #ecf0f1;
}

.feature-item i {
    color: #3498db;
}

.btn-primary {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    border: none;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2980b9 0%, #1f639a 100%);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}

.form-group label i {
    color: #3498db;
}

.form-group input:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.checkbox-wrapper input[type="checkbox"]:checked + .checkbox-label .checkbox-custom {
    background: #3498db;
    border-color: #3498db;
}

.terms-link,
.privacy-link {
    color: #3498db;
}

.auth-link {
    color: #3498db;
}

.alert-danger {
    background: #fdf2f2;
    color: #c53030;
    border: 1px solid #fed7d7;
}

.alert-success {
    background: #f0fff4;
    color: #2d7738;
    border: 1px solid #c6f6d5;
}

.alert-info {
    background: #ebf8ff;
    color: #2c5282;
    border: 1px solid #bee3f8;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .register-content {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .features-section {
        position: static;
        order: -1;
    }
}

@media (max-width: 768px) {
    .wp-register-page {
        padding: 1rem 0.5rem;
    }
    
    .register-header {
        margin-bottom: 2rem;
    }
    
    .brand-section {
        padding: 1.5rem;
    }
    
    .brand-name {
        font-size: 1.5rem;
    }
    
    .logo-icon {
        font-size: 2rem;
    }
    
    .form-section {
        padding: 1.5rem;
    }
    
    .password-row {
        margin-bottom: 1.5rem;
    }
    
    .features-section {
        padding: 1.5rem;
    }
    
    .feature-item {
        padding: 0.75rem;
        flex-direction: row;
    }
    
    .feature-icon {
        width: 2rem;
        height: 2rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .wp-register-page {
        padding: 0.5rem;
    }
    
    .brand-logo {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .form-header h2 {
        font-size: 1.5rem;
    }
    
    .btn-large {
        padding: 0.875rem 1.5rem;
        font-size: 0.95rem;
    }
    
    .modal-content {
        margin: 1rem;
        max-height: calc(100vh - 2rem);
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-header {
        padding: 1rem 1.5rem;
    }
    
    .modal-footer {
        padding: 1rem 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal functionality
    const modals = {
        terms: document.getElementById('termsModal'),
        privacy: document.getElementById('privacyModal')
    };
    
    // Open modal
    document.querySelectorAll('[data-modal]').forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalName = this.getAttribute('data-modal');
            if (modals[modalName]) {
                modals[modalName].style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        });
    });
    
    // Close modal
    document.querySelectorAll('.modal-close, .modal .btn').forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            const modalName = this.getAttribute('data-modal');
            if (modals[modalName]) {
                modals[modalName].style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    });
    
    // Close modal on backdrop click
    Object.values(modals).forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            Object.values(modals).forEach(modal => {
                modal.style.display = 'none';
            });
            document.body.style.overflow = 'auto';
        }
    });
    
    // Form validation
    const form = document.getElementById('registerForm');
    const inputs = form.querySelectorAll('input[required]');
    
    // Validation rules
    const validationRules = {
        full_name: {
            pattern: /^[a-zA-Z\s\'-]{2,255}$/,
            message: 'Full name must be 2-255 characters and contain only letters, spaces, hyphens, and apostrophes'
        },
        email: {
            pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            message: 'Please enter a valid email address'
        },
        phone: {
            pattern: /^\+255[67]\d{8}$|^0[67]\d{8}$/,
            message: 'Please enter a valid Tanzanian phone number (e.g., +255753587561 or 0753587561)'
        },
        password: {
            pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/,
            message: 'Password must be at least 8 characters with uppercase, lowercase, and number'
        }
    };
    
    // Validate individual field
    function validateField(input) {
        const fieldName = input.name;
        const value = input.value.trim();
        const group = input.closest('.form-group');
        const feedback = group.querySelector('.field-feedback');
        const inputGroup = group.querySelector('.input-group');
        
        // Clear all existing validation states
        clearFieldValidation(group, feedback, inputGroup);
        
        // Skip validation if field is not required and empty
        if (!value && !input.required) {
            return true;
        }
        
        if (!value && input.required) {
            showFieldError(group, feedback, inputGroup, 'This field is required');
            return false;
        }
        
        if (value && validationRules[fieldName]) {
            const rule = validationRules[fieldName];
            if (!rule.pattern.test(value)) {
                showFieldError(group, feedback, inputGroup, rule.message);
                return false;
            }
        }
        
        // Special validation for password confirmation
        if (fieldName === 'confirm_password') {
            const password = document.getElementById('password').value;
            if (value !== password) {
                showFieldError(group, feedback, inputGroup, 'Passwords do not match');
                return false;
            }
        }
        
        // Show success only if value exists and validation passed
        if (value) {
            showFieldSuccess(group, feedback, inputGroup, '✓ Valid');
        }
        return true;
    }
    
    function clearFieldValidation(group, feedback, inputGroup) {
        // Remove all validation classes
        group.classList.remove('success', 'error');
        feedback.classList.remove('success', 'error');
        if (inputGroup) {
            inputGroup.classList.remove('success', 'error');
        }
        feedback.innerHTML = '';
    }
    
    function showFieldError(group, feedback, inputGroup, message) {
        group.classList.add('error');
        feedback.classList.add('error');
        if (inputGroup) {
            inputGroup.classList.add('error');
        }
        feedback.innerHTML = `<i class="fas fa-times-circle"></i> ${message}`;
    }
    
    function showFieldSuccess(group, feedback, inputGroup, message) {
        group.classList.add('success');
        feedback.classList.add('success');
        if (inputGroup) {
            inputGroup.classList.add('success');
        }
        feedback.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
    }
    
    // Real-time validation
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            // Clear validation state while typing
            const group = this.closest('.form-group');
            const feedback = group.querySelector('.field-feedback');
            const inputGroup = group.querySelector('.input-group');
            
            // Only clear if there's an existing validation state
            if (group.classList.contains('error') || group.classList.contains('success')) {
                clearFieldValidation(group, feedback, inputGroup);
            }
        });
    });
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, ''); // Remove non-digits
        
        // Format based on length and starting digits
        if (value.startsWith('255')) {
            // International format
            value = value.substring(0, 12);
            if (value.length >= 3) {
                value = '+255 ' + value.substring(3);
            }
        } else if (value.startsWith('0')) {
            // Local format
            value = value.substring(0, 10);
        } else if (value.length > 0 && !value.startsWith('255')) {
            // Add +255 prefix if needed
            if (value.length === 9) {
                value = '+255 ' + value;
            }
        }
        
        this.value = value;
    });
    
    // Password toggle functionality
    document.querySelectorAll('.input-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthBar = document.querySelector('.strength-fill');
    const strengthText = document.querySelector('.strength-text');
    
    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = calculatePasswordStrength(password);
            
            strengthBar.style.width = strength.percentage + '%';
            strengthBar.style.backgroundColor = strength.color;
            strengthText.textContent = strength.text;
        });
    }
    
    // Password confirmation validation
    const passwordConfirm = document.getElementById('confirm_password');
    if (passwordConfirm) {
        passwordConfirm.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirm = this.value;
            
            if (confirm && password !== confirm) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    }
    
    // Form submission with validation
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate all required fields
        let isValid = true;
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        // Check terms acceptance
        const termsCheckbox = document.getElementById('terms');
        if (!termsCheckbox.checked) {
            alert('Please accept the Terms of Service and Privacy Policy to continue.');
            isValid = false;
        }
        
        if (isValid) {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            // Submit the form
            this.submit();
        } else {
            // Scroll to first error
            const firstError = document.querySelector('.form-group.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.querySelector('input').focus();
            }
        }
    });
    
    function calculatePasswordStrength(password) {
        let score = 0;
        
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;
        
        const strengths = [
            { text: 'Very Weak', color: '#dc3545', percentage: 20 },
            { text: 'Weak', color: '#fd7e14', percentage: 40 },
            { text: 'Fair', color: '#ffc107', percentage: 60 },
            { text: 'Good', color: '#20c997', percentage: 80 },
            { text: 'Strong', color: '#28a745', percentage: 100 }
        ];
        
        return strengths[score] || strengths[0];
    }
});
</script>
