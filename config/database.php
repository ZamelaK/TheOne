<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'nextstep_college');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create PDO connection
$pdo = null;
$dbConnected = false;

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    $dbConnected = true;
} catch (PDOException $e) {
    // Database not available - this is expected on Replit without MySQL setup
    // The application will run in demo mode without database persistence
    error_log("Database connection failed: " . $e->getMessage());
    $pdo = null;
    $dbConnected = false;
}
