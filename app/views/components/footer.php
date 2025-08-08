<?php
/**
 * Footer Component
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */
?>

<footer class="footer">
    <div class="container">
        <div class="footer-main">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-section">
                        <div class="footer-brand">
                            <div class="brand-logo">
                                <i class="fas fa-satellite-dish"></i>
                            </div>
                            <div class="brand-text">
                                <h4><?php echo APP_NAME; ?></h4>
                                <p><?php echo COMPANY_SLOGAN; ?></p>
                            </div>
                        </div>
                        
                        <p class="footer-description">
                            Professional GPS tracking solutions for fleet management, vehicle security, and business optimization in Tanzania. Trusted by businesses across East Africa.
                        </p>
                        
                        <div class="social-links">
                            <a href="<?php echo SOCIAL_FACEBOOK; ?>" target="_blank" class="social-link" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="<?php echo SOCIAL_TWITTER; ?>" target="_blank" class="social-link" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="<?php echo SOCIAL_LINKEDIN; ?>" target="_blank" class="social-link" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="<?php echo SOCIAL_INSTAGRAM; ?>" target="_blank" class="social-link" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="<?php echo SOCIAL_YOUTUBE; ?>" target="_blank" class="social-link" title="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-section">
                        <h5 class="footer-title">Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="<?php echo APP_URL; ?>/">Home</a></li>
                            <li><a href="<?php echo APP_URL; ?>/about.php">About Us</a></li>
                            <li><a href="<?php echo APP_URL; ?>/features.php">Features</a></li>
                            <li><a href="<?php echo APP_URL; ?>/solutions.php">Solutions</a></li>
                            <li><a href="<?php echo APP_URL; ?>/contact.php">Contact</a></li>
                            <li><a href="<?php echo APP_URL; ?>/privacy-policy.php">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 class="footer-title">Our Services</h5>
                        <ul class="footer-links">
                            <li><a href="<?php echo APP_URL; ?>/fleet-tracking.php">
                                <i class="fas fa-truck"></i>Fleet Tracking
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/fuel-monitoring.php">
                                <i class="fas fa-gas-pump"></i>Fuel Monitoring
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/tire-management.php">
                                <i class="fas fa-tire"></i>Tire Management
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/video-telematics.php">
                                <i class="fas fa-video"></i>Video Telematics
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/route-optimization.php">
                                <i class="fas fa-route"></i>Route Optimization
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 class="footer-title">Contact Info</h5>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <strong><?php echo COMPANY_NAME; ?></strong><br>
                                <?php echo COMPANY_ADDRESS; ?><br>
                                <?php echo COMPANY_POSTAL; ?><br>
                                <?php echo COMPANY_CITY; ?>, <?php echo COMPANY_COUNTRY; ?>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <a href="tel:<?php echo COMPANY_PHONE_PRIMARY; ?>"><?php echo COMPANY_PHONE_PRIMARY; ?></a><br>
                                <a href="tel:<?php echo COMPANY_PHONE_SECONDARY; ?>"><?php echo COMPANY_PHONE_SECONDARY; ?></a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <a href="mailto:<?php echo COMPANY_EMAIL_MAIN; ?>"><?php echo COMPANY_EMAIL_MAIN; ?></a><br>
                                <a href="mailto:<?php echo COMPANY_EMAIL_SUPPORT; ?>"><?php echo COMPANY_EMAIL_SUPPORT; ?></a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="contact-text">
                                <a href="<?php echo whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I need information about GPS tracking services.'); ?>" 
                                   target="_blank" class="whatsapp-link">
                                    <?php echo COMPANY_WHATSAPP_1; ?>
                                </a><br>
                                <a href="<?php echo whatsapp_url(COMPANY_WHATSAPP_2, 'Hello! I need information about GPS tracking services.'); ?>" 
                                   target="_blank" class="whatsapp-link">
                                    <?php echo COMPANY_WHATSAPP_2; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="footer-copyright">
                        <p>&copy; <?php echo get_current_year(); ?> <?php echo COMPANY_NAME; ?>. All rights reserved.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="footer-bottom-links">
                        <a href="<?php echo APP_URL; ?>/privacy-policy.php">Privacy Policy</a>
                        <a href="<?php echo APP_URL; ?>/terms.php">Terms of Service</a>
                        <a href="<?php echo APP_URL; ?>/sitemap.xml">Sitemap</a>
                    </div>
                </div>
            </div>
            
            <!-- Developer Credit -->
            <div class="developer-credit">
                <div class="row">
                    <div class="col-12 text-center">
                        <p class="dev-credit-text">
                            <i class="fas fa-code"></i>
                            Developed with <i class="fas fa-heart text-danger"></i> by 
                            <a href="mailto:<?php echo DEVELOPER_EMAIL; ?>" class="dev-link">
                                <?php echo DEVELOPER_NAME; ?>
                            </a>
                            <span class="dev-separator">•</span>
                            <a href="<?php echo DEVELOPER_WEBSITE; ?>" target="_blank" class="dev-link">
                                <i class="fab fa-github"></i> GitHub
                            </a>
                            <span class="dev-separator">•</span>
                            <span class="dev-year"><?php echo DEVELOPMENT_YEAR; ?></span>
                        </p>
                        <p class="dev-tech">
                            <small>
                                <i class="fab fa-php"></i> PHP • 
                                <i class="fab fa-js-square"></i> JavaScript • 
                                <i class="fab fa-css3-alt"></i> CSS3 • 
                                <i class="fab fa-html5"></i> HTML5 •
                                <i class="fas fa-mobile-alt"></i> Responsive Design
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.footer {
    background: var(--dark-gradient);
    color: rgba(255, 255, 255, 0.8);
    position: relative;
    overflow: hidden;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: var(--primary-gradient);
}

