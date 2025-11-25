<?php 
$page_title = "Daftar Jadi Seller";
include 'includes/header.php'; 
?>

<?php
if (!isLoggedIn()) {
    redirect('login.php');
}

// CEK APAKAH SUDAH MENJADI SELLER
$stmt = $pdo->prepare("SELECT s.* FROM sellers s WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$existing_seller = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing_seller) {
    // Jika sudah jadi seller, update session dan redirect ke dashboard
    $_SESSION['role'] = 'seller';
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shop_name = $_POST['shop_name'];
    $shop_description = $_POST['shop_description'];
    $location = $_POST['location'];
    $user_id = $_SESSION['user_id'];
    
    $result = registerSeller($user_id, $shop_name, $shop_description, $location);
    
    if ($result['success']) {
        // AUTO APPROVE FOR TESTING - UPDATE ROLE KE SELLER
        $stmt = $pdo->prepare("UPDATE users SET role = 'seller' WHERE id = ?");
        $stmt->execute([$user_id]);
        
        // AUTO APPROVE SELLER
        $stmt = $pdo->prepare("UPDATE sellers SET is_approved = 1, approved_at = NOW() WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
        $_SESSION['role'] = 'seller';
        $_SESSION['success_message'] = "Selamat! Toko Anda telah aktif. Kode approval: " . $result['approval_code'];
        redirect('dashboard.php');
    } else {
        $error = $result['message'];
    }
}
?>

<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-store text-blue-600 text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Daftar Jadi Seller</h2>
                <p class="mt-2 text-gray-600">Isi form berikut untuk membuka toko di KampusHub</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label for="shop_name" class="block text-sm font-medium text-gray-700">Nama Toko *</label>
                    <input type="text" id="shop_name" name="shop_name" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="<?php echo isset($_POST['shop_name']) ? htmlspecialchars($_POST['shop_name']) : ''; ?>">
                    <p class="mt-1 text-sm text-gray-500">Nama toko yang akan ditampilkan di marketplace</p>
                </div>

                <div>
                    <label for="shop_description" class="block text-sm font-medium text-gray-700">Deskripsi Toko *</label>
                    <textarea id="shop_description" name="shop_description" rows="4" required
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo isset($_POST['shop_description']) ? htmlspecialchars($_POST['shop_description']) : ''; ?></textarea>
                    <p class="mt-1 text-sm text-gray-500">Jelaskan tentang toko dan produk yang akan dijual</p>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Lokasi di Kampus *</label>
                    <input type="text" id="location" name="location" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: Gedung A Lantai 2, Fakultas Teknik, dll."
                           value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
                    <p class="mt-1 text-sm text-gray-500">Tentukan lokasi pickup untuk produk fisik</p>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Informasi Penting</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>• Setelah mendaftar, toko Anda akan aktif secara otomatis (untuk testing)</p>
                                <p>• Anda akan mendapatkan kode approval unik</p>
                                <p>• Pastikan informasi yang diberikan akurat dan valid</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <a href="index.php" class="text-gray-600 hover:text-gray-900 font-medium">
                        Kembali ke Beranda
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>