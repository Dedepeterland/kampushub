<?php
session_start();
echo "<h1>Debug Session</h1>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Session Status</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Name: " . session_name() . "<br>";
echo "Session Status: " . session_status() . "<br>";

echo "<p><a href='login.php'>Login</a> | <a href='test_admin.php'>Test Admin</a></p>";
?>