<?php
// Start session first
session_start();

// Include config
require_once '../includes/config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak. Halaman untuk admin saja.";
    header("Location: ../index.php");
    exit();
}

// Get statistics
$users_count = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch(PDO::FETCH_ASSOC)['total'];
$sellers_count = $pdo->query("SELECT COUNT(*) as total FROM sellers")->fetch(PDO::FETCH_ASSOC)['total'];
$products_count = $pdo->query("SELECT COUNT(*) as total FROM products")->fetch(PDO::FETCH_ASSOC)['total'];
$orders_count = $pdo->query("SELECT COUNT(*) as total FROM orders")->fetch(PDO::FETCH_ASSOC)['total'];
$pending_sellers = $pdo->query("SELECT COUNT(*) as total FROM sellers WHERE is_approved = 0")->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Admin Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="../index.php" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Site</span>
                    </a>
                    <div class="h-6 w-px bg-gray-300"></div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-graduation-cap text-blue-600 text-2xl"></i>
                        <h1 class="text-2xl font-bold text-gray-800">KampusHub <span class="text-sm font-normal text-gray-600">Admin</span></h1>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Halo, <?php echo $_SESSION['user_name']; ?></span>
                    <div class="flex items-center space-x-2 bg-red-100 text-red-800 px-3 py-1 rounded-full">
                        <i class="fas fa-shield-alt"></i>
                        <span class="text-sm font-medium">Admin</span>
                    </div>
                    <a href="../logout.php" class="text-gray-700 hover:text-red-600">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>

        <!-- Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo $_SESSION['success_message']; ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?php echo $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $users_count; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <i class="fas fa-store text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Sellers</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $sellers_count; ?></p>
                        <?php if ($pending_sellers > 0): ?>
                            <p class="text-xs text-red-600 mt-1"><?php echo $pending_sellers; ?> pending approval</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <i class="fas fa-box text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Products</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $products_count; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <i class="fas fa-shopping-cart text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $orders_count; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h2>
                <div class="grid grid-cols-2 gap-4">
                    <a href="sellers.php" class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center hover:bg-blue-100 transition-colors">
                        <i class="fas fa-store text-blue-600 text-2xl mb-2"></i>
                        <p class="font-medium text-blue-800">Kelola Seller</p>
                        <?php if ($pending_sellers > 0): ?>
                            <span class="inline-block bg-red-500 text-white text-xs px-2 py-1 rounded-full mt-1">
                                <?php echo $pending_sellers; ?> pending
                            </span>
                        <?php endif; ?>
                    </a>

                    <a href="products.php" class="bg-green-50 border border-green-200 rounded-lg p-4 text-center hover:bg-green-100 transition-colors">
                        <i class="fas fa-box text-green-600 text-2xl mb-2"></i>
                        <p class="font-medium text-green-800">Kelola Produk</p>
                    </a>

                    <a href="users.php" class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center hover:bg-purple-100 transition-colors">
                        <i class="fas fa-users text-purple-600 text-2xl mb-2"></i>
                        <p class="font-medium text-purple-800">Kelola User</p>
                    </a>

                    <a href="orders.php" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center hover:bg-yellow-100 transition-colors">
                        <i class="fas fa-shopping-cart text-yellow-600 text-2xl mb-2"></i>
                        <p class="font-medium text-yellow-800">Kelola Order</p>
                    </a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Pesanan Terbaru</h2>
                <?php
                $recent_orders = $pdo->query("
                    SELECT o.*, u.name as customer_name, p.name as product_name 
                    FROM orders o 
                    JOIN users u ON o.customer_id = u.id 
                    JOIN products p ON o.product_id = p.id 
                    ORDER BY o.created_at DESC 
                    LIMIT 5
                ")->fetchAll(PDO::FETCH_ASSOC);
                ?>
                
                <div class="space-y-4">
                    <?php if (count($recent_orders) > 0): ?>
                        <?php foreach ($recent_orders as $order): ?>
                            <div class="flex justify-between items-center border-b border-gray-200 pb-3 last:border-0">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo $order['invoice_code']; ?></p>
                                    <p class="text-sm text-gray-600"><?php echo $order['customer_name']; ?> - <?php echo $order['product_name']; ?></p>
                                    <p class="text-sm text-gray-500"><?php echo 'Rp ' . number_format($order['total_price'], 0, ',', '.'); ?></p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    <?php echo $order['status'] == 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($order['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                           'bg-blue-100 text-blue-800'); ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Belum ada pesanan</p>
                    <?php endif; ?>
                </div>
                <div class="mt-4 text-center">
                    <a href="orders.php" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Semua Pesanan →</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-200 py-4 mt-8">
        <div class="container mx-auto px-4 text-center text-gray-600">
            <p>&copy; <?php echo date('Y'); ?> KampusHub Admin Panel. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>