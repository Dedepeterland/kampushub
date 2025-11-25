<?php 
$page_title = "Produk";
include 'includes/header.php'; 
?>

<?php
// Filter handling
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';
$location_filter = $_GET['location'] ?? '';

// Build query
$sql = "
    SELECT p.*, s.shop_name, s.location as seller_location 
    FROM products p 
    JOIN sellers s ON p.seller_id = s.id 
    WHERE p.is_available = 1 
";

$params = [];

if ($category_filter) {
    $sql .= " AND p.category = ?";
    $params[] = $category_filter;
}

if ($search_query) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR s.shop_name LIKE ?)";
    $search_term = "%$search_query%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($location_filter) {
    $sql .= " AND s.location LIKE ?";
    $params[] = "%$location_filter%";
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$categories_stmt = $pdo->query("SELECT DISTINCT category FROM products");
$categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="container mx-auto px-4 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Temukan Produk Keren</h1>
        <p class="text-gray-600">Jelajahi berbagai produk dari seller kampus terpercaya</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Produk</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" 
                       placeholder="Cari produk..." 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    <option value="digital" <?php echo $category_filter == 'digital' ? 'selected' : ''; ?>>Digital</option>
                    <option value="fisik" <?php echo $category_filter == 'fisik' ? 'selected' : ''; ?>>Fisik</option>
                    <option value="jasa" <?php echo $category_filter == 'jasa' ? 'selected' : ''; ?>>Jasa</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($location_filter); ?>" 
                       placeholder="Lokasi seller..." 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): 
                $images = json_decode($product['images'], true);
                $firstImage = $images[0] ?? 'https://via.placeholder.com/300x200?text=No+Image';
            ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="relative">
                        <img src="<?php echo $firstImage; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="w-full h-48 object-cover">
                        <div class="absolute top-2 left-2">
                            <span class="bg-blue-600 text-white px-2 py-1 rounded text-xs font-medium">
                                <?php echo ucfirst($product['category']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2 line-clamp-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 text-sm mb-2 flex items-center">
                            <i class="fas fa-store text-gray-400 mr-1"></i>
                            <?php echo htmlspecialchars($product['shop_name']); ?>
                        </p>
                        <p class="text-gray-600 text-sm mb-3 flex items-center">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i>
                            <?php echo htmlspecialchars($product['seller_location']); ?>
                        </p>
                        
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-green-600 font-bold text-lg"><?php echo formatCurrency($product['price']); ?></span>
                            <div class="flex items-center text-yellow-500">
                                <i class="fas fa-star"></i>
                                <span class="text-sm text-gray-600 ml-1">
                                    <?php echo number_format($product['rating'], 1); ?> (<?php echo $product['review_count']; ?>)
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex space-x-2">
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                               class="flex-1 bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 transition-colors">
                                Lihat Detail
                            </a>
                            <?php if (isLoggedIn()): ?>
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                        class="bg-gray-200 text-gray-700 px-3 py-2 rounded hover:bg-gray-300 transition-colors">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-12">
                <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Produk tidak ditemukan</h3>
                <p class="text-gray-500">Coba ubah filter pencarian Anda</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function addToCart(productId) {
    // Simple add to cart functionality
    alert('Produk berhasil ditambahkan ke keranjang!');
    // You can implement AJAX call here later
}
</script>