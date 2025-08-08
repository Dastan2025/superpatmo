<?php
/**
 * PatmoGPS Tanzania - Application Configuration
 * Professional GPS Tracking Solutions
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 * Website: https://github.com/erickWDaniel
 */

// Environment Configuration
define('APP_ENV', 'development'); // development, staging, production
define('DEBUG_MODE', APP_ENV === 'development');

// Application Settings
define('APP_NAME', 'PatmoGPS Tanzania');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost');
define('APP_AUTHOR', 'erickwilfreddaniel@gmail.com');
define('APP_DESCRIPTION', 'Professional GPS Tracking Solutions in Tanzania');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'patmogps_db');
define('DB_USER', 'patmogps_user');
define('DB_PASS', 'PatmoGPS2025!');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_TITLE', 'PatmoGPS Tanzania - Professional GPS Tracking Solutions');
define('SITE_TAGLINE', 'Secure • Monitor • Optimize');
define('SITE_KEYWORDS', 'GPS tracking Tanzania, fleet management, vehicle tracking, PatmoGPS, GPS solutions, Dar es Salaam');
define('SITE_AUTHOR_META', 'PatmoGPS Tanzania Team');

// Company Information
define('COMPANY_NAME', 'PATMO Tanzania Limited');
define('COMPANY_SLOGAN', 'Your Fleet, Our Priority');
define('COMPANY_ADDRESS', 'Victoria Area, Off Bagamoyo Road Street');
define('COMPANY_CITY', 'Dar es Salaam');
define('COMPANY_COUNTRY', 'Tanzania');
define('COMPANY_POSTAL', 'P.O. Box 3565');
define('COMPANY_PHONE_PRIMARY', '+255 753 587 561');
define('COMPANY_PHONE_SECONDARY', '+255 714 195 055');
define('COMPANY_WHATSAPP_1', '+255 753 587 561');
define('COMPANY_WHATSAPP_2', '+255 748 501 080');
define('COMPANY_EMAIL_MAIN', 'info@patmogps.co.tz');
define('COMPANY_EMAIL_SUPPORT', 'erickwilfreddaniel@gmail.com');
define('COMPANY_WEBSITE', 'https://patmogps.co.tz');

// Social Media
define('SOCIAL_FACEBOOK', '#');
define('SOCIAL_TWITTER', '#');
define('SOCIAL_LINKEDIN', '#');
define('SOCIAL_INSTAGRAM', '#');
define('SOCIAL_YOUTUBE', '#');

// Email Configuration
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'info@patmogps.co.tz');
define('MAIL_PASSWORD', 'your_app_password');
define('MAIL_FROM_EMAIL', 'info@patmogps.co.tz');
define('MAIL_FROM_NAME', 'PatmoGPS Tanzania');

// Path Configuration
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('VIEWS_PATH', APP_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('TEMPLATES_PATH', ROOT_PATH . '/templates');

// URL Configuration
define('ASSETS_URL', APP_URL . '/assets');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMG_URL', ASSETS_URL . '/images');

// Security Configuration
define('SECRET_KEY', 'patmogps_secret_key_2024_change_in_production');
define('ENCRYPTION_METHOD', 'AES-256-CBC');

// Cache Configuration
define('CACHE_ENABLED', false);
define('CACHE_DURATION', 3600); // 1 hour

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', STORAGE_PATH . '/logs/error.log');
}

// Timezone
date_default_timezone_set('Africa/Dar_es_Salaam');

// Session Start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Theme Configuration
define('THEME_PRIMARY_COLOR', '#667eea');
define('THEME_SECONDARY_COLOR', '#764ba2');
define('THEME_SUCCESS_COLOR', '#28a745');
define('THEME_DANGER_COLOR', '#dc3545');
define('THEME_WARNING_COLOR', '#ffc107');
define('THEME_INFO_COLOR', '#17a2b8');

// Business Statistics (can be made dynamic later)
define('STATS_ACTIVE_VEHICLES', '500+');
define('STATS_YEARS_EXPERIENCE', '5+');
define('STATS_HAPPY_CLIENTS', '200+');
define('STATS_SUPPORT_HOURS', '24/7');

// Feature Flags
define('FEATURE_MAINTENANCE_MODE', false);
define('FEATURE_CONTACT_FORM', true);
define('FEATURE_BLOG', false);
define('FEATURE_USER_REGISTRATION', true);
define('FEATURE_EMAIL_VERIFICATION', false); // Set to true if email verification is required

// Developer Information
define('DEVELOPER_NAME', 'Erick Wilfred Daniel');
define('DEVELOPER_EMAIL', 'erickwilfreddaniel@gmail.com');
define('DEVELOPER_WEBSITE', 'https://github.com/erickWDaniel');
define('DEVELOPMENT_YEAR', '2024');
?>
