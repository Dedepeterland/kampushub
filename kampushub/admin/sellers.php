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

// Handle seller approval
if (isset($_GET['approve'])) {
    $seller_id = $_GET['approve'];
    
    $stmt = $pdo->prepare("UPDATE sellers SET is_approved = 1, approved_at = NOW() WHERE id = ?");
    $stmt->execute([$seller_id]);
    
    $_SESSION['success_message'] = "Seller berhasil disetujui!";
    header("Location: sellers.php");
    exit();
}

// Handle seller rejection
if (isset($_GET['reject'])) {
    $seller_id = $_GET['reject'];
    
    $stmt = $pdo->prepare("DELETE FROM sellers WHERE id = ?");
    $stmt->execute([$seller_id]);
    
    $_SESSION['success_message'] = "Seller berhasil ditolak dan dihapus!";
    header("Location: sellers.php");
    exit();
}

// Get all sellers with user info
$sellers = $pdo->query("
    SELECT s.*, u.name as user_name, u.email, u.phone, u.created_at as user_created 
    FROM sellers s 
    JOIN users u ON s.user_id = u.id 
    ORDER BY s.is_approved ASC, s.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Sellers - KampusHub Admin</title>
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

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Sellers</h1>
            <a href="index.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
            </a>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo $_SESSION['success_message']; ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Seller</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Toko</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($sellers as $seller): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900"><?php echo $seller['user_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $seller['email']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $seller['phone']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium"><?php echo $seller['shop_name']; ?></div>
                                    <div class="text-sm text-gray-500"><?php echo substr($seller['shop_description'], 0, 50) . '...'; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo $seller['is_approved'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                        <?php echo $seller['is_approved'] ? 'Disetujui' : 'Menunggu'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('d M Y', strtotime($seller['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php if (!$seller['is_approved']): ?>
                                        <div class="flex space-x-2">
                                            <a href="sellers.php?approve=<?php echo $seller['id']; ?>" 
                                               class="text-green-600 hover:text-green-900 transition-colors"
                                               onclick="return confirm('Setujui seller <?php echo $seller['shop_name']; ?>?')"
                                               title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="sellers.php?reject=<?php echo $seller['id']; ?>" 
                                               class="text-red-600 hover:text-red-900 transition-colors"
                                               onclick="return confirm('Tolak dan hapus seller <?php echo $seller['shop_name']; ?>?')"
                                               title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-400">Telah disetujui</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (count($sellers) == 0): ?>
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <i class="fas fa-store text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada seller</h3>
                <p class="text-gray-500">Tidak ada seller yang terdaftar.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>