<?php 
$page_title = "Keranjang Belanja";
include 'includes/header.php'; 

if (!isLoggedIn()) {
    redirect('login.php');
}

// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_items = $_SESSION['cart'];
$total = 0;
$item_count = 0;

// Calculate total dan update stok
foreach ($cart_items as $index => &$item) {
    // Cek stok terkini
    $stmt = $pdo->prepare("SELECT stock, is_available FROM products WHERE id = ?");
    $stmt->execute([$item['product_id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product || !$product['is_available'] || $product['stock'] < 1) {
        // Hapus item yang tidak tersedia
        unset($cart_items[$index]);
        continue;
    }
    
    // Update stok di cart
    if ($item['quantity'] > $product['stock']) {
        $item['quantity'] = $product['stock'];
        $_SESSION['info_message'] = "Beberapa produk di keranjang telah disesuaikan dengan stok terkini.";
    }
    
    $item['stock'] = $product['stock'];
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $item_count += $item['quantity'];
}

// Update cart session
$_SESSION['cart'] = array_values($cart_items); // Reindex array

// Handle remove from cart
if (isset($_GET['remove_index'])) {
    $remove_index = $_GET['remove_index'];
    if (isset($_SESSION['cart'][$remove_index])) {
        $removed_product = $_SESSION['cart'][$remove_index]['name'];
        unset($_SESSION['cart'][$remove_index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
        $_SESSION['success_message'] = "Produk '$removed_product' berhasil dihapus dari keranjang!";
        redirect('cart.php');
    }
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_quantity'])) {
    $item_index = $_POST['item_index'];
    $new_quantity = $_POST['quantity'];
    
    if (isset($_SESSION['cart'][$item_index]) && $new_quantity > 0) {
        // Cek stok
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$_SESSION['cart'][$item_index]['product_id']]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product && $new_quantity <= $product['stock']) {
            $_SESSION['cart'][$item_index]['quantity'] = $new_quantity;
            $_SESSION['success_message'] = "Keranjang berhasil diperbarui!";
        } else {
            $_SESSION['error_message'] = "Stok tidak mencukupi untuk jumlah yang diminta.";
        }
        redirect('cart.php');
    }
}

// Handle clear cart
if (isset($_GET['clear_cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['success_message'] = "Keranjang berhasil dikosongkan!";
    redirect('cart.php');
}
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Keranjang Belanja</h1>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <?php echo $_SESSION['success_message']; ?>
            <?php unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo $_SESSION['error_message']; ?>
            <?php unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['info_message'])): ?>
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6">
            <?php echo $_SESSION['info_message']; ?>
            <?php unset($_SESSION['info_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (count($_SESSION['cart']) > 0): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($_SESSION['cart'] as $index => $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-16 w-16">
                                                    <img class="h-16 w-16 rounded object-cover" src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($item['name']); ?></div>
                                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($item['shop_name']); ?></div>
                                                    <div class="text-xs text-gray-400">Stok: <?php echo $item['stock']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo formatCurrency($item['price']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form method="POST" class="flex items-center space-x-2">
                                                <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                                <input type="number" name="quantity" min="1" max="<?php echo $item['stock']; ?>" value="<?php echo $item['quantity']; ?>" 
                                                       class="w-20 border border-gray-300 rounded-md py-1 px-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                                <button type="submit" name="update_quantity" class="bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700 text-sm transition-colors">
                                                    Update
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo formatCurrency($subtotal); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="cart.php?remove_index=<?php echo $index; ?>" 
                                               class="text-red-600 hover:text-red-900 transition-colors"
                                               onclick="return confirm('Yakin ingin menghapus <?php echo htmlspecialchars($item['name']); ?> dari keranjang?')"
                                               title="Hapus dari keranjang">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 flex justify-between items-center">
                    <a href="products.php" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Lanjutkan Belanja
                    </a>
                    <div class="flex space-x-2">
                        <a href="cart.php?clear_cart=1" class="text-red-600 hover:text-red-800 font-medium transition-colors"
                           onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                            <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 mb-4">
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

                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="flex justify-between text-lg font-semibold text-gray-900">
                            <span>Total</span>
                            <span><?php echo formatCurrency($total); ?></span>
                        </div>
                    </div>

                    <?php if ($item_count > 0): ?>
                        <a href="checkout.php" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors font-medium text-center block mb-3">
                            <i class="fas fa-shopping-bag mr-2"></i>Lanjut ke Checkout
                        </a>
                    <?php else: ?>
                        <button disabled class="w-full bg-gray-400 text-white py-3 px-4 rounded-md font-medium text-center block mb-3 cursor-not-allowed">
                            <i class="fas fa-shopping-bag mr-2"></i>Keranjang Kosong
                        </button>
                    <?php endif; ?>

                    <div class="mt-4 text-center text-sm text-gray-500">
                        <p><i class="fas fa-truck mr-1"></i>Gratis ongkir untuk area kampus</p>
                        <p><i class="fas fa-shield-alt mr-1"></i>Pembayaran aman & terjamin</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-shopping-cart text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Keranjang belanja kosong</h3>
            <p class="text-gray-500 mb-6">Silakan tambahkan produk ke keranjang belanja Anda.</p>
            <a href="products.php" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors inline-flex items-center font-medium">
                <i class="fas fa-shopping-bag mr-2"></i>Mulai Belanja
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>