<?php
session_start();
if (!isset($_SESSION['user'])) {
    // Set a session message for login redirect
    $_SESSION['message'] = [
        'type' => 'error',
        'title' => 'Akses Ditolak!',
        'text' => 'Silakan login terlebih dahulu untuk melanjutkan.'
    ];
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$query = $conn->query("SELECT * FROM produk");
$produk = $query->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['add_to_cart'])) {
    $id = $_GET['add_to_cart'];

    $stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $produkItem = $stmt->get_result()->fetch_assoc();

    if ($produkItem) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $produkItem['qty'] = 1;
            $_SESSION['cart'][$id] = $produkItem;
        }
       
        $_SESSION['message'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Produk berhasil ditambahkan ke keranjang.'
        ];
    }
    header("Location: " . $_SERVER['PHP_SELF'] . "#produk");
    exit;
}

if (isset($_GET['remove_cart'])) {
    $id = $_GET['remove_cart'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
        
        $_SESSION['message'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Produk berhasil dihapus dari keranjang.'
        ];
    }
    header("Location: " . $_SERVER['PHP_SELF'] . "#keranjang");
    exit;
}
?>


<?php
$sql = "SELECT produk.*, kategori.nama_kategori 
        FROM produk 
        INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori";

$result = mysqli_query($conn, $sql);

$produk = [];
while ($row = mysqli_fetch_assoc($result)) {
    $produk[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayurbowl - Toko UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-color: #00AA5B; 
            --secondary-color: #555555;
            --text-dark: #333333;
            --background-light: #F4F6F9;
            --background-dark: #E6EAF0;
            --card-bg: #FFFFFF;
            --border-color: #E0E0E0;
            --shadow-light: rgba(0, 0, 0, 0.05);
            --shadow-medium: rgba(0, 0, 0, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Utility Classes */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Header */
        .main-header {
            background-color: var(--card-bg);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px var(--shadow-light);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .main-header .logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .main-header .logo i {
            font-size: 1.8rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--primary-color);
            transition: transform 0.3s;
        }
        
        .user-profile img:hover {
            transform: scale(1.1);
        }
        
        .user-profile .profile-link {
            font-weight: 500;
            color: var(--secondary-color);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .user-profile .profile-link:hover {
            color: var(--primary-color);
        }

        /* Navigasi */
        .main-nav {
            display: flex;
            gap: 2.5rem;
        }
        
        .main-nav a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s, transform 0.2s;
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .main-nav a:hover, .main-nav a.active {
            color: var(--primary-color);
        }
        
        .main-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: width 0.3s ease-in-out;
        }
        
        .main-nav a:hover::after {
            width: 100%;
        }
        
        .cart-count {
            background-color: #ff5722;
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 12px;
            padding: 2px 8px;
        }

        /* Tombol */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.3s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 6px var(--shadow-light);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #008f4c;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-danger {
            background-color: #D32F2F;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #C62828;
            transform: translateY(-2px);
        }
        
        .btn-info {
            background-color: #1976D2;
            color: white;
        }
        
        .btn-info:hover {
            background-color: #1565C0;
            transform: translateY(-2px);
        }

        /* Main Content */
        main {
            padding: 2rem 0;
        }
        
        section {
            background-color: var(--card-bg);
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 8px 24px var(--shadow-light);
            margin-bottom: 2rem;
        }

        h2, h3 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        h2 i, h3 i {
            color: var(--primary-color);
        }

        /* Beranda Section */
        #beranda {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            padding: 3rem 4rem;
        }

        .beranda-content h1 {
            font-size: 2.5rem;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .beranda-content p {
            font-size: 1.1rem;
            color: var(--secondary-color);
            margin-bottom: 2rem;
        }

        .carousel-container {
            width: 100%;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 15px var(--shadow-light);
        }

        .carousel-images {
            display: flex;
            animation: carousel-slide 15s infinite ease-in-out;
        }
        
        .carousel-images img {
            width: 100%;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 10px;
        }

        @keyframes carousel-slide {
            0%, 10% { transform: translateX(0%); }
            33%, 43% { transform: translateX(-100%); }
            66%, 76% { transform: translateX(-200%); }
            100% { transform: translateX(0%); }
        }

        /* Produk Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px var(--shadow-light);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px var(--shadow-medium);
        }
        
        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background-color: var(--background-dark);
        }
        
        .product-card-body {
            padding: 20px;
        }
        
        .product-card-body h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .product-card-body p {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 15px;
        }
        
        .product-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }

        .price {
            font-size: 1.5em;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .kategori, .stok {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .kategori {
            background-color: #E8F5E9;
            color: #388E3C;
        }
        
        .stok {
            background-color: #FCE4EC;
            color: #C2185B;
        }
        
        .product-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }

        /* Keranjang Section */
        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item img {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border-color);
        }
        
        .cart-item-details {
            flex-grow: 1;
        }
        
        .cart-item-details h4 {
            margin: 0 0 5px;
            font-size: 1.2rem;
        }
        
        .cart-item-details p {
            margin: 0;
            font-size: 1rem;
            color: #777;
        }
        
        .cart-empty {
            text-align: center;
            padding: 50px;
            font-size: 1.2rem;
            color: var(--secondary-color);
            border: 2px dashed var(--border-color);
            border-radius: 10px;
        }
        
        .checkout-container {
            margin-top: 30px;
            text-align: right;
        }

        /* Bantuan Section */
        #bantuan p {
            margin-bottom: 15px;
            font-size: 1rem;
        }
        
        #bantuan strong {
            color: var(--primary-color);
        }

        /* Footer */
        .main-footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            #beranda {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .beranda-content {
                order: 2;
            }
            .carousel-container {
                order: 1;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                flex-direction: column;
                gap: 1rem;
            }
            .main-nav {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 1rem;
            }
            .user-profile {
                width: 100%;
                justify-content: center;
                margin-top: 1rem;
            }
            .product-grid {
                grid-template-columns: 1fr;
            }
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            .cart-item img {
                width: 100%;
                height: auto;
            }
            
        }
        
    </style>
