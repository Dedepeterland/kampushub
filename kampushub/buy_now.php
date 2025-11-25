<?php
include 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Silakan login terlebih dahulu untuk membeli produk.";
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;
    
    // Validasi quantity
    if ($quantity < 1) {
        $quantity = 1;
    }
    
    // Ambil data produk
    $stmt = $pdo->prepare("
        SELECT p.*, s.shop_name 
        FROM products p 
        JOIN sellers s ON p.seller_id = s.id 
        WHERE p.id = ? AND p.is_available = 1 AND p.stock >= ?
    ");
    $stmt->execute([$product_id, $quantity]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        $_SESSION['error'] = "Produk tidak tersedia atau stok tidak mencukupi.";
        redirect('products.php');
    }
    
    // Kosongkan cart dan tambahkan produk ini saja
    $_SESSION['cart'] = [];
    
    // Tambahkan produk ke cart
    $images = json_decode($product['images'], true);
    $firstImage = $images[0] ?? 'https://via.placeholder.com/500x500?text=Product+Image';
    
    $cart_item = [
        'product_id' => $product_id,
        'name' => $product['name'],
        'price' => $product['price'],
        'quantity' => $quantity,
        'image' => $firstImage,
        'shop_name' => $product['shop_name'],
        'stock' => $product['stock']
    ];
    
    $_SESSION['cart'][] = $cart_item;
    
    // Redirect langsung ke checkout
    $_SESSION['success_message'] = "Produk berhasil ditambahkan! Silakan lanjutkan checkout.";
    redirect('checkout.php');
} else {
    $_SESSION['error'] = "Permintaan tidak valid.";
    redirect('products.php');
}
?>