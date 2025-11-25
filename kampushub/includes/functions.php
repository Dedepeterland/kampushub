<?php
// Start output buffering at the very beginning
if (!headers_sent() && !ob_get_level()) {
    ob_start();
}

// Redirect function dengan output buffering
function redirect($url) {
    // Clean (erase) the output buffer and turn off output buffering
    if (ob_get_length()) ob_end_clean();
    
    // If headers already sent, use JavaScript redirect
    if (headers_sent()) {
        echo "<script>window.location.href='$url';</script>";
        exit();
    } else {
        header("Location: " . $url);
        exit();
    }
}

// Generate random string for approval codes
function generateApprovalCode($length = 8) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $code;
}

// Generate invoice code
function generateInvoiceCode() {
    return 'INV-' . date('Ymd') . '-' . strtoupper(uniqid());
}

// Format currency
function formatCurrency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is seller
function isSeller() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'seller';
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Check if user is approved seller
function isApprovedSeller() {
    global $pdo;
    if (!isset($_SESSION['user_id'])) return false;
    
    $stmt = $pdo->prepare("SELECT s.is_approved FROM sellers s WHERE s.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $seller = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $seller && $seller['is_approved'] == 1;
}

// Get user data
function getUserData($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get seller data
function getSellerData($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sellers WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get seller ID from user ID
function getSellerId($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM sellers WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $seller = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($seller && isset($seller['id'])) {
            return $seller['id'];
        }
        
        return null;
    } catch (PDOException $e) {
        error_log("Error in getSellerId: " . $e->getMessage());
        return null;
    }
}

// Get seller ID with fallback - creates seller if not exists
function getSellerIdWithFallback($user_id) {
    global $pdo;
    
    $seller_id = getSellerId($user_id);
    
    if (!$seller_id) {
        // Create seller record if doesn't exist
        $user = getUserData($user_id);
        if ($user) {
            $shop_name = "Toko " . $user['name'];
            $approval_code = generateApprovalCode();
            
            $stmt = $pdo->prepare("
                INSERT INTO sellers (user_id, shop_name, shop_description, location, approval_code, is_approved, approved_at) 
                VALUES (?, ?, 'Deskripsi toko default', 'Lokasi kampus', ?, 1, NOW())
            ");
            $stmt->execute([$user_id, $shop_name, $approval_code]);
            
            $seller_id = $pdo->lastInsertId();
            
            // Update user role to seller
            $update_stmt = $pdo->prepare("UPDATE users SET role = 'seller' WHERE id = ?");
            $update_stmt->execute([$user_id]);
            
            // Update session
            $_SESSION['role'] = 'seller';
        }
    }
    
    return $seller_id;
}

// Debug function to check seller status
function debugSellerStatus($user_id) {
    global $pdo;
    
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border: 1px solid #ccc;'>";
    echo "<h3>Debug Seller Status</h3>";
    echo "<p>User ID: " . $user_id . "</p>";
    
    // Check user role
    $user_stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $user_stmt->execute([$user_id]);
    $user_role = $user_stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>User Role: " . ($user_role ? $user_role['role'] : 'NULL') . "</p>";
    
    // Check seller data
    $seller_stmt = $pdo->prepare("SELECT * FROM sellers WHERE user_id = ?");
    $seller_stmt->execute([$user_id]);
    $seller = $seller_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($seller) {
        echo "<p>Seller ID: " . $seller['id'] . "</p>";
        echo "<p>Shop Name: " . $seller['shop_name'] . "</p>";
        echo "<p>Is Approved: " . ($seller['is_approved'] ? 'Yes' : 'No') . "</p>";
    } else {
        echo "<p style='color: red;'>No seller data found!</p>";
    }
    echo "</div>";
}

// Simple function to ensure seller exists
function ensureSellerExists($user_id) {
    $seller_id = getSellerId($user_id);
    
    if (!$seller_id) {
        // Redirect to become seller page
        $_SESSION['error_message'] = "Anda perlu mendaftar sebagai seller terlebih dahulu.";
        redirect('become_seller.php');
        exit;
    }
    
    return $seller_id;
}
?>