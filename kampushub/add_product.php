<?php 
$page_title = "Tambah Produk";
include 'includes/header.php'; 
?>

<?php
if (!isLoggedIn() || !isSeller()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$seller_id = getSellerId($user_id);

// Ambil data seller untuk lokasi default
$seller_stmt = $pdo->prepare("SELECT location FROM sellers WHERE user_id = ?");
$seller_stmt->execute([$user_id]);
$seller_data = $seller_stmt->fetch(PDO::FETCH_ASSOC);
$default_location = $seller_data['location'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $location = $_POST['location'];
    $delivery_option = $_POST['delivery_option'];
    $delivery_fee = $_POST['delivery_fee'] ?? 0;

    // Validasi input
    if (empty($name) || empty($description) || empty($price) || empty($category) || empty($stock) || empty($location)) {
        $error = "Semua field yang bertanda * harus diisi!";
    } else {
        // Handle image upload (sementara kita simpan sebagai array JSON)
        $images = ['https://via.placeholder.com/500x500?text=Product+Image']; // Default image

        // Insert product
        $stmt = $pdo->prepare("
            INSERT INTO products (name, description, price, category, stock, seller_id, location, delivery_option, delivery_fee, images) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        try {
            $stmt->execute([
                $name, 
                $description, 
                $price, 
                $category, 
                $stock, 
                $seller_id, 
                $location, 
                $delivery_option, 
                $delivery_fee, 
                json_encode($images)
            ]);

            $_SESSION['success'] = "Produk berhasil ditambahkan!";
            redirect('my_products.php');
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center mb-6">
                <a href="dashboard.php" class="text-blue-600 hover:text-blue-800 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h1>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <?php echo $_SESSION['success_message']; ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk *</label>
                    <input type="text" id="name" name="name" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: Kaos Kampus Biru"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi Produk *</label>
                    <textarea id="description" name="description" rows="4" required
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan detail produk Anda..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" min="0" step="100" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="50000"
                               value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>">
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Kategori *</label>
                        <select id="category" name="category" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kategori</option>
                            <option value="digital" <?php echo (isset($_POST['category']) && $_POST['category'] == 'digital') ? 'selected' : ''; ?>>Digital</option>
                            <option value="fisik" <?php echo (isset($_POST['category']) && $_POST['category'] == 'fisik') ? 'selected' : ''; ?>>Fisik</option>
                            <option value="jasa" <?php echo (isset($_POST['category']) && $_POST['category'] == 'jasa') ? 'selected' : ''; ?>>Jasa</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">Stok *</label>
                        <input type="number" id="stock" name="stock" min="0" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="10"
                               value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : ''; ?>">
                    </div>

                    <div>
                        <label for="delivery_option" class="block text-sm font-medium text-gray-700">Opsi Pengiriman *</label>
                        <select id="delivery_option" name="delivery_option" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="both" <?php echo (isset($_POST['delivery_option']) && $_POST['delivery_option'] == 'both') ? 'selected' : ''; ?>>Pickup & Delivery</option>
                            <option value="pickup" <?php echo (isset($_POST['delivery_option']) && $_POST['delivery_option'] == 'pickup') ? 'selected' : ''; ?>>Pickup Only</option>
                            <option value="delivery" <?php echo (isset($_POST['delivery_option']) && $_POST['delivery_option'] == 'delivery') ? 'selected' : ''; ?>>Delivery Only</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="delivery_fee" class="block text-sm font-medium text-gray-700">Biaya Pengiriman (Rp)</label>
                    <input type="number" id="delivery_fee" name="delivery_fee" min="0" step="1000" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="<?php echo isset($_POST['delivery_fee']) ? $_POST['delivery_fee'] : '0'; ?>">
                    <p class="mt-1 text-sm text-gray-500">Isi 0 jika gratis</p>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Lokasi Pickup *</label>
                    <input type="text" id="location" name="location" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: Gedung A Lantai 2, Fakultas Teknik"
                           value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : $default_location; ?>">
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Tips Produk yang Menarik</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>• Gunakan foto produk yang jelas dan menarik</p>
                                <p>• Tulis deskripsi yang detail dan informatif</p>
                                <p>• Harga yang kompetitif</p>
                                <p>• Sertakan informasi pengiriman yang jelas</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4">
                    <a href="dashboard.php" class="text-gray-600 hover:text-gray-900 font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Tambah Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>