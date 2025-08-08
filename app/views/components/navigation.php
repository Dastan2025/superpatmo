<?php
/**
 * Navigation Component
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

$current_page = get_current_page();
$nav_items = [
    'home' => ['url' => APP_URL . '/', 'label' => 'Home', 'icon' => 'fas fa-home'],
    'about' => ['url' => APP_URL . '/about.php', 'label' => 'About Us', 'icon' => 'fas fa-info-circle'],
    'features' => ['url' => APP_URL . '/features.php', 'label' => 'Features', 'icon' => 'fas fa-star'],
    'solutions' => ['url' => APP_URL . '/solutions.php', 'label' => 'Solutions', 'icon' => 'fas fa-lightbulb'],
    'contact' => ['url' => APP_URL . '/contact.php', 'label' => 'Contact', 'icon' => 'fas fa-envelope']
];
?>

<nav class="navbar" id="mainNavbar">
    <div class="container">
        <div class="navbar-content">
            <!-- Brand -->
            <a href="<?php echo APP_URL; ?>/" class="navbar-brand">
                <div class="brand-logo">
                    <i class="fas fa-satellite-dish"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-name"><?php echo APP_NAME; ?></span>
                    <span class="brand-tagline"><?php echo SITE_TAGLINE; ?></span>
                </div>
            </a>
            
            <!-- Desktop Navigation -->
            <ul class="navbar-nav desktop-nav">
                <?php foreach ($nav_items as $key => $item): ?>
                    <li class="nav-item">
                        <a href="<?php echo $item['url']; ?>" 
                           class="nav-link <?php echo ($current_page === $key || ($current_page === 'index' && $key === 'home')) ? 'active' : ''; ?>">
                            <i class="<?php echo $item['icon']; ?>"></i>
                            <span><?php echo $item['label']; ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
                
                <!-- Services Dropdown -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" id="servicesDropdown" role="button">
                        <i class="fas fa-cogs"></i>
                        <span>Services</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                        <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/fuel-monitoring.php">
                            <i class="fas fa-gas-pump"></i>Fuel Monitoring
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/tire-management.php">
                            <i class="fas fa-tire"></i>Tire Management
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/video-telematics.php">
                            <i class="fas fa-video"></i>Video Telematics
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/fleet-tracking.php">
                            <i class="fas fa-truck"></i>Fleet Tracking
                        </a></li>
                    </ul>
                </li>
                
                <!-- CTA Buttons -->
                <li class="nav-item cta-buttons">
                    <a href="<?php echo whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I need information about GPS tracking services.'); ?>" 
                       target="_blank" 
                       class="btn btn-outline btn-sm">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-phone"></i>
                        <span>Get Quote</span>
                    </a>
                </li>
            </ul>
            
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle mobile menu">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-menu-content">
                <ul class="mobile-nav-list">
                    <?php foreach ($nav_items as $key => $item): ?>
                        <li class="mobile-nav-item">
                            <a href="<?php echo $item['url']; ?>" 
                               class="mobile-nav-link <?php echo ($current_page === $key || ($current_page === 'index' && $key === 'home')) ? 'active' : ''; ?>">
                                <i class="<?php echo $item['icon']; ?>"></i>
                                <span><?php echo $item['label']; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    
                    <!-- Mobile Services -->
                    <li class="mobile-nav-item mobile-services">
                        <div class="mobile-services-header">
                            <i class="fas fa-cogs"></i>
                            <span>Our Services</span>
                        </div>
                        <ul class="mobile-services-list">
                            <li><a href="<?php echo APP_URL; ?>/fuel-monitoring.php" class="mobile-service-link">
                                <i class="fas fa-gas-pump"></i>Fuel Monitoring
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/tire-management.php" class="mobile-service-link">
                                <i class="fas fa-tire"></i>Tire Management
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/video-telematics.php" class="mobile-service-link">
                                <i class="fas fa-video"></i>Video Telematics
                            </a></li>
                            <li><a href="<?php echo APP_URL; ?>/fleet-tracking.php" class="mobile-service-link">
                                <i class="fas fa-truck"></i>Fleet Tracking
                            </a></li>
                        </ul>
                    </li>
                    
                    <!-- Mobile CTAs -->
                    <li class="mobile-nav-item mobile-cta">
                        <div class="mobile-cta-buttons">
                            <a href="<?php echo whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I need information about GPS tracking services.'); ?>" 
                               target="_blank" 
                               class="btn btn-success btn-block">
                                <i class="fab fa-whatsapp"></i>
                                Chat on WhatsApp
                            </a>
                            <a href="tel:<?php echo COMPANY_PHONE_PRIMARY; ?>" class="btn btn-primary btn-block">
                                <i class="fas fa-phone"></i>
                                Call Now
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<style>
/* Navbar Styles */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    padding: 0.75rem 0;
}

.navbar.scrolled {
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    padding: 0.5rem 0;
}

.navbar-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Brand */
.navbar-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    color: var(--text-dark);
    transition: transform 0.3s ease;
}

.navbar-brand:hover {
    transform: scale(1.02);
    color: var(--primary-color);
}

