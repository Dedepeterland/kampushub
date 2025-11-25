<?php 
$page_title = "Checkout";
include 'includes/header.php'; 

if (!isLoggedIn()) {
    redirect('login.php');
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    $_SESSION['error_message'] = "Keranjang belanja kosong!";
    redirect('cart.php');
}

$cart_items = $_SESSION['cart'];
$total = 0;
$item_count = 0;

// Calculate total dan validasi stok
foreach ($cart_items as $item) {
    // Cek stok terkini
    $stmt = $pdo->prepare("SELECT stock, is_available FROM products WHERE id = ?");
    $stmt->execute([$item['product_id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product || !$product['is_available'] || $product['stock'] < $item['quantity']) {
        $_SESSION['error_message'] = "Beberapa produk di keranjang tidak tersedia atau stok tidak mencukupi.";
        redirect('cart.php');
    }
    
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $item_count += $item['quantity'];
}

$user_id = $_SESSION['user_id'];
$user = getUserData($user_id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process checkout
    $payment_method = $_POST['payment_method'];
    $delivery_option = $_POST['delivery_option'];
    $delivery_address = $_POST['delivery_address'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    // Validasi delivery address jika pilih delivery
    if ($delivery_option == 'delivery' && empty($delivery_address)) {
        $error = "Alamat pengiriman harus diisi untuk metode delivery.";
    } else {
        // Generate invoice code
        $invoice_code = generateInvoiceCode();
        
        try {
            $pdo->beginTransaction();
            
            // Create order for each product
            foreach ($cart_items as $item) {
                $stmt = $pdo->prepare("
                    INSERT INTO orders (invoice_code, customer_id, product_id, quantity, total_price, payment_method, delivery_option, delivery_address, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                $item_total = $item['price'] * $item['quantity'];
                
                $stmt->execute([
                    $invoice_code,
                    $user_id,
                    $item['product_id'],
                    $item['quantity'],
                    $item_total,
                    $payment_method,
                    $delivery_option,
                    $delivery_address,
                    $notes
                ]);

                // Update product stock
                $update_stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $update_stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            $pdo->commit();
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            $_SESSION['success_message'] = "Pesanan berhasil dibuat! Invoice: <strong>" . $invoice_code . "</strong>";
            redirect('orders.php');
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Terjadi kesalahan saat memproses pesanan: " . $e->getMessage();
        }
    }
}
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Checkout</h1>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Checkout Form -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pengiriman</h2>
            
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <p class="mt-1 text-gray-900 font-medium"><?php echo htmlspecialchars($user['name']); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <p class="mt-1 text-gray-900"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                    <p class="mt-1 text-gray-900"><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : '<span class="text-gray-400">Belum diisi</span>'; ?></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pengiriman *</label>
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                            <input type="radio" name="delivery_option" value="pickup" checked 
                                   class="text-blue-600 focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-700">🛵 Ambil di Tempat Penjual</span>
                                <p class="text-xs text-gray-500 mt-1">Anda akan mengambil pesanan langsung ke lokasi penjual</p>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                            <input type="radio" name="delivery_option" value="delivery"
                                   class="text-blue-600 focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-700">🚚 Delivery (Area Kampus)</span>
                                <p class="text-xs text-gray-500 mt-1">Pesanan akan diantar ke lokasi Anda di kampus</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="delivery_address_field" class="hidden">
                    <label for="delivery_address" class="block text-sm font-medium text-gray-700">Alamat Pengiriman *</label>
                    <textarea id="delivery_address" name="delivery_address" rows="3"
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Gedung B Lantai 3, Ruang 301, Fakultas Ilmu Komputer"><?php echo isset($_POST['delivery_address']) ? htmlspecialchars($_POST['delivery_address']) : ''; ?></textarea>
                    <p class="mt-1 text-sm text-gray-500">Pastikan alamat lengkap dan jelas untuk pengantaran</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran *</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                            <input type="radio" name="payment_method" value="transfer" checked 
                                   class="text-blue-600 focus:ring-blue-500">
                            <i class="fas fa-university text-2xl text-gray-600 mt-2"></i>
                            <span class="mt-2 text-sm font-medium text-gray-700">Transfer Bank</span>
                        </label>
                        <label class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                            <input type="radio" name="payment_method" value="ewallet"
                                   class="text-blue-600 focus:ring-blue-500">
                            <i class="fas fa-wallet text-2xl text-gray-600 mt-2"></i>
                            <span class="mt-2 text-sm font-medium text-gray-700">E-Wallet</span>
                        </label>
                        <label class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                            <input type="radio" name="payment_method" value="qris"
                                   class="text-blue-600 focus:ring-blue-500">
                            <i class="fas fa-qrcode text-2xl text-gray-600 mt-2"></i>
                            <span class="mt-2 text-sm font-medium text-gray-700">QRIS</span>
                        </label>
                        <label class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                            <input type="radio" name="payment_method" value="cash"
                                   class="text-blue-600 focus:ring-blue-500">
                            <i class="fas fa-money-bill text-2xl text-gray-600 mt-2"></i>
                            <span class="mt-2 text-sm font-medium text-gray-700">Tunai</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Catatan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="3"
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Warna biru, ukuran L, atau instruksi khusus lainnya"><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''; ?></textarea>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-shield-alt text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Pembayaran Aman</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>• Data Anda dilindungi dengan enkripsi</p>
                                <p>• Pembayaran diproses dengan aman</p>
                                <p>• Garansi uang kembali 100% jika barang tidak sesuai</p>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors font-medium">
                    <i class="fas fa-lock mr-2"></i>Buat Pesanan & Bayar
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Pesanan</h2>
            
            <div class="space-y-4 mb-4">
                <?php foreach ($cart_items as $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                ?>
                    <div class="flex justify-between items-start border-b border-gray-200 pb-4">
                        <div class="flex-1">
                            <div class="flex items-center">
                                <img class="h-12 w-12 rounded object-cover mr-3" src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($item['name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars($item['shop_name']); ?></p>
                                    <p class="text-xs text-gray-500">Qty: <?php echo $item['quantity']; ?> × <?php echo formatCurrency($item['price']); ?></p>
                                </div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900"><?php echo formatCurrency($subtotal); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t border-gray-200 pt-4 space-y-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Total Item</span>
                    <span><?php echo $item_count; ?> barang</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Biaya Pengiriman</span>
                    <span class="text-green-600">Gratis</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Biaya Layanan</span>
                    <span>Rp 0</span>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4 mt-4">
                <div class="flex justify-between text-lg font-semibold text-gray-900">
                    <span>Total</span>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>
            </div>

            <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-md">
                <div class="flex items-center text-green-800">
                    <i class="fas fa-truck text-green-600 mr-2"></i>
                    <span class="text-sm font-medium">Gratis ongkir area kampus</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide delivery address field based on delivery option
document.querySelectorAll('input[name="delivery_option"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const addressField = document.getElementById('delivery_address_field');
        if (this.value === 'delivery') {
            addressField.classList.remove('hidden');
            // Set required attribute
            document.getElementById('delivery_address').required = true;
        } else {
            addressField.classList.add('hidden');
            // Remove required attribute
            document.getElementById('delivery_address').required = false;
        }
    });
});

// Add smooth animations
document.addEventListener('DOMContentLoaded', function() {
    const radioLabels = document.querySelectorAll('label input[type="radio"]');
    radioLabels.forEach(radio => {
        radio.addEventListener('change', function() {
            // Add visual feedback
            const parentLabel = this.closest('label');
            document.querySelectorAll('label').forEach(label => {
                label.classList.remove('border-blue-500', 'bg-blue-50');
            });
            parentLabel.classList.add('border-blue-500', 'bg-blue-50');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>