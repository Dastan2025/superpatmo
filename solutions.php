<?php
/**
 * Solutions Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Set page data
$page_title = get_page_title('GPS Tracking Solutions - Comprehensive Fleet Management Services');
$page_description = 'Explore comprehensive GPS tracking solutions by PatmoGPS Tanzania including fleet management, fuel monitoring, security systems, and custom integrations for businesses.';
$page_keywords = 'GPS tracking solutions Tanzania, fleet management solutions, fuel monitoring services, vehicle security systems, business GPS solutions';
$body_class = 'solutions-page';

// Render the solutions page
render_view('pages/solutions', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class
]);
