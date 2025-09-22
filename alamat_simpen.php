<?php
session_start();

// Check if the cart is not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: keranjang.php'); // Redirect back to the cart if it's empty
    exit;
}

// Calculate the total again for the invoice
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
    <title>Sayurbowl | Invoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F4F6F9; color: #333; padding: 2rem; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { font-size: 1.8rem; color: #00AA5B; margin-bottom: 1.5rem; text-align: center; }
        .invoice-details { border-bottom: 2px solid #E0E0E0; padding-bottom: 20px; margin-bottom: 20px; }
        .invoice-details p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .total-row td { font-weight: 700; font-size: 1.2rem; }
        .total-row .total-amount { color: #00AA5B; font-size: 1.4rem; }
        .print-button { text-align: center; margin-top: 20px; }
        .print-button button { background-color: #1976D2; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; }
        .print-button button:hover { background-color: #1565C0; }
        @media print {
            .print-button { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-file-invoice"></i> Invoice Pembelian</h2>

        <div class="invoice-details">
            <p><strong>Tanggal:</strong> <?= date("d/m/Y") ?></p>
            <p><strong>ID Pesanan:</strong> #SB-<?= date("YmdHis") ?></p>
            <p><strong>Nama Pelanggan:</strong> [Nama Pelanggan]</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                    <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rp<?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3">Total Keseluruhan</td>
                    <td class="total-amount">Rp<?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="print-button">
            <button onclick="window.print()"><i class="fas fa-print"></i> Cetak Invoice</button>
        </div>

    </div>
</body>
</html>