.brand-logo {
    width: 50px;
    height: 50px;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    position: relative;
    overflow: hidden;
}

.brand-logo::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: rotate(45deg);
    animation: shimmer 3s ease-in-out infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
}

.brand-text {
    display: flex;
    flex-direction: column;
}

.brand-name {
    font-family: var(--font-family-heading);
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1;
    background: var(--primary-gradient);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.brand-tagline {
    font-size: 0.75rem;
    color: var(--text-light);
    font-weight: 500;
    margin-top: 0.25rem;
}

/* Desktop Navigation */
.desktop-nav {
    display: flex;
    align-items: center;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 2rem;
}

.nav-item {
    position: relative;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-dark);
    text-decoration: none;
    font-weight: 500;
    padding: 0.5rem 0;
    position: relative;
    transition: all 0.3s ease;
}

.nav-link:hover {
    color: var(--primary-color);
    transform: translateY(-2px);
}

.nav-link.active {
    color: var(--primary-color);
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary-gradient);
    transition: width 0.3s ease;
}

.nav-link:hover::after,
.nav-link.active::after {
    width: 100%;
}

/* Dropdown */
.dropdown {
    position: relative;
}

.dropdown-toggle {
    cursor: pointer;
}

.dropdown-icon {
    font-size: 0.75rem;
    transition: transform 0.3s ease;
}

.dropdown:hover .dropdown-icon {
    transform: rotate(180deg);
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    border-radius: var(--border-radius-md);
    box-shadow: var(--shadow-xl);
    border: 1px solid rgba(0, 0, 0, 0.1);
    min-width: 220px;
    padding: 0.75rem 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1001;
    margin-top: 1rem;
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    margin-top: 0.5rem;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--text-dark);
    text-decoration: none;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background: var(--light-color);
    color: var(--primary-color);
    padding-left: 2rem;
}

.dropdown-item i {
    width: 20px;
    text-align: center;
    color: var(--primary-color);
}

/* CTA Buttons */
.cta-buttons {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* Mobile Menu Toggle */
.mobile-menu-toggle {
    display: none;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 40px;
    height: 40px;
    background: none;
    border: none;
    cursor: pointer;
    gap: 3px;
}

.hamburger-line {
    width: 25px;
    height: 3px;
    background: var(--text-dark);
    border-radius: 2px;
    transition: all 0.3s ease;
    transform-origin: center;
}

.mobile-menu-toggle.active .hamburger-line:nth-child(1) {
    transform: rotate(45deg) translate(6px, 6px);
}

.mobile-menu-toggle.active .hamburger-line:nth-child(2) {
    opacity: 0;
}

.mobile-menu-toggle.active .hamburger-line:nth-child(3) {
    transform: rotate(-45deg) translate(6px, -6px);
}

/* Mobile Menu */
.mobile-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: var(--shadow-lg);
    transform: translateY(-100%);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    max-height: calc(100vh - 80px);
    overflow-y: auto;
}

.mobile-menu.active {
    transform: translateY(0);
    opacity: 1;
    visibility: visible;
}

.mobile-menu-content {
    padding: 1.5rem;
}

.mobile-nav-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.mobile-nav-item {
    margin-bottom: 0.5rem;
}

.mobile-nav-link {
    display: flex;
    align-items: center;
    gap: 1rem;
    color: var(--text-dark);
    text-decoration: none;
    padding: 1rem;
    border-radius: var(--border-radius-md);
    font-weight: 500;
    transition: all 0.3s ease;
}

.mobile-nav-link:hover,
.mobile-nav-link.active {
    background: var(--light-color);
    color: var(--primary-color);
}

.mobile-nav-link i {
    width: 20px;
    text-align: center;
    color: var(--primary-color);
}

.mobile-services {
    margin: 1rem 0;
}

.mobile-services-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--light-color);
    border-radius: var(--border-radius-md);
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.mobile-services-list {
    list-style: none;
    margin: 0;
    padding-left: 2rem;
}

.mobile-service-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--text-light);
    text-decoration: none;
    padding: 0.75rem 1rem;
    border-radius: var(--border-radius-sm);
    font-weight: 500;
    transition: all 0.3s ease;
}

.mobile-service-link:hover {
    background: rgba(102, 126, 234, 0.1);
    color: var(--primary-color);
}

.mobile-cta {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--light-color);
}

.mobile-cta-buttons {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.btn-block {
    width: 100%;
    justify-content: center;
}

/* Responsive Design */
@media (max-width: 992px) {
    .desktop-nav {
        display: none;
    }
    
    .mobile-menu-toggle {
        display: flex;
    }
    
    .brand-name {
        font-size: 1.25rem;
    }
    
    .brand-tagline {
        font-size: 0.7rem;
    }
}

@media (max-width: 768px) {
    .brand-logo {
        width: 45px;
        height: 45px;
        font-size: 1.25rem;
    }
    
    .brand-name {
        font-size: 1.125rem;
    }
    
    .navbar {
        padding: 0.5rem 0;
    }
}
</style>
