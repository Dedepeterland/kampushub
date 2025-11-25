<?php if (!isset($pdo)) include '../../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME . ' Admin'; ?></title>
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
                    <a href="index.php" class="flex items-center space-x-2">
                        <i class="fas fa-graduation-cap text-blue-600 text-2xl"></i>
                        <h1 class="text-2xl font-bold text-gray-800">KampusHub <span class="text-sm font-normal text-gray-600">Admin</span></h1>
                    </a>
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

    <!-- Admin Sidebar -->
    <div class="flex">
        <aside class="w-64 bg-white shadow-sm min-h-screen">
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="index.php" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="users.php" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
                            <i class="fas fa-users w-5"></i>
                            <span>Kelola Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="sellers.php" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'sellers.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
                            <i class="fas fa-store w-5"></i>
                            <span>Kelola Sellers</span>
                            <?php
                            $pending_count = $pdo->query("SELECT COUNT(*) as total FROM sellers WHERE is_approved = 0")->fetch(PDO::FETCH_ASSOC)['total'];
                            if ($pending_count > 0): ?>
                                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full"><?php echo $pending_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="products.php" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
                            <i class="fas fa-box w-5"></i>
                            <span>Kelola Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="orders.php" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
                            <i class="fas fa-shopping-cart w-5"></i>
                            <span>Kelola Orders</span>
                        </a>
                    </li>
                    <li>
                        <a href="categories.php" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'bg-blue-50 text-blue-600' : ''; ?>">
                            <i class="fas fa-tags w-5"></i>
                            <span>Kelola Categories</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">