.footer-main {
    padding: 4rem 0 2rem;
}

.footer-section {
    margin-bottom: 2rem;
}

/* Footer Brand */
.footer-brand {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.footer-brand .brand-logo {
    width: 50px;
    height: 50px;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.footer-brand h4 {
    margin: 0;
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
}

.footer-brand p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.8;
}

.footer-description {
    line-height: 1.6;
    margin-bottom: 2rem;
    opacity: 0.9;
}

/* Social Links */
.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.social-link:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

/* Footer Titles */
.footer-title {
    color: white;
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 1.5rem;
    position: relative;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 30px;
    height: 2px;
    background: var(--primary-gradient);
}

/* Footer Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.75rem;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem 0;
}

.footer-links a:hover {
    color: var(--primary-color);
    padding-left: 0.5rem;
}

.footer-links a i {
    width: 16px;
    text-align: center;
    font-size: 0.875rem;
    opacity: 0.7;
}

/* Contact Items */
.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.contact-icon {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    font-size: 1.1rem;
    flex-shrink: 0;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.contact-text {
    line-height: 1.5;
}

.contact-text a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-text a:hover {
    color: var(--primary-color);
}

.whatsapp-link {
    color: #25d366 !important;
}

.whatsapp-link:hover {
    color: #128c7e !important;
}

/* Footer Bottom */
.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 2rem 0 1rem;
    margin-top: 2rem;
}

.footer-copyright {
    text-align: left;
}

.footer-bottom-links {
    display: flex;
    gap: 2rem;
    justify-content: flex-end;
}

.footer-bottom-links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.footer-bottom-links a:hover {
    color: var(--primary-color);
}

/* Developer Credit */
.developer-credit {
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    padding: 1.5rem 0 0.5rem;
    margin-top: 1rem;
    background: rgba(0, 0, 0, 0.2);
}

.dev-credit-text {
    margin: 0;
    font-size: 0.875rem;
    opacity: 0.8;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.dev-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.dev-link:hover {
    color: var(--warning-color);
    text-decoration: underline;
}

.dev-separator {
    opacity: 0.5;
    margin: 0 0.25rem;
}

.dev-year {
    opacity: 0.7;
}

.dev-tech {
    margin: 0.5rem 0 0;
    opacity: 0.6;
}

.dev-tech i {
    margin-right: 0.25rem;
}

.fa-heart {
    animation: heartbeat 2s ease-in-out infinite;
}

@keyframes heartbeat {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer-main {
        padding: 3rem 0 1.5rem;
    }
    
    .footer-brand {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .social-links {
        justify-content: center;
        margin-top: 1rem;
    }
    
    .footer-copyright {
        text-align: center;
        margin-bottom: 1rem;
    }
    
    .footer-bottom-links {
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .dev-credit-text {
        font-size: 0.8rem;
        text-align: center;
    }
    
    .dev-tech {
        text-align: center;
    }
    
    .contact-item {
        justify-content: center;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .footer-section {
        text-align: center;
    }
    
    .footer-title::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .social-links {
        gap: 0.75rem;
    }
    
    .social-link {
        width: 35px;
        height: 35px;
        font-size: 0.9rem;
    }
}

/* Dark mode compatibility */
@media (prefers-color-scheme: dark) {
    .footer {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    }
}

/* Print styles */
@media print {
    .footer {
        background: white !important;
        color: black !important;
    }
    
    .footer * {
        color: black !important;
    }
    
    .social-links,
    .developer-credit {
        display: none !important;
    }
}
</style>

<script>
// Footer interactions
document.addEventListener('DOMContentLoaded', function() {
    // Animate social links on hover
    const socialLinks = document.querySelectorAll('.social-link');
    socialLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) rotate(5deg)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) rotate(0deg)';
        });
    });
    
    // Add ripple effect to contact icons
    const contactIcons = document.querySelectorAll('.contact-icon');
    contactIcons.forEach(icon => {
        icon.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            `;
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
});

// Add ripple animation
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(2);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>
