<?php
session_start();
if (!isset($_SESSION['user'])) {
    // Mengganti alert dengan notifikasi yang lebih lembut
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('Silakan login terlebih dahulu');
                window.location='login.php';
            });
          </script>";
    exit;
}

include "koneksi.php";

// Pastikan ID ada
if (!isset($_GET['id'])) {
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('Produk tidak ditemukan');
                window.location='index.php';
            });
          </script>";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT produk.*, kategori.nama_kategori 
                        FROM produk 
                        INNER JOIN kategori ON produk.id_kategori = kategori.id_kategori 
                        WHERE produk.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();

if (!$produk) {
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('Produk tidak ditemukan');
                window.location='index.php';
            });
          </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - <?= htmlspecialchars($produk['nama_produk']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #00AA5B;
            --secondary-color: #555555;
            --text-dark: #333333;
            --background-light: #F4F6F9;
            --card-bg: #FFFFFF;
            --border-color: #E0E0E0;
            --shadow-light: rgba(0, 0, 0, 0.08);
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
            padding: 2rem;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow-light);
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .product-image-section {
            flex: 1 1 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .product-image-section img {
            width: 100%;
            max-width: 500px;
            height: auto;
            border-radius: 10px;
            object-fit: contain;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .product-details-section {
            flex: 1 1 400px;
            padding: 0;
        }

        h1 {
            font-size: 2.5em;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .product-meta {
            margin-bottom: 20px;
            color: var(--secondary-color);
            font-size: 0.9em;
        }
        .product-meta .sold, .product-meta .kategori {
            margin-right: 15px;
        }

        .price-section {
            background-color: #F8F8F8;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .price-section .label {
            font-size: 1em;
            color: var(--secondary-color);
            margin-bottom: 5px;
        }
        .price-section .price {
            font-size: 3em;
            font-weight: bold;
            color: var(--primary-color);
        }

        .product-description-section h2 {
            font-size: 1.5em;
            font-weight: 600;
            color: var(--text-dark);
            margin-top: 0;
            margin-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 5px;
        }
        .product-description-section p {
            line-height: 1.8;
            color: var(--secondary-color);
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }
        .btn {
            padding: 15px 25px;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-buy {
            background-color: var(--primary-color);
            color: white;
            flex: 1 1 auto;
        }
        .btn-buy:hover {
            background-color: #008f4c;
            transform: translateY(-2px);
        }
        .btn-cart {
            background-color: white;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            flex: 1 1 auto;
        }
        .btn-cart:hover {
            background-color: #e6f7ee;
            transform: translateY(-2px);
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin-top: 20px;
            width: 100%;
            text-align: center;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                padding: 15px;
            }
            .product-image-section {
                flex-basis: auto;
            }
            .product-details-section {
                flex-basis: auto;
            }
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="product-image-section">
            <img src="img/<?= htmlspecialchars($produk['gambar']) ?: 'https://via.placeholder.com/500x500?text=No+Image' ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
        </div>
        <div class="product-details-section">
            <h1><?= htmlspecialchars($produk['nama_produk']) ?></h1>
            <div class="product-meta">
                <span class="sold"><i class="fas fa-chart-line"></i> Terjual <?= htmlspecialchars($produk['terjual'] ?? 0) ?></span>


                <span class="kategori">| <i class="fas fa-tag"></i> Kategori: <?= htmlspecialchars($produk ['nama_kategori']) ?></span>
            </div>
            <div class="price-section">
                <div class="label">Harga</div>
                <div class="price">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></div>
            </div>
            <div class="product-description-section">
                <h2>Deskripsi Produk</h2>
                <p><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>
            </div>
            <div class="action-buttons">
                <a href="index.php?add_to_cart=<?= $produk['id'] ?>" class="btn btn-cart">
                    <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                </a>
                <a href="checkout.php" class="btn btn-buy">
                    <i class="fas fa-credit-card"></i> Beli Langsung
                </a>
            </div>
        </div>
        <a href="index.php#produk" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>
    </div>
</body>
</html>