</head>
<body>
      
    <header class="main-header">
        <a href="#beranda" class="logo"><i class="fas fa-leaf"></i> Sayurbowl</a>
        <nav class="main-nav">
            <a href="#beranda"><i class="fas fa-home"></i> Beranda</a>
            <a href="#produk"><i class="fas fa-store"></i> Produk</a>
            <a href="keranjangt.php"><i class="fas fa-shopping-cart"></i> Keranjang <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span></a>
            <a href="kategori.php"><i class="fas fa-shopping-basket"></i> Kategori </a>
            <a href="#bantuan"><i class="fas fa-question-circle"></i> Bantuan</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            
        </nav>
        <div class="user-profile">
            <a href="profile.php" class="profile-link">
                <img src="https://www.w3schools.com/bootstrap5/img_avatar1.png" alt="User Avatar">
                Profil Saya
            </a>
        </div>
    </header>

    <main class="container">
        
        <section id="beranda">
            <div class="beranda-content">
                <h1>Selamat Datang di Sayurbowl</h1>
                <p>Temukan produk UMKM lokal terbaik dan dukung ekonomi kreatif Indonesia. Kami hadir untuk menyambungkan Anda dengan penjual lokal terpercaya.</p>
                <a href="#produk" class="btn btn-primary"><i class="fas fa-shopping-basket"></i> Jelajahi Produk</a>
            </div>
            <div class="carousel-container">
                <div class="carousel-images">
                    <img src="img/1.png" alt="Produk Unggulan 1">
                    <img src="img/3 (2).png" alt="Produk Unggulan 2">
                    <img src="img/2.png" alt="Produk Unggulan 3">
                </div>
            </div>
        </section>

        <section id="produk">
            <h2><i class="fas fa-box-open"></i> Daftar Produk</h2>
            <div class="product-grid">
                <?php foreach ($produk as $item): ?>
                    <div class="product-card">
                        <img src="img/<?= htmlspecialchars($item['gambar']) ?: 'https://via.placeholder.com/400x300?text=No+Image' ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>">
                        <div class="product-card-body">
                            <div class="product-info">
                                <span class="kategori"><?= htmlspecialchars($item['nama_kategori']) ?></span>
                                <span class="stok">Stok: <?= htmlspecialchars($item['stok']) ?></span>
                            </div>
                            <h3><?= htmlspecialchars($item['nama_produk']) ?></h3>
                              
                                 
                             <div class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                                 
                            
                            <div class="product-actions">
                                <a href="?add_to_cart=<?= $item['id'] ?>" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Tambah</a>
                                <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-info"><i class="fas fa-info-circle"></i> Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jam Operasional - Dimsum Lezat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<section class="py-20 bg-gradient-to-br from-[#FFF7F0] via-[#FFE8CC] to-[#FFD8A9] relative overflow-hidden">
    <div class="absolute top-10 left-10 w-20 h-20 bg-orange-200 rounded-full opacity-50 animate-float"></div>
    <div class="absolute bottom-20 right-20 w-16 h-16 bg-yellow-200 rounded-full opacity-40 animate-float-delayed"></div>
    <div class="absolute top-1/2 left-1/4 w-12 h-12 bg-orange-300 rounded-full opacity-30 animate-pulse"></div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <div class="inline-block relative">
                <h2 class="text-5xl font-bold text-[#A16207] mb-4 animate-fade-in-up">
                    <i class="fas fa-clock text-4xl mr-3"></i>
                    Jam Operasional
                </h2>
                <div class="absolute -top-2 -right-2 text-2xl animate-bounce">
                    <i class="fas fa-fire text-orange-400"></i>
                </div>
            </div>
            <p class="text-lg text-orange-700 font-medium">Siap melayani Anda setiap hari!</p>
        </div>
<div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
    
    <div class="group">
        <div class="bg-white rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl border-l-4 border-green-400 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-green-100 to-transparent rounded-full -mr-12 -mt-12"></div>
            
            <div class="relative z-10 text-center mb-4">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-400 to-green-600 rounded-xl shadow-lg mb-2 group-hover:rotate-12 transition-transform duration-300">
                    <i class="fas fa-sun text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-green-600 mb-1">Pagi Pagi Masak yuk</h3>
                <div class="w-12 h-1 bg-gradient-to-r from-green-400 to-green-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-800 mb-1">08:00</div>
                <div class="text-sm text-gray-600 font-medium">WIB</div>
                <div class="mt-2 text-xs text-green-600 font-medium">
                    <i class="fas fa-coffee mr-1"></i>
                    Sarapan Bayem !
                </div>
            </div>
        </div>
    </div>

    <div class="group">
        <div class="bg-white rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl border-l-4 border-red-400 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-red-100 to-transparent rounded-full -mr-12 -mt-12"></div>
            
            <div class="relative z-10 text-center mb-4">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-red-400 to-red-600 rounded-xl shadow-lg mb-2 group-hover:rotate-12 transition-transform duration-300">
                    <i class="fas fa-moon text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-red-600 mb-1">Ayo Belanja Sekarang </h3>
                <div class="w-12 h-1 bg-gradient-to-r from-red-400 to-red-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-800 mb-1">21:00</div>
                <div class="text-sm text-gray-600 font-medium">WIB</div>
                <div class="mt-2 text-xs text-red-600 font-medium">
                    <i class="fas fa-utensils mr-1"></i>
                    Makan Malam!
                </div>
            </div>
        </div>
    </div>

    <div class="group">
        <div class="bg-white rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl border-l-4 border-blue-400 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-blue-100 to-transparent rounded-full -mr-12 -mt-12"></div>
            
            <div class="relative z-10 text-center mb-4">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl shadow-lg mb-2 group-hover:rotate-12 transition-transform duration-300">
                    <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-blue-600 mb-1">Lokasi Kami Disini </h3>
                <div class="w-12 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="text-center">
                <div class="text-sm font-bold text-gray-800 mb-1">Jl. Kalcer No. 60</div>
                <div class="text-xs text-gray-600 font-medium mb-2">Kota Blok M </div>
                <div class="mt-2 text-xs text-blue-600 font-medium">
                    <i class="fas fa-directions mr-1"></i>
                    Google Maps Ready!
                </div>
            </div>
        </div>
    </div>

</div>

      <div class="mt-16 text-center">
        <div class="inline-block bg-white rounded-full px-8 py-4 shadow-lg border-2 border-orange-200">
          <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2">
              <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
              <span class="text-sm font-medium text-gray-700">Masak Setiap Hari</span>
            </div>
            <div class="w-px h-6 bg-gray-300"></div>
            <div class="flex items-center space-x-2">
              <i class="fas fa-phone text-orange-500"></i>
              <span class="text-sm font-medium text-gray-700">Call: (021) 123-4567</span>
            </div>
          </div>
        </div>
      </div>

    </div>
</section>

<style>
@keyframes fade-in-up {
    from { 
        opacity: 0; 
        transform: translateY(30px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

@keyframes float {
    0%, 100% { 
        transform: translateY(0px); 
    }
    50% { 
        transform: translateY(-20px); 
    }
}

@keyframes float-delayed {
    0%, 100% { 
        transform: translateY(0px) rotate(0deg); 
    }
    50% { 
        transform: translateY(-15px) rotate(180deg); 
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-float-delayed {
    animation: float-delayed 4s ease-in-out infinite;
}

.shadow-3xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Hover effects */
.group:hover .group-hover\:rotate-12 {
    transform: rotate(12deg);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
}
</style>

</body>
</html>
        <section id="keranjang">
            <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
            <?php if (!empty($_SESSION['cart'])): ?>
                <div class="cart-list">
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                        <div class="cart-item">
                            <img src="img/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>">
                            <div class="cart-item-details">
                                <h4><?= htmlspecialchars($item['nama_produk']) ?></h4>
                                <p>Jumlah: <?= htmlspecialchars($item['qty']) ?></p>
                            </div>
                            <a href="?remove_cart=<?= $id ?>" class="btn btn-danger remove-btn"><i class="fas fa-trash-alt"></i> Hapus</a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="checkout-container">
                    <a class="btn btn-primary" href="https://wa.me/6289653834889?text=Halo%20saya%20ingin%20memesan:%0A<?= urlencode(implode('%0A', array_map(fn($i) => '- ' . $i['nama_produk'] . ' (x' . $i['qty'] . ')', $_SESSION['cart']))) ?>" target="_blank"><i class="fab fa-whatsapp"></i> Checkout via WhatsApp</a>
                </div>
            <?php else: ?>
                <div class="cart-empty">
                    <p>Keranjang masih kosong. Yuk, mulai belanja sekarang!</p>
                </div>
            <?php endif; ?>
        </section>




        <a href="index.php#produk" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
        
        <section id="bantuan">
            <h2><i class="fas fa-headset"></i> Bantuan</h2>
            <p>Jika Anda mengalami kendala atau membutuhkan bantuan, silakan hubungi admin kami di   <a class="btn btn-primary" href="https://wa.me/6289653834889?text=Halo%20saya%20ingin meminta bantuan" ><i class="fab fa-whatsapp"></i>089653834889</a> Kami siap membantu Anda dengan senang hati!</p>
        </section>
    </main>

    <footer class="main-footer">
        <p>&copy; 2025 Sayurbowl. All Rights Reserved.</p>
    </footer>

    <script>
      
        <?php if (isset($_SESSION['message'])): ?>
            Swal.fire({
                icon: '<?= $_SESSION['message']['type'] ?>',
                title: '<?= $_SESSION['message']['title'] ?>',
                text: '<?= $_SESSION['message']['text'] ?>'
            });
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

       
        document.querySelectorAll('.remove-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Produk ini akan dihapus dari keranjang.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    </script>
</body>
</html>