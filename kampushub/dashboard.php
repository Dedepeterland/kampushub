<?php 
$page_title = "Dashboard Seller";
include 'includes/header.php'; 
?>

<?php
// Cek login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// CEK JIKA USER ADALAH SELLER YANG DISETUJUI
if ($_SESSION['role'] !== 'seller') {
    // Cek apakah punya toko tapi belum approved
    $seller_data = getSellerData($user_id);
    if ($seller_data) {
        if ($seller_data['is_approved']) {
            // Update role session
            $_SESSION['role'] = 'seller';
        } else {
            $_SESSION['error_message'] = "Toko Anda masih menunggu persetujuan admin.";
            redirect('become_seller.php');
        }
    } else {
        redirect('become_seller.php');
    }
}

// Ambil data seller
$stmt = $pdo->prepare("
    SELECT s.*, u.name, u.email, u.phone 
    FROM sellers s 
    JOIN users u ON s.user_id = u.id 
    WHERE s.user_id = ?
");
$stmt->execute([$user_id]);
$seller = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika seller tidak ditemukan, redirect ke become_seller
if (!$seller) {
    redirect('become_seller.php');
}

// Hitung statistik
$products_stmt = $pdo->prepare("SELECT COUNT(*) as total FROM products WHERE seller_id = ?");
$products_stmt->execute([$seller['id']]);
$total_products = $products_stmt->fetch(PDO::FETCH_ASSOC)['total'];

$orders_stmt = $pdo->prepare("
    SELECT COUNT(*) as total 
    FROM orders o 
    JOIN products p ON o.product_id = p.id 
    WHERE p.seller_id = ?
");
$orders_stmt->execute([$seller['id']]);
$total_orders = $orders_stmt->fetch(PDO::FETCH_ASSOC)['total'];

$revenue_stmt = $pdo->prepare("
    SELECT SUM(o.total_price) as total 
    FROM orders o 
    JOIN products p ON o.product_id = p.id 
    WHERE p.seller_id = ? AND o.payment_status = 'paid'
");
$revenue_stmt->execute([$seller['id']]);
$total_revenue = $revenue_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
?>

<div class="container mx-auto px-4 py-8">
    <!-- Success Message -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <?php echo $_SESSION['success_message']; ?>
            <?php unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <!-- Welcome Message -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Halo, <?php echo htmlspecialchars($seller['shop_name']); ?>! 👋</h1>
                <p class="text-gray-600">Kelola toko dan produk Anda di sini</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Status Toko</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <i class="fas fa-check-circle mr-1"></i>
                    <?php echo $seller['is_approved'] ? 'Terverifikasi' : 'Menunggu Verifikasi'; ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Produk</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo $total_products; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Pesanan</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo $total_orders; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo formatCurrency($total_revenue); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="add_product.php" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
            <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-plus text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Tambah Produk</h3>
            <p class="text-sm text-gray-600 mt-1">Tambah produk baru</p>
        </a>

        <a href="my_products.php" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
            <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-boxes text-green-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Kelola Produk</h3>
            <p class="text-sm text-gray-600 mt-1">Lihat & edit produk</p>
        </a>

        <a href="orders.php" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
            <div class="bg-yellow-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-clipboard-list text-yellow-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Pesanan</h3>
            <p class="text-sm text-gray-600 mt-1">Kelola pesanan</p>
        </a>

        <a href="seller_profile.php" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
            <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-store text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800">Toko Saya</h3>
            <p class="text-sm text-gray-600 mt-1">Edit profil toko</p>
        </a>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Pesanan Terbaru</h2>
        </div>
        <div class="p-6">
            <?php
            $recent_orders_stmt = $pdo->prepare("
                SELECT o.*, p.name as product_name, u.name as customer_name 
                FROM orders o 
                JOIN products p ON o.product_id = p.id 
                JOIN users u ON o.customer_id = u.id 
                WHERE p.seller_id = ? 
                ORDER BY o.created_at DESC 
                LIMIT 5
            ");
            $recent_orders_stmt->execute([$seller['id']]);
            $recent_orders = $recent_orders_stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($recent_orders) > 0): 
            ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo $order['invoice_code']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($order['product_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($order['customer_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo formatCurrency($order['total_price']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo $order['status'] == 'completed' ? 'bg-green-100 text-green-800' : 
                                               ($order['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                               'bg-blue-100 text-blue-800'); ?>">
                                        <?php 
                                        $status_text = [
                                            'pending' => 'Menunggu',
                                            'paid' => 'Dibayar',
                                            'processing' => 'Diproses',
                                            'ready_for_pickup' => 'Siap Diambil',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                        echo $status_text[$order['status']] ?? $order['status']; 
                                        ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-clipboard-list text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500">Belum ada pesanan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>