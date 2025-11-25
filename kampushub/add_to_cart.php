<?php
include 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error_message'] = "Silakan login terlebih dahulu untuk menambah produk ke keranjang.";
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
        $_SESSION['error_message'] = "Produk tidak tersedia atau stok tidak mencukupi.";
        redirect('products.php');
    }
    
    // Inisialisasi cart jika belum ada
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Cek apakah produk sudah ada di cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $product_id) {
            $new_quantity = $item['quantity'] + $quantity;
            
            // Cek stok
            if ($new_quantity <= $product['stock']) {
                $item['quantity'] = $new_quantity;
                $found = true;
                $_SESSION['success_message'] = "Jumlah produk di keranjang berhasil diperbarui!";
            } else {
                $_SESSION['error_message'] = "Stok tidak mencukupi untuk jumlah yang diminta.";
            }
            break;
        }
    }
    
    // Jika produk belum ada di cart, tambahkan baru
    if (!$found) {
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
        $_SESSION['success_message'] = "Produk berhasil ditambahkan ke keranjang!";
    }
    
    redirect('cart.php');
} else {
    $_SESSION['error_message'] = "Permintaan tidak valid.";
    redirect('products.php');
}
?>