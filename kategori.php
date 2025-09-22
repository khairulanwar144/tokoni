<?php
// Pastikan koneksi dan session dimulai di awal
session_start();

// Validasi apakah pengguna sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php?message=Silakan login terlebih dahulu');
    exit;
}

// Sertakan file koneksi database
include "koneksi.php";

// Fungsi untuk membersihkan input
function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Logika tambah ke keranjang
if (isset($_GET['add_to_cart'])) {
    $produk_id = clean_input($_GET['add_to_cart']);
    
    // Ambil detail produk dari database
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->bind_param("i", $produk_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $produk = $result->fetch_assoc();
    $stmt->close();

    if ($produk) {
        // Cek apakah produk sudah ada di keranjang
        if (isset($_SESSION['cart'][$produk_id])) {
            // Jika sudah ada, tambahkan kuantitas
            $_SESSION['cart'][$produk_id]['qty']++;
        } else {
            // Jika belum ada, tambahkan produk baru
            $_SESSION['cart'][$produk_id] = [
                'id' => $produk['id'],
                'nama_produk' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'qty' => 1
            ];
        }
        // Redirect dengan parameter 'message'
        header('Location: kategori.php?message=success');
        exit;
    } else {
        // Redirect dengan parameter 'message'
        header('Location: kategori.php?message=error');
        exit;
    }
}

// Ambil semua kategori
$kategoriStmt = $conn->prepare("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$kategoriStmt->execute();
$kategoriResult = $kategoriStmt->get_result();
$kategoriList = $kategoriResult->fetch_all(MYSQLI_ASSOC);
$kategoriStmt->close();

// Ambil semua produk dengan kategori
$sql = "SELECT produk.*, kategori.nama_kategori 
        FROM produk 
        INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori
        ORDER BY kategori.nama_kategori, produk.nama_produk";
$produkStmt = $conn->prepare($sql);
$produkStmt->execute();
$produkResult = $produkStmt->get_result();

$produkPerKategori = [];
while ($row = $produkResult->fetch_assoc()) {
    $produkPerKategori[$row['nama_kategori']][] = $row;
}
$produkStmt->close();

// Hitung total item di keranjang
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk Sayurbowl</title>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F4F6F9;
        }
    </style>
</head>
<body class="bg-slate-100">

<div class="container mx-auto p-4 md:p-8">
    <!-- Header -->
    <header class="flex flex-col md:flex-row justify-between items-center py-4 mb-6 md:mb-10 border-b-2 border-green-200">
        <div class="flex items-center gap-2">
            <i class="fas fa-leaf text-green-600 text-3xl"></i>
            <h1 class="text-3xl font-bold text-green-600">Sayurbowl</h1>
        </div>
        <nav class="flex items-center gap-4 mt-4 md:mt-0">
            <a href="index.php" class="text-gray-600 hover:text-green-800 transition duration-300 font-semibold p-2 rounded-lg hover:bg-green-100"><i class="fas fa-home mr-1"></i>Beranda</a>
            <a href="kategori.php" class="text-white bg-green-600 font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300"><i class="fas fa-tags mr-1"></i>Kategori</a>
            <a href="keranjangt.php" class="relative text-gray-600 hover:text-green-800 transition duration-300 font-semibold p-2 rounded-lg hover:bg-green-100">
                <i class="fas fa-shopping-cart text-lg"></i>
                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full"><?= $cartCount ?></span>
            </a>
            <a href="logout.php" class="text-gray-600 hover:text-gray-800 transition duration-300 font-semibold p-2 rounded-lg hover:bg-gray-200"><i class="fas fa-sign-out-alt mr-1"></i>Logout</a>
        </nav>
    </header>

    <main>
        <?php if (count($kategoriList) === 0): ?>
            <p class="text-center text-gray-500 italic mt-10">Tidak ada kategori yang tersedia saat ini.</p>
        <?php else: ?>
            <?php foreach ($kategoriList as $kategori): ?>
                <section class="kategori-section mb-12 p-6 bg-white rounded-xl shadow-lg">
                    <h2 class="text-2xl font-bold text-green-600 mb-6"><i class="fas fa-folder-open mr-2"></i><?= htmlspecialchars($kategori['nama_kategori']) ?></h2>
                    <?php
                    $produkKategori = $produkPerKategori[$kategori['nama_kategori']] ?? [];
                    if (count($produkKategori) === 0) {
                        echo "<p class='text-center text-gray-500 italic'>Belum ada produk di kategori ini.</p>";
                    } else {
                        echo '<div class="product-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">';
                        foreach ($produkKategori as $item): ?>
                            <div class="product-card bg-white rounded-xl shadow-md overflow-hidden transform transition-transform duration-300 hover:scale-105 hover:shadow-xl flex flex-col">
                                <div class="w-full aspect-video overflow-hidden">
                                    <img src="img/<?= htmlspecialchars($item ['gambar'])  ?: 'https://via.placeholder.com/600x400?text=No+Image' ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="w-full h-full object-cover">
                                </div>
                                <div class="p-4 flex flex-col flex-grow">
                                    <div class="flex flex-wrap items-center justify-between mb-2">
                                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-0.5 rounded-full"><?= htmlspecialchars($item['nama_kategori']) ?></span>
                                        <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">Stok: <?= htmlspecialchars($item['stok']) ?></span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 mb-2"><?= htmlspecialchars($item['nama_produk']) ?></h3>
                                    <div class="text-xl font-bold text-green-600 mb-4">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                                    <div class="product-actions flex gap-2 mt-auto">
                                        <a href="?add_to_cart=<?= $item['id'] ?>" class="flex-1 bg-green-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-green-700 transition duration-300 text-center flex items-center justify-center gap-2">
                                            <i class="fas fa-cart-plus"></i> Tambah 
                                        </a>
                                        <a href="detail.php?id=<?= $item['id'] ?>" class="flex-1 bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300 text-center flex items-center justify-center gap-2">
                                            <i class="fas fa-info-circle"></i> Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endforeach;
                        echo '</div>';
                    }
                    ?>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</div>

<script>
    // Ambil parameter pesan dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');

    if (message) {
        // Hapus parameter 'message' dari URL agar tidak muncul lagi saat di-refresh
        urlParams.delete('message');
        const newUrl = `${window.location.origin}${window.location.pathname}?${urlParams.toString()}`;
        history.replaceState({}, document.title, newUrl);
        
        // Tampilkan SweetAlert
        if (message === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Produk berhasil ditambahkan ke keranjang!',
                confirmButtonColor: '#00AA5B',
            });
        } else if (message === 'error') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Produk tidak ditemukan!',
                confirmButtonColor: '#d33',
            });
        }
    }
</script>

</body>
</html>
