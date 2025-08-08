<?php
/**
 * Main Layout Template
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

if (!defined('APP_NAME')) {
    die('Direct access not allowed');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : get_page_title(); ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : APP_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo isset($page_keywords) ? htmlspecialchars($page_keywords) : SITE_KEYWORDS; ?>">
    <meta name="author" content="<?php echo SITE_AUTHOR_META; ?>">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title) : get_page_title(); ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : APP_DESCRIPTION; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo APP_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:site_name" content="<?php echo APP_NAME; ?>">
    <meta property="og:image" content="<?php echo img_url('og-image.jpg'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@patmogps">
    <meta name="twitter:creator" content="@erickWDaniel">
    <meta name="twitter:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title) : get_page_title(); ?>">
    <meta name="twitter:description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : APP_DESCRIPTION; ?>">
    <meta name="twitter:image" content="<?php echo img_url('twitter-card.jpg'); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo asset_url('favicon.ico'); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo img_url('favicon-32x32.png'); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo img_url('favicon-16x16.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo img_url('apple-touch-icon.png'); ?>">
    <link rel="mask-icon" href="<?php echo img_url('safari-pinned-tab.svg'); ?>" color="#667eea">
    <meta name="msapplication-TileColor" content="#667eea">
    <meta name="theme-color" content="#667eea">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo APP_URL . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plq7G5tGm0rU+1SPhVotteLpBERwTkw==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo css_url('main.css?v=' . APP_VERSION); ?>">
    
    <!-- Additional CSS -->
    <?php if (isset($additional_css) && is_array($additional_css)): ?>
        <?php foreach ($additional_css as $css_file): ?>
            <link rel="stylesheet" href="<?php echo css_url($css_file . '?v=' . APP_VERSION); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Custom CSS -->
    <?php if (isset($custom_css)): ?>
        <style><?php echo $custom_css; ?></style>
    <?php endif; ?>
    
    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?php echo COMPANY_NAME; ?>",
        "alternateName": "<?php echo APP_NAME; ?>",
        "url": "<?php echo APP_URL; ?>",
        "logo": "<?php echo img_url('logo.png'); ?>",
        "description": "<?php echo APP_DESCRIPTION; ?>",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo COMPANY_ADDRESS; ?>",
            "addressLocality": "<?php echo COMPANY_CITY; ?>",
            "addressCountry": "<?php echo COMPANY_COUNTRY; ?>",
            "postalCode": "<?php echo COMPANY_POSTAL; ?>"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "<?php echo COMPANY_PHONE_PRIMARY; ?>",
            "contactType": "customer service",
            "availableLanguage": ["English", "Swahili"]
        },
        "sameAs": [
            "<?php echo SOCIAL_FACEBOOK; ?>",
            "<?php echo SOCIAL_TWITTER; ?>",
            "<?php echo SOCIAL_LINKEDIN; ?>",
            "<?php echo SOCIAL_INSTAGRAM; ?>"
        ],
        "founder": {
            "@type": "Person",
            "name": "<?php echo DEVELOPER_NAME; ?>",
            "email": "<?php echo DEVELOPER_EMAIL; ?>"
        }
    }
    </script>
    
    <!-- Google Analytics -->
    <?php if (defined('GA_TRACKING_ID') && !empty(GA_TRACKING_ID)): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo GA_TRACKING_ID; ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo GA_TRACKING_ID; ?>');
    </script>
    <?php endif; ?>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo generate_csrf_token(); ?>">
</head>
<body <?php echo isset($body_class) ? 'class="' . htmlspecialchars($body_class) . '"' : ''; ?>>
    
    <!-- Loading Screen -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loading-content">
            <div class="loading-logo">
                <img src="<?php echo img_url('logo.png'); ?>" alt="<?php echo APP_NAME; ?>">
            </div>
            <div class="loading-spinner">
                <div class="spinner"></div>
            </div>
            <div class="loading-text">Loading <?php echo APP_NAME; ?>...</div>
        </div>
    </div>
    
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress-container">
        <div class="scroll-progress" id="scrollProgress"></div>
    </div>
    
    <!-- Skip to Content (Accessibility) -->
    <a href="#main-content" class="skip-link">Skip to main content</a>
    
    <!-- Navigation -->
    <?php if (!isset($hide_navigation) || !$hide_navigation): ?>
        <?php include APP_PATH . '/views/components/navigation.php'; ?>
    <?php endif; ?>
    
    <!-- Flash Messages -->
    <?php $flash_messages = get_flash_messages(); ?>
    <?php if (!empty($flash_messages)): ?>
        <div class="flash-messages">
            <?php foreach ($flash_messages as $message): ?>
                <div class="alert alert-<?php echo $message['type']; ?> alert-dismissible" role="alert">
                    <i class="fas fa-<?php echo $message['type'] === 'success' ? 'check-circle' : ($message['type'] === 'danger' ? 'exclamation-circle' : 'info-circle'); ?> me-2"></i>
                    <?php echo htmlspecialchars($message['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main id="main-content" role="main">
        <?php echo $content; ?>
    </main>
    
    <!-- Footer -->
    <?php if (!isset($hide_footer) || !$hide_footer): ?>
        <?php include APP_PATH . '/views/components/footer.php'; ?>
    <?php endif; ?>
    
    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>
    
    <!-- Cookie Consent (if needed) -->
    <?php if (defined('COOKIE_CONSENT_ENABLED') && COOKIE_CONSENT_ENABLED): ?>
    <div class="cookie-consent" id="cookieConsent">
        <div class="cookie-content">
            <p>We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.</p>
            <div class="cookie-actions">
                <button class="btn btn-primary btn-sm" onclick="acceptCookies()">Accept</button>
                <button class="btn btn-outline btn-sm" onclick="declineCookies()">Decline</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- JavaScript Libraries -->
    <script src="<?php echo js_url('main.js?v=' . APP_VERSION); ?>"></script>
    
    <!-- Additional JavaScript -->
    <?php if (isset($additional_js) && is_array($additional_js)): ?>
        <?php foreach ($additional_js as $js_file): ?>
            <script src="<?php echo js_url($js_file . '?v=' . APP_VERSION); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Custom JavaScript -->
    <?php if (isset($custom_js)): ?>
        <script><?php echo $custom_js; ?></script>
    <?php endif; ?>
    
    <!-- WhatsApp Widget -->
    <div class="whatsapp-widget">
        <a href="<?php echo whatsapp_url(COMPANY_WHATSAPP_1, 'Hello! I\'m interested in your GPS tracking services.'); ?>" 
           target="_blank" 
           class="whatsapp-btn animate-pulse"
           title="Chat with us on WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>
    
    <style>
    /* Loading Screen */
    .loading-screen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--primary-gradient);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.3s ease;
    }
    
    .loading-content {
        text-align: center;
        color: white;
    }
    
    .loading-logo img {
        width: 80px;
        height: auto;
        margin-bottom: 2rem;
        filter: brightness(0) invert(1);
    }
    
    .spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-top: 3px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 1rem;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .loading-text {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    
    /* Scroll Progress */
    .scroll-progress-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        z-index: 1001;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .scroll-progress {
        height: 100%;
        background: var(--primary-gradient);
        width: 0%;
        transition: width 0.2s ease;
    }
    
    /* Skip Link */
    .skip-link {
        position: absolute;
        top: -40px;
        left: 6px;
        background: var(--primary-color);
        color: white;
        padding: 8px;
        text-decoration: none;
        border-radius: 4px;
        z-index: 1000;
        transition: top 0.3s;
    }
    
    .skip-link:focus {
        top: 6px;
    }
    
    /* Flash Messages */
    .flash-messages {
        position: fixed;
        top: 100px;
        right: 20px;
        z-index: 1050;
        max-width: 400px;
    }
    
    .alert {
        padding: 1rem 1.5rem;
        border-radius: var(--border-radius-md);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        box-shadow: var(--shadow-lg);
        animation: slideInRight 0.3s ease;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .btn-close {
        background: none;
        border: none;
        font-size: 1rem;
        margin-left: auto;
        cursor: pointer;
        opacity: 0.5;
        transition: opacity 0.3s;
    }
    
    .btn-close:hover {
        opacity: 1;
    }
    
    /* Back to Top */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        border: none;
        cursor: pointer;
        box-shadow: var(--shadow-lg);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 999;
    }
    
    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-top:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-xl);
    }
    
    /* WhatsApp Widget */
    .whatsapp-widget {
        position: fixed;
        bottom: 30px;
        left: 30px;
        z-index: 998;
    }
    
    .whatsapp-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #25d366;
        color: white;
        text-decoration: none;
        font-size: 1.5rem;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }
    
    .whatsapp-btn:hover {
        transform: scale(1.1);
        box-shadow: var(--shadow-xl);
        color: white;
    }
    
    /* Cookie Consent */
    .cookie-consent {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: var(--dark-gradient);
        color: white;
        padding: 1rem;
        z-index: 1000;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    
    .cookie-consent.show {
        transform: translateY(0);
    }
    
    .cookie-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        max-width: 1200px;
        margin: 0 auto;
        gap: 2rem;
    }
    
    .cookie-actions {
        display: flex;
        gap: 1rem;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .flash-messages {
            right: 10px;
            left: 10px;
            max-width: none;
        }
        
        .whatsapp-widget {
            bottom: 100px;
            left: 20px;
        }
        
        .back-to-top {
            bottom: 100px;
            right: 20px;
        }
        
        .cookie-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
    }
    </style>
    
    <script>
    // Back to top functionality
    window.addEventListener('scroll', function() {
        const backToTop = document.getElementById('backToTop');
        if (window.scrollY > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
    
    document.getElementById('backToTop').addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Auto-hide flash messages
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(100%)';
            setTimeout(function() {
                alert.remove();
            }, 300);
        });
    }, 5000);
    
    // Cookie consent
    function acceptCookies() {
        document.getElementById('cookieConsent').style.display = 'none';
        localStorage.setItem('cookieConsent', 'accepted');
    }
    
    function declineCookies() {
        document.getElementById('cookieConsent').style.display = 'none';
        localStorage.setItem('cookieConsent', 'declined');
    }
    
    // Show cookie consent if not set
    if (document.getElementById('cookieConsent') && !localStorage.getItem('cookieConsent')) {
        setTimeout(function() {
            document.getElementById('cookieConsent').classList.add('show');
        }, 2000);
    }
    </script>
    
    <!-- Developer Credit -->
    <!-- Website developed by Erick Wilfred Daniel (erickwilfreddaniel@gmail.com) -->
    
</body>
</html>
