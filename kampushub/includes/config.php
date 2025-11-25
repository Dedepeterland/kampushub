<?php
// Start session and output buffering at the very beginning
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Start output buffering
if (!headers_sent() && !ob_get_level()) {
    ob_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kampushub');

// Site configuration
define('SITE_URL', 'http://localhost/kampushub');
define('SITE_NAME', 'KampusHub');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Handle error without output if headers not sent
    if (!headers_sent()) {
        die("Connection failed: " . $e->getMessage());
    } else {
        error_log("Database connection failed: " . $e->getMessage());
        echo "<script>alert('Database connection error. Please try again.'); window.location.href='index.php';</script>";
        exit();
    }
}

// Include functions (tanpa circular include)
require_once 'functions.php';
require_once 'auth.php';
?>