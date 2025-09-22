<?php
session_start();
include 'koneksi.php';

$user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
$user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
if (isset($_GET["aksi"])) {
    if ($_GET["aksi"] == "hapus") {
        $id_produk = $_GET["id"];
        if (isset($_SESSION["cart"][$id_produk])) {
            unset($_SESSION["cart"][$id_produk]);
            echo '<script>alert("Produk berhasil dihapus.")</script>';
            echo '<script>window.location="keranjangt.php"</script>';
        }
      

    } elseif ($_GET["aksi"] == "beli") {
        
        if (empty($_SESSION["cart"])) {
            echo '<script>alert("Keranjang masih kosong.")</script>';
            echo '<script>window.location="keranjangt.php"</script>';
            exit;
        }

        $total = 0;
        foreach ($_SESSION["cart"] as $value) {
            $total += ($value["qty"] * $value["harga"]); 
        }
        
        $tanggal = date("Y-m-d");
        $query = mysqli_query($conn, "INSERT INTO transaksi (tanggal, id_pelangaan, total_harga) VALUES ('$tanggal', '$user', '$total')");
        
        if ($query) {
            $id_transaksi = mysqli_insert_id($conn);
           
            foreach ($_SESSION["cart"] as $value) {
                $id_produk = $value['id'];
                $jumlah = $value['qty']; 
                $harga = $value['harga'];
                $subtotal = $jumlah * $harga;
                $sql = "INSERT INTO tb_detail(id_transaksi, id_produk, jumlah) VALUES ('$id_transaksi', '$id_produk', '$jumlah')";
                mysqli_query($conn, $sql);
            }
            
            unset($_SESSION["cart"]);
            echo "<script>window.location='cetak.php?id=" . $id_transaksi . "'</script>";
        } else {
            echo '<script>alert("Transaksi gagal. Silakan coba lagi.")</script>';
            echo '<script>window.location="keranjang.php"</script>';
        }
        exit;
    }
}


if (isset($_POST['update_qty'])) {
    $id = $_POST['id'];
    $qty = max(1, intval($_POST['qty'])); 
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] = $qty;
    }
}

if (isset($_GET['remove_cart'])) {
    $id = $_GET['remove_cart'];
    unset($_SESSION['cart'][$id]);
}


if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "
        <style>
            body { font-family: 'Poppins', sans-serif; background-color: #F4F6F9; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; text-align: center; }
            .empty-cart-message { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
            .empty-cart-message a { color: #00AA5B; text-decoration: none; font-weight: 600; transition: color 0.3s; }
            .empty-cart-message a:hover { color: #008f4c; }
        </style>
        <div class='empty-cart-message'>
            <i class='fas fa-shopping-cart fa-4x' style='color:#ccc; margin-bottom: 20px;'></i>
            <p style='font-size: 1.2rem;'>Keranjang masih kosong.</p>
            <p><a href='index.php#produk'>Belanja sekarang</a></p>
        </div>
    ";
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['harga'] * $item['qty'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayurbowl | Keranjang Belanja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            max-width: 800px;
            margin: 0 auto;
        }

        h2 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            background: var(--card-bg);
            margin-bottom: 15px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow-light);
            transition: transform 0.3s ease;
        }

        .cart-item:hover {
            transform: translateY(-5px);
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 20px;
            border: 1px solid var(--border-color);
        }

        .cart-info {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .cart-info h4 {
            margin: 0 0 8px;
            font-size: 1.2rem;
            color: var(--text-dark);
        }

        .price-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
        }

        .price-info p {
            font-size: 1rem;
            color: var(--secondary-color);
            margin: 0;
        }

        .qty-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .qty-form input[type="number"] {
            width: 60px;
            padding: 8px;
            text-align: center;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            transition: border-color 0.3s;
        }
        
        .qty-form input[type="number"]:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-update {
            background-color: #1976D2;
            color: white;
        }

        .btn-update:hover {
            background-color: #1565C0;
        }

        .btn-remove {
            background-color: #D32F2F;
            color: white;
            font-size: 0.9rem;
        }

        .btn-remove:hover {
            background-color: #C62828;
        }

        .item-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .item-total {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
            text-align: right;
            min-width: 100px;
        }

        .total-summary {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow-light);
            margin-top: 20px;
            text-align: right;
        }

        .total-summary p {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .btn-checkout {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            background: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-checkout:hover {
            background-color: #008f4c;
            transform: translateY(-2px);
        }
        
        @media (max-width: 600px) {
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
            }
            .cart-item img {
                width: 80%;
                height: auto;
                margin-bottom: 15px;
            }
            .item-actions {
                flex-direction: column;
                gap: 5px;
                width: 100%;
            }
            .btn {
                width: 100%;
                justify-content: center;
            }
            .item-total {
                margin-top: 15px;
                text-align: left;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>

    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
        <div class="cart-item">
            <img src="img/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>">
            <div class="cart-info">
                <h4><?= htmlspecialchars($item['nama_produk']) ?></h4>
                <div class="price-info">
                    <p>Rp<?= number_format($item['harga'], 0, ',', '.') ?></p>
                </div>
                <div class="item-actions">
                    <form method="post" class="qty-form">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1">
                        <button type="submit" name="update_qty" class="btn btn-update"><i class="fas fa-sync-alt"></i> Update</button>
                    </form>
                    <a href="?aksi=hapus&id=<?= $id ?>" class="btn btn-remove"><i class="fas fa-trash-alt"></i> Hapus</a>
                </div>
            </div>
            <div class="item-total">
                Rp<?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="total-summary">
        <p>Total: Rp<?= number_format($total, 0, ',', '.') ?></p>
        <a class="btn-checkout" href="?aksi=beli"><i class="fas fa-credit-card"></i> Checkout</a>
    </div>
</div>
</body>
</html>
