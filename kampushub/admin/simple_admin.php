<?php
// Simple admin - start session first
session_start();

// Simple database connection
$host = 'localhost';
$dbname = 'kampushub';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<h1>Access Denied</h1>";
    echo "<p>You need to be admin to access this page.</p>";
    echo "<p><a href='../index.php'>Go back to site</a></p>";
    exit();
}

// Get simple stats
$users_count = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch(PDO::FETCH_ASSOC)['total'];
$sellers_count = $pdo->query("SELECT COUNT(*) as total FROM sellers")->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Admin - KampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Simple Admin Panel</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-2">Total Users</h2>
                <p class="text-3xl font-bold text-blue-600"><?php echo $users_count; ?></p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-2">Total Sellers</h2>
                <p class="text-3xl font-bold text-green-600"><?php echo $sellers_count; ?></p>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Quick Links</h2>
            <div class="space-y-2">
                <a href="sellers.php" class="block bg-blue-100 text-blue-800 p-3 rounded hover:bg-blue-200">Manage Sellers</a>
                <a href="../index.php" class="block bg-gray-100 text-gray-800 p-3 rounded hover:bg-gray-200">Back to Site</a>
                <a href="../logout.php" class="block bg-red-100 text-red-800 p-3 rounded hover:bg-red-200">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>