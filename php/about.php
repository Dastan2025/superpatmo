<?php
/**
 * About Us Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Set page data
$page_title = get_page_title('About Us - Professional GPS Tracking Company in Tanzania');
$page_description = 'Learn about PatmoGPS Tanzania, the leading provider of GPS tracking solutions. Our mission, vision, and commitment to excellence in fleet management services.';
$page_keywords = 'about PatmoGPS, GPS company Tanzania, fleet management company, vehicle tracking experts, Dar es Salaam GPS';
$body_class = 'about-page';

// Render the about page
render_view('pages/about', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class
]);
