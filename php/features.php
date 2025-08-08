<?php
/**
 * Features Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Set page data
$page_title = get_page_title('GPS Tracking Features - Advanced Fleet Management Solutions');
$page_description = 'Discover the powerful features of PatmoGPS Tanzania including real-time tracking, fuel monitoring, geofencing, and comprehensive reporting for your fleet.';
$page_keywords = 'GPS tracking features, real-time tracking, fleet management features, fuel monitoring, geofencing, vehicle reports Tanzania';
$body_class = 'features-page';

// Render the features page
render_view('pages/features', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class
]);
