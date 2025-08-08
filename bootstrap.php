<?php
/**
 * Bootstrap File
 * PatmoGPS Tanzania
 * 
 * Developed by: erickwilfreddaniel@gmail.com
 */

// Load configuration
require_once __DIR__ . '/config/app.php';

// Load core functions
require_once __DIR__ . '/includes/functions/core.php';
require_once __DIR__ . '/includes/functions/auth.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 1);
    ini_set('session.use_strict_mode', 1);
    session_start();
}

// Check maintenance mode
if (is_maintenance_mode()) {
    require_once __DIR__ . '/maintenance.php';
    exit();
}

// Set global error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    $error_message = "Error: [$errno] $errstr in $errfile on line $errline";
    log_error($error_message, [
        'errno' => $errno,
        'file' => $errfile,
        'line' => $errline,
        'url' => $_SERVER['REQUEST_URI'] ?? 'unknown'
    ]);
    
    if (DEBUG_MODE) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; margin: 20px 0; border-radius: 5px; border: 1px solid #f5c6cb;'>";
        echo "<h4>Development Error:</h4>";
        echo "<p><strong>$errstr</strong></p>";
        echo "<p>File: $errfile (Line: $errline)</p>";
        echo "</div>";
    }
    
    return true;
});

// Set global exception handler
set_exception_handler(function($exception) {
    $error_message = "Uncaught Exception: " . $exception->getMessage();
    log_error($error_message, [
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
        'trace' => $exception->getTraceAsString(),
        'url' => $_SERVER['REQUEST_URI'] ?? 'unknown'
    ]);
    
    if (DEBUG_MODE) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; margin: 20px 0; border-radius: 5px; border: 1px solid #f5c6cb;'>";
        echo "<h4>Uncaught Exception:</h4>";
        echo "<p><strong>" . $exception->getMessage() . "</strong></p>";
        echo "<p>File: " . $exception->getFile() . " (Line: " . $exception->getLine() . ")</p>";
        if (DEBUG_MODE) {
            echo "<pre style='background: #000; color: #0f0; padding: 10px; margin-top: 10px; border-radius: 3px; overflow: auto;'>";
            echo $exception->getTraceAsString();
            echo "</pre>";
        }
        echo "</div>";
    } else {
        http_response_code(500);
        echo "An error occurred. Please try again later.";
    }
});

// Initialize application
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
    .app-initializing {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
    }
    .init-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-top: 3px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
</head>
<body>
    <div class="app-initializing">
        <div class="init-spinner"></div>
    </div>
    <script>
        // Hide initialization screen after DOM loads
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.querySelector('.app-initializing').style.display = 'none';
            }, 500);
        });
    </script>
</body>
</html>
