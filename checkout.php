<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Keranjang masih kosong. <a href='index.php#produk'>Belanja sekarang</a></p>";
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
<title>Checkout</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f7f7f7; }
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; }
    th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; }
    th { background: #4CAF50; color: white; }
    img { width: 80px; border-radius: 6px; }
    .total { font-size: 18px; font-weight: bold; text-align: right; margin-top: 15px; }
    .form-group { margin-bottom: 10px; }
    input, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    button { background: green; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; width: 100%; }
    button:hover { background: darkgreen; }
</style>
</head>
<body>

<h2>Checkout</h2>

<table>
    <tr>
        <th>Gambar</th>
        <th>Produk</th>
        <th>Harga Satuan</th>
        <th>Jumlah</th>
        <th>Total</th>
    </tr>
    <?php foreach ($_SESSION['cart'] as $item): ?>
        <tr>
            <td><img src="img/<?= htmlspecialchars($item['gambar']) ?>" alt=""></td>
            <td><?= htmlspecialchars($item['nama_produk']) ?></td>
            <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
            <td><?= $item['qty'] ?></td>
            <td>Rp<?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p class="total">Total Bayar: Rp<?= number_format($total, 0, ',', '.') ?></p>

<h3>Data Pembeli</h3>
<form method="post" action="proses_checkout.php">
    <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>
    </div>
    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" required></textarea>
    </div>
    <div class="form-group">
        <label>No. HP</label>
        <input type="text" name="no_hp" required>
    </div>
    <button type="submit">Proses Pesanan</button>
</form>

</body>
</html>
