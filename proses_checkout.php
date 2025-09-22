<?php
// proses_checkout.php

session_start();
include 'koneksi.php';

// Pastikan request datang dari metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Validasi apakah keranjang belanja tidak kosong
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "<script>alert('Keranjang belanja Anda kosong.'); window.location='index.php';</script>";
        exit;
    }

    // Ambil dan bersihkan data dari formulir checkout
    // Menggunakan htmlspecialchars untuk keamanan dan memastikan nama input sesuai dengan form
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $alamat = htmlspecialchars($_POST['alamat'] ?? '');
    $no_hp = htmlspecialchars($_POST['no_hp'] ?? ''); // Kunci array 'no_hp' harus sesuai dengan nama input di form!
    $catatan = htmlspecialchars($_POST['catatan'] ?? ''); // Tambahkan jika ada input catatan di form
    
    // Tambahkan validasi dasar untuk input
    if (empty($nama) || empty($alamat) || empty($no_hp)) {
        echo "<script>alert('Harap lengkapi semua data pembeli.'); window.location='checkout.php';</script>";
        exit;
    }

    $tanggal_transaksi = date('Y-m-d H:i:s');
    $id_pelanggan = $_SESSION['user']['id'] ?? 0;

    // Hitung total harga dari keranjang
    $total_harga = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_harga += $item['harga'] * $item['qty'];
    }

    // Mulai transaksi database untuk memastikan data konsisten
    mysqli_begin_transaction($conn);

    try {
        // --- PENTING: GANTI NAMA TABEL DI SINI SESUAI DATABASE ANDA ---
        // Jika tabel Anda 'tb_transaksi' dan 'tb_detail', ubah di sini!
        $query_transaksi = "INSERT INTO tb_transaksi (id_pelanggan, tanggal, total_harga, nama_penerima, hp_penerima, alamat_penerima, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_transaksi = $conn->prepare($query_transaksi);
        $stmt_transaksi->bind_param("isdssss", $id_pelanggan, $tanggal_transaksi, $total_harga, $nama, $no_hp, $alamat, $catatan);
        
        if (!$stmt_transaksi->execute()) {
            throw new mysqli_sql_exception("Gagal menyimpan transaksi induk.");
        }
        $id_transaksi_baru = $stmt_transaksi->insert_id;

        // Masukkan setiap produk dari keranjang ke tabel transaksi_detail
        $query_detail = "INSERT INTO tb_detail (id_transaksi, id_produk, jumlah) VALUES (?, ?, ?)";
        $stmt_detail = $conn->prepare($query_detail);

        // Update stok produk
        $query_stok = "UPDATE produk SET stok = stok - ? WHERE id = ?";
        $stmt_stok = $conn->prepare($query_stok);

        foreach ($_SESSION['cart'] as $item) {
            $id_produk = $item['id'];
            $jumlah = $item['qty'];

            $stmt_detail->bind_param("iii", $id_transaksi_baru, $id_produk, $jumlah);
            $stmt_detail->execute();

            $stmt_stok->bind_param("ii", $jumlah, $id_produk);
            $stmt_stok->execute();
        }

        // Selesaikan transaksi jika semua query berhasil
        mysqli_commit($conn);

        // Kosongkan keranjang belanja setelah transaksi berhasil
        unset($_SESSION['cart']);

        // Redirect ke halaman sukses
        echo "<script>alert('Transaksi berhasil! Invoice Anda akan dicetak.'); window.location='invoice.php?id_transaksi=" . $id_transaksi_baru . "';</script>";

    } catch (mysqli_sql_exception $exception) {
        // Rollback transaksi jika terjadi kesalahan
        mysqli_rollback($conn);
        echo "<script>alert('Transaksi gagal: " . $exception->getMessage() . "'); window.location='checkout.php';</script>";
    } finally {
        if (isset($stmt_transaksi)) $stmt_transaksi->close();
        if (isset($stmt_detail)) $stmt_detail->close();
        if (isset($stmt_stok)) $stmt_stok->close();
        $conn->close();
    }

} else {
    header('Location: checkout.php');
    exit;
}
?>