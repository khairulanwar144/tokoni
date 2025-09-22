<?php
session_start();
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: keranjang.php');
    exit;
}

include 'koneksi.php';
$id_transaksi = $_GET['id'];


$query_transaksi = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi'");
$transaksi = mysqli_fetch_assoc($query_transaksi);


$query_detail = mysqli_query($conn, "
    SELECT 
        td.*, 
        p.nama_produk, 
        p.gambar, 
        p.harga 
    FROM 
        tb_detail td
    JOIN 
        produk p ON td.id_produk = p.id
    WHERE 
        td.id_transaksi = '$id_transaksi'
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayurbowl | Cetak Invoice</title>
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
            background: var(--card-bg);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow-light);
        }

        h2 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .invoice-header {
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .invoice-header h1 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .invoice-details {
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .invoice-details p {
            margin: 5px 0;
            color: var(--secondary-color);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }
        
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        
        th {
            background-color: var(--background-light);
            font-weight: 600;
        }
        
        tr:last-child td {
            border-bottom: none;
        }

        .total-row td {
            font-weight: 700;
            font-size: 1.2rem;
            background-color: var(--background-light);
            color: var(--primary-color);
        }

        .total-row .total-amount {
            text-align: right;
            font-size: 1.4rem;
        }
        
        .print-button {
            text-align: center;
            margin-top: 20px;
        }
        
        .print-button button {
            background-color: #1976D2;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .print-button button:hover {
            background-color: #1565C0;
            transform: translateY(-2px);
        }

        @media print {
            body { background-color: white; padding: 0; }
            .container { box-shadow: none; border: 1px solid black; }
            .print-button { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="invoice-header">
            <h1>Sayurbowl</h1>
            <p>Invoice Pembelian</p>
        </div>
        
        <div class="invoice-details">
            <p><strong>ID Transaksi:</strong> #<?= htmlspecialchars($transaksi['id_transaksi']) ?></p>
            <p><strong>Tanggal:</strong> <?= htmlspecialchars($transaksi['tanggal']) ?></p>
            <p><strong>Total Pembayaran:</strong> Rp<?= number_format($transaksi['total_harga'], 0, ',', '.') ?></p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($detail = mysqli_fetch_assoc($query_detail)): ?>
                <tr>
                    <td><?= htmlspecialchars($detail['nama_produk']) ?></td>
                    <td>Rp<?= number_format($detail['harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($detail['jumlah']) ?></td>
                   <td>Rp<?= number_format($detail['harga'] * $detail['jumlah'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
                
            </tbody>
        </table>
        
        <div class="print-button">
            <button onclick="window.print()"><i class="fas fa-print"></i> Cetak Invoice</button>
        </div>
         
        
    </div>
    
</body>
</html>
