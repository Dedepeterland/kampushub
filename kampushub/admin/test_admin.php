<?php
session_start();

// AUTO-FIX: Jika user_id ada tapi role tidak
if (isset($_SESSION['user_id']) && !isset($_SESSION['role'])) {
    $host = 'localhost';
    $dbname = 'kampushub';
    $username = 'root';
    $password = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $_SESSION['role'] = $user['role'];
        }
    } catch(PDOException $e) {
        // Ignore error
    }
}

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<h1>Access Denied</h1>";
    echo "<p>You need to be admin to access this page.</p>";
    echo "<p>Current role: " . ($_SESSION['role'] ?? 'not set') . "</p>";
    echo "<p>User ID: " . ($_SESSION['user_id'] ?? 'not set') . "</p>";
    echo "<p><a href='login.php'>Login as Admin</a></p>";
    exit();
}

// Database connection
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

// Get stats
$users_count = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch(PDO::FETCH_ASSOC)['total'];
$sellers_count = $pdo->query("SELECT COUNT(*) as total FROM sellers")->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - KampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Admin Panel</h1>
            <div class="text-sm text-gray-600">
                Logged in as: <?php echo $_SESSION['user_email']; ?> (<?php echo $_SESSION['role']; ?>)
            </div>
        </div>
        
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
            <h2 class="text-xl font-semibold mb-4">Admin Menu</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="#" class="block bg-blue-100 text-blue-800 p-4 rounded hover:bg-blue-200 text-center">
                    <i class="fas fa-users text-2xl mb-2"></i>
                    <div>Manage Users</div>
                </a>
                <a href="#" class="block bg-green-100 text-green-800 p-4 rounded hover:bg-green-200 text-center">
                    <i class="fas fa-store text-2xl mb-2"></i>
                    <div>Manage Sellers</div>
                </a>
                <a href="index.php" class="block bg-gray-100 text-gray-800 p-4 rounded hover:bg-gray-200 text-center">
                    <i class="fas fa-home text-2xl mb-2"></i>
                    <div>Back to Site</div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>