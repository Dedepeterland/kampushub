<?php 
$page_title = "Detail Produk";
include 'includes/header.php'; 

if (!isset($_GET['id'])) {
    redirect('products.php');
}

$product_id = $_GET['id'];

// Ambil data produk
$stmt = $pdo->prepare("
    SELECT p.*, s.shop_name, s.location as seller_location, s.user_id as seller_user_id 
    FROM products p 
    JOIN sellers s ON p.seller_id = s.id 
    WHERE p.id = ? AND p.is_available = 1
");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION['error'] = "Produk tidak ditemukan atau tidak tersedia";
    redirect('products.php');
}

$images = json_decode($product['images'], true);
$mainImage = $images[0] ?? 'https://via.placeholder.com/500x500?text=Product+Image';
$otherImages = array_slice($images, 1);

// Ambil ulasan produk
$reviews_stmt = $pdo->prepare("
    SELECT r.*, u.name as customer_name 
    FROM reviews r 
    JOIN users u ON r.customer_id = u.id 
    WHERE r.product_id = ? 
    ORDER BY r.created_at DESC
    LIMIT 10
");
$reviews_stmt->execute([$product_id]);
$reviews = $reviews_stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung rata-rata rating
$avg_rating = $product['rating'];
$review_count = $product['review_count'];
?>

<div class="container mx-auto px-4 py-8">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo $_SESSION['error']; ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <?php echo $_SESSION['success_message']; ?>
            <?php unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <div class="max-w-6xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="index.php" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Beranda
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400"></i>
                        <a href="products.php" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Produk</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2"><?php echo $product['name']; ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="md:flex">
                <!-- Product Images -->
                <div class="md:w-1/2 p-6">
                    <div class="mb-4">
                        <img id="mainImage" src="<?php echo $mainImage; ?>" alt="<?php echo $product['name']; ?>" 
                             class="w-full h-96 object-cover rounded-lg shadow-md">
                    </div>
                    <?php if (count($otherImages) > 0): ?>
                        <div class="grid grid-cols-4 gap-2">
                            <div>
                                <img src="<?php echo $mainImage; ?>" 
                                     class="h-20 w-full object-cover rounded cursor-pointer border-2 border-blue-500 shadow-sm" 
                                     onclick="changeImage('<?php echo $mainImage; ?>')">
                            </div>
                            <?php foreach ($otherImages as $image): ?>
                                <div>
                                    <img src="<?php echo $image; ?>" 
                                         class="h-20 w-full object-cover rounded cursor-pointer shadow-sm hover:border-2 hover:border-blue-300 transition-all" 
                                         onclick="changeImage('<?php echo $image; ?>')">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Product Info -->
                <div class="md:w-1/2 p-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo $product['name']; ?></h1>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex items-center text-yellow-500 mr-4">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= $avg_rating ? '' : '-o'; ?> text-sm"></i>
                            <?php endfor; ?>
                            <span class="ml-2 text-gray-600"><?php echo number_format($avg_rating, 1); ?> (<?php echo $review_count; ?> ulasan)</span>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded font-medium"><?php echo ucfirst($product['category']); ?></span>
                    </div>

                    <div class="mb-6">
                        <span class="text-3xl font-bold text-green-600"><?php echo formatCurrency($product['price']); ?></span>
                        <?php if ($product['stock'] > 0): ?>
                            <span class="ml-2 text-sm text-green-600 bg-green-100 px-2 py-1 rounded">Tersedia</span>
                        <?php else: ?>
                            <span class="ml-2 text-sm text-red-600 bg-red-100 px-2 py-1 rounded">Habis</span>
                        <?php endif; ?>
                    </div>

                    <div class="mb-6">
                        <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-store text-gray-400 mr-3 w-5"></i>
                            <span class="font-medium">Toko:</span>
                            <span class="ml-2 text-blue-600 hover:text-blue-800 cursor-pointer"><?php echo $product['shop_name']; ?></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-3 w-5"></i>
                            <span class="font-medium">Lokasi:</span>
                            <span class="ml-2"><?php echo $product['seller_location']; ?></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-box text-gray-400 mr-3 w-5"></i>
                            <span class="font-medium">Stok:</span>
                            <span class="ml-2 <?php echo $product['stock'] > 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                <?php echo $product['stock']; ?> barang
                            </span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-truck text-gray-400 mr-3 w-5"></i>
                            <span class="font-medium">Pengiriman:</span>
                            <span class="ml-2">
                                <?php 
                                $delivery_options = [
                                    'both' => '🛵 Pickup & Delivery',
                                    'pickup' => '📍 Pickup Only', 
                                    'delivery' => '🚚 Delivery Only'
                                ];
                                echo $delivery_options[$product['delivery_option']];
                                ?>
                            </span>
                        </div>
                        <?php if ($product['delivery_fee'] > 0): ?>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-money-bill-wave text-gray-400 mr-3 w-5"></i>
                                <span class="font-medium">Biaya kirim:</span>
                                <span class="ml-2"><?php echo formatCurrency($product['delivery_fee']); ?></span>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center text-green-600">
                                <i class="fas fa-shipping-fast text-green-400 mr-3 w-5"></i>
                                <span class="font-medium">Gratis ongkir</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ADD TO CART & BUY NOW FORM -->
                    <?php if (isLoggedIn() && $product['stock'] > 0): ?>
                        <!-- Form untuk Add to Cart -->
                        <form action="add_to_cart.php" method="POST" class="space-y-4" id="addToCartForm">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            
                            <div class="flex items-center space-x-4 bg-gray-50 p-4 rounded-lg">
                                <label for="quantity" class="text-sm font-medium text-gray-700">Jumlah:</label>
                                <div class="flex items-center border border-gray-300 rounded-md">
                                    <button type="button" class="px-3 py-1 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-l transition-colors" onclick="decreaseQuantity()">-</button>
                                    <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1" 
                                           class="w-16 text-center border-0 bg-transparent focus:outline-none focus:ring-0">
                                    <button type="button" class="px-3 py-1 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-r transition-colors" onclick="increaseQuantity()">+</button>
                                </div>
                                <span class="text-sm text-gray-500">Tersisa: <?php echo $product['stock']; ?></span>
                            </div>

                            <div class="flex space-x-3">
                                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors font-medium">
                                    <i class="fas fa-cart-plus mr-2"></i>Masukkan Keranjang
                                </button>
                                <button type="button" onclick="buyNow()" class="flex-1 bg-green-600 text-white py-3 px-6 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors font-medium">
                                    <i class="fas fa-bolt mr-2"></i>Beli Langsung
                                </button>
                            </div>
                        </form>

                        <!-- Form tersembunyi untuk Buy Now -->
                        <form action="buy_now.php" method="POST" id="buyNowForm" style="display: none;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" id="buyNowQuantity" value="1">
                        </form>

                    <?php elseif (!isLoggedIn()): ?>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                            <p class="text-yellow-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                Silakan <a href="login.php" class="text-blue-600 hover:text-blue-800 font-medium">login</a> untuk membeli produk ini.
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="bg-red-50 border border-red-200 rounded-md p-4">
                            <p class="text-red-800">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Produk ini sedang tidak tersedia.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Ulasan Produk</h2>
            
            <?php if (count($reviews) > 0): ?>
                <div class="space-y-6">
                    <?php foreach ($reviews as $review): ?>
                        <div class="border-b border-gray-200 pb-6 last:border-0">
                            <div class="flex items-start mb-3">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <div class="flex items-center text-yellow-500 mr-3">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?> text-sm"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900"><?php echo $review['customer_name']; ?></span>
                                        <span class="mx-2 text-gray-400">•</span>
                                        <span class="text-sm text-gray-500"><?php echo date('d M Y', strtotime($review['created_at'])); ?></span>
                                    </div>
                                    <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-comment-slash text-gray-400 text-4xl mb-3"></i>
                    <p class="text-gray-500">Belum ada ulasan untuk produk ini.</p>
                    <p class="text-sm text-gray-400 mt-1">Jadilah yang pertama memberikan ulasan!</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Related Products -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Produk Lainnya dari Toko Ini</h2>
            
            <?php
            $related_stmt = $pdo->prepare("
                SELECT p.*, s.shop_name 
                FROM products p 
                JOIN sellers s ON p.seller_id = s.id 
                WHERE p.seller_id = ? AND p.id != ? AND p.is_available = 1 
                ORDER BY p.created_at DESC 
                LIMIT 4
            ");
            $related_stmt->execute([$product['seller_id'], $product_id]);
            $related_products = $related_stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <?php if (count($related_products) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($related_products as $related): 
                        $related_images = json_decode($related['images'], true);
                        $related_firstImage = $related_images[0] ?? 'https://via.placeholder.com/300x200?text=No+Image';
                    ?>
                        <div class="bg-gray-50 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                            <img src="<?php echo $related_firstImage; ?>" alt="<?php echo $related['name']; ?>" 
                                 class="w-full h-32 object-cover">
                            <div class="p-3">
                                <h4 class="font-medium text-sm text-gray-900 line-clamp-2"><?php echo $related['name']; ?></h4>
                                <p class="text-green-600 font-bold text-sm mt-1"><?php echo formatCurrency($related['price']); ?></p>
                                <a href="product_detail.php?id=<?php echo $related['id']; ?>" 
                                   class="block w-full bg-blue-600 text-white text-center py-1 rounded text-xs hover:bg-blue-700 transition-colors mt-2">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Tidak ada produk lainnya dari toko ini.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail').forEach(thumb => {
        thumb.classList.remove('border-blue-500', 'border-2');
    });
    event.target.classList.add('border-blue-500', 'border-2');
}

function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const maxStock = <?php echo $product['stock']; ?>;
    if (parseInt(quantityInput.value) < maxStock) {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    if (parseInt(quantityInput.value) > 1) {
        quantityInput.value = parseInt(quantityInput.value) - 1;
    }
}

function buyNow() {
    // Set quantity untuk buy now
    const quantity = document.getElementById('quantity').value;
    document.getElementById('buyNowQuantity').value = quantity;
    
    // Submit form buy now
    document.getElementById('buyNowForm').submit();
}

// Add thumbnail classes for better styling
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('img[onclick*="changeImage"]');
    thumbnails.forEach((thumb, index) => {
        thumb.classList.add('thumbnail');
        if (index === 0) {
            thumb.classList.add('border-blue-500', 'border-2');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>