<?php
/**
 * Contact Page
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Bootstrap the application
require_once __DIR__ . '/bootstrap.php';

// Set page data
$page_title = get_page_title('Contact Us - Get GPS Tracking Solutions in Tanzania');
$page_description = 'Contact PatmoGPS Tanzania for advanced GPS tracking solutions. Get quotes, technical support, and expert advice for your fleet management needs. Available 24/7.';
$page_keywords = 'contact PatmoGPS, GPS tracking support Tanzania, fleet management contact, vehicle tracking quotes, GPS solutions inquiry Tanzania';
$body_class = 'contact-page';

// Render the contact page
render_view('pages/contact', [
    'page_title' => $page_title,
    'page_description' => $page_description,
    'page_keywords' => $page_keywords,
    'body_class' => $body_class
]);
