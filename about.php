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
$page_title = get_page_title('About Us - Leading GPS Tracking Solutions in Tanzania');
$page_description = 'Learn about PatmoGPS Tanzania, our mission to provide advanced GPS tracking solutions, our experienced team, and our commitment to excellence in fleet management services.';
$page_keywords = 'about PatmoGPS, GPS tracking company Tanzania, fleet management experts, vehicle tracking services, PatmoGPS team, GPS solutions Tanzania';
$body_class = 'about-page';

// Render the about page
render_view('pages/about', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class
]);
