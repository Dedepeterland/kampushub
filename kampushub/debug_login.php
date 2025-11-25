<?php
session_start();
include 'includes/auth.php';

echo "<h1>Debug Login</h1>";

// Test database connection
try {
    $host = 'localhost';
    $dbname = 'kampushub';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Database connected</p>";
    
    // Check admin user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'admin@kampushub.com'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<p style='color: green;'>✅ Admin user found</p>";
        echo "<pre>Admin data: " . print_r($admin, true) . "</pre>";
    } else {
        echo "<p style='color: red;'>❌ Admin user NOT found</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test login function
echo "<h2>Test Login Function</h2>";
$test_result = loginUser('admin@kampushub.com', 'password');
echo "<pre>Login result: " . print_r($test_result, true) . "</pre>";

echo "<h2>Current Session</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

echo "<p><a href='test_admin.php'>Try Access Admin</a></p>";
?>