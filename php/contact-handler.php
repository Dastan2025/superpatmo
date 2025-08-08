<?php
// Contact form handler
require_once __DIR__ . '/config/config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize response
$response = [
    'success' => false,
    'message' => '',
    'errors' => []
];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize form data
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $company = sanitize_input($_POST['company'] ?? '');
    $service = sanitize_input($_POST['service'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    
    // Validate required fields
    if (empty($name)) {
        $response['errors']['name'] = 'Name is required';
    }
    
    if (empty($email)) {
        $response['errors']['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['errors']['email'] = 'Please enter a valid email address';
    }
    
    if (empty($phone)) {
        $response['errors']['phone'] = 'Phone number is required';
    }
    
    if (empty($message)) {
        $response['errors']['message'] = 'Message is required';
    }
    
    // If no errors, process the form
    if (empty($response['errors'])) {
        
        // Prepare email content
        $to = EMAIL_MAIN;
        $subject = 'New Contact Form Submission - ' . SITE_NAME;
        
        $email_body = "
        <html>
        <head>
            <title>New Contact Form Submission</title>
        </head>
        <body>
            <h2>New Contact Form Submission</h2>
            <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
            <hr>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Company:</strong> " . ($company ?: 'Not provided') . "</p>
            <p><strong>Service Interest:</strong> " . ($service ?: 'Not specified') . "</p>
            <hr>
            <h3>Message:</h3>
            <p>" . nl2br($message) . "</p>
            <hr>
            <p><em>This message was sent from the contact form on " . SITE_NAME . " website.</em></p>
        </body>
        </html>
        ";
        
        // Email headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . FROM_NAME . " <" . FROM_EMAIL . ">" . "\r\n";
        $headers .= "Reply-To: $email" . "\r\n";
        
        // Try to send email
        try {
            if (mail($to, $subject, $email_body, $headers)) {
                $response['success'] = true;
                $response['message'] = 'Thank you for your message! We will get back to you within 24 hours.';
                
                // Log successful submission
                error_log("Contact form submission from: $name ($email)");
                
                // Optional: Save to database if you have one set up
                // saveContactSubmission($name, $email, $phone, $company, $service, $message);
                
            } else {
                $response['message'] = 'Sorry, there was an error sending your message. Please try again or contact us directly.';
                error_log("Failed to send contact form email from: $name ($email)");
            }
        } catch (Exception $e) {
            $response['message'] = 'Sorry, there was a technical error. Please contact us directly at ' . EMAIL_MAIN;
            error_log("Contact form error: " . $e->getMessage());
        }
    } else {
        $response['message'] = 'Please correct the errors below and try again.';
    }
    
    // If this is an AJAX request, return JSON
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    
    // For non-AJAX requests, redirect back with message
    $_SESSION['contact_response'] = $response;
    header('Location: contact.php');
    exit();
    
} else {
    // If not a POST request, redirect to contact page
    header('Location: contact.php');
    exit();
}

// Function to save contact submission to database (optional)
function saveContactSubmission($name, $email, $phone, $company, $service, $message) {
    try {
        $pdo = get_db_connection();
        if ($pdo) {
            $stmt = $pdo->prepare("
                INSERT INTO contact_submissions 
                (name, email, phone, company, service_interest, message, submitted_at, ip_address) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
            ");
            
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            
            $stmt->execute([
                $name, $email, $phone, $company, $service, $message, $ip_address
            ]);
            
            return true;
        }
    } catch (Exception $e) {
        error_log("Database error in contact submission: " . $e->getMessage());
        return false;
    }
    return false;
}
?>
