<?php
session_start();
include 'includes/auth.php';

// Manual test login
$result = loginUser('admin@kampushub.com', 'password');
echo "<h1>Manual Login Test</h1>";
echo "<pre>";
print_r($result);
echo "</pre>";

echo "<h2>Session After Manual Login</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if ($result['success']) {
    echo "<p style='color: green;'>✅ Login BERHASIL</p>";
    echo "<p><a href='test_admin.php'>Coba Akses Admin</a></p>";
} else {
    echo "<p style='color: red;'>❌ Login GAGAL: " . $result['message'] . "</p>";
}
?>