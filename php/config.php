<?php
// PatmoGPS Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'patmogps_user');
define('DB_PASS', 'PatmoGPS2025!');
define('DB_NAME', 'patmogps_db');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Set charset to UTF8
    $pdo->exec("SET NAMES utf8");
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}
?>
