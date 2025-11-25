<?php
$page_title = "KampusHub - Platform Mahasiswa & Seller Kampus";
include 'includes/header.php'; 
?>

<!-- Navigation -->
<nav class="bg-white/95 backdrop-blur-lg shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">KampusHub</span>
            </div>
            
            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#features" class="text-gray-700 hover:text-primary transition duration-200 font-medium">Fitur</a>
                <a href="#about" class="text-gray-700 hover:text-primary transition duration-200 font-medium">Tentang</a>
                <a href="#contact" class="text-gray-700 hover:text-primary transition duration-200 font-medium">Kontak</a>
            </div>
            
            <!-- Auth Buttons -->
            <div class="flex items-center space-x-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 font-medium">Hi, <?php echo $_SESSION['user_name']; ?>!</span>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="test_admin.php" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-xl hover:shadow-lg transition duration-200">
                                <i class="fas fa-cog mr-2"></i>Admin Panel
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl hover:bg-gray-200 transition duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="bg-gradient-to-r from-primary to-secondary text-white px-6 py-2 rounded-xl hover:shadow-lg transform hover:scale-105 transition duration-200 font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="gradient-bg text-white pt-20 pb-32 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-20 -right-20 w-60 h-60 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-fade-in">
                Platform 
                <span class="bg-gradient-to-r from-accent to-yellow-300 bg-clip-text text-transparent">Kampus</span> 
                Terlengkap
            </h1>
            <p class="text-xl md:text-2xl text-white/90 mb-8 animate-fade-in" style="animation-delay: 0.2s;">
                Menghubungkan mahasiswa dengan seller dalam satu ekosistem digital
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in" style="animation-delay: 0.4s;">
                <a href="#features" class="bg-white text-primary px-8 py-4 rounded-2xl font-semibold hover:shadow-2xl transform hover:scale-105 transition duration-200">
                    <i class="fas fa-rocket mr-2"></i>Jelajahi Fitur
                </a>
                <a href="register.php" class="border-2 border-white text-white px-8 py-4 rounded-2xl font-semibold hover:bg-white hover:text-primary transition duration-200">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Fitur Unggulan</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Semua yang Anda butuhkan untuk pengalaman kampus yang lebih baik
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-8 card-hover border border-blue-100">
                <div class="w-16 h-16 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Marketplace Kampus</h3>
                <p class="text-gray-600 mb-4">
                    Temukan berbagai produk dan jasa dari seller terpercaya di sekitar kampus Anda.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Makanan & Minuman
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Jasa Fotocopy & Print
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Buku & Alat Tulis
                    </li>
                </ul>
            </div>

            <!-- Feature 2 -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl p-8 card-hover border border-green-100">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                    <i class="fas fa-store"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Untuk Seller</h3>
                <p class="text-gray-600 mb-4">
                    Kelola toko online Anda dengan mudah dan jangkau ribuan mahasiswa potensial.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Dashboard Management
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Analytics Penjualan
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Promosi Otomatis
                    </li>
                </ul>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-3xl p-8 card-hover border border-purple-100">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                    <i class="fas fa-cog"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Admin Panel</h3>
                <p class="text-gray-600 mb-4">
                    Kelola seluruh sistem dengan dashboard admin yang powerful dan user-friendly.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>User Management
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>Seller Approval
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>System Analytics
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gray-900 text-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-accent mb-2">500+</div>
                <div class="text-gray-400">Mahasiswa Aktif</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-accent mb-2">50+</div>
                <div class="text-gray-400">Seller Terdaftar</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-accent mb-2">1K+</div>
                <div class="text-gray-400">Transaksi/Bulan</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-accent mb-2">4.8</div>
                <div class="text-gray-400">Rating Pengguna</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Ready to Get Started?</h2>
        <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
            Bergabunglah dengan komunitas KampusHub sekarang dan rasakan kemudahan dalam bertransaksi di lingkungan kampus.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="register.php" class="bg-white text-primary px-8 py-4 rounded-2xl font-semibold hover:shadow-2xl transform hover:scale-105 transition duration-200">
                <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
            </a>
            <a href="login.php" class="border-2 border-white text-white px-8 py-4 rounded-2xl font-semibold hover:bg-white hover:text-primary transition duration-200">
                <i class="fas fa-sign-in-alt mr-2"></i>Login Akun
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>