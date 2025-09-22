<?php
session_start();

// Koneksi ke database (asumsi file koneksi.php sudah ada)
include "koneksi.php";

// Redirect jika pengguna belum login
if (!isset($_SESSION['user']) || !isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='login.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$sub_page = isset($_GET['sub']) ? $_GET['sub'] : '';
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data pengguna dari database
$stmt = $conn->prepare("SELECT nama, username, email, hp, alamat FROM users WHERE id = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();

if (!$user_data) {
    echo "<script>alert('Data profil tidak ditemukan.'); window.location='index.php';</script>";
    exit;
}

// Logic untuk update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'edit') {
    $nama_lengkap = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['hp'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];

    // Update data pengguna
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $update_stmt = $conn->prepare("UPDATE users SET nama = ?, email = ?, hp = ?, alamat = ?, password = ? WHERE id = ?");
        $update_stmt->bind_param("sssssi", $nama_lengkap, $email, $no_hp, $alamat, $hashed_password, $id_user);
    } else {
        $update_stmt = $conn->prepare("UPDATE users SET nama = ?, email = ?, hp = ?, alamat = ? WHERE id = ?");
        $update_stmt->bind_param("ssssi", $nama_lengkap, $email, $no_hp, $alamat, $id_user);
    }

    if ($update_stmt->execute()) {
        $_SESSION['user'] = $nama_lengkap; // Update session with new name
        echo "<script>alert('Informasi profil berhasil diperbarui!'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil: " . $conn->error . "'); window.location='profile.php?page=edit';</script>";
    }
    $update_stmt->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun <?= htmlspecialchars($user_data['nama']) ?> - Sayurbowl</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #00AA5B;
            --secondary-color: #f7f7f7;
            --accent-color: #FF5722;
            --text-color: #333;
            --light-text-color: #757575;
            --border-color: #ddd;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--secondary-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .profile-container {
            display: flex;
            max-width: 1200px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background-color: #fff;
            padding: 20px;
            border-right: 1px solid var(--border-color);
            flex-shrink: 0;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .profile-pic {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .profile-name {
            font-size: 1.2rem;
            font-weight: 600;
        }
        .profile-username {
            font-size: 1.0rem;
            font-weight: 600;
        }

        .edit-profile-link {
            font-size: 0.9em;
            color: var(--primary-color);
            text-decoration: none;
            margin-top: 5px;
            display: inline-block;
        }
        
        .profile-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
            flex-grow: 1;
        }
        
        .stat-label {
            font-size: 0.9em;
            color: var(--light-text-color);
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 15px;
            color: var(--text-color);
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.2s, color 0.2s;
            margin-bottom: 5px;
        }

        .sidebar-menu a.active {
            background-color: var(--primary-color);
            color: #fff;
        }

        .sidebar-menu a:hover {
            background-color: var(--secondary-color);
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
        }

        .main-content h2 {
            font-size: 1.5rem;
            color: var(--text-color);
            margin-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        .form-group input,
        .form-group textarea {
            width: calc(100% - 24px);
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
        }
        
        .btn-update, .btn-primary {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn-update:hover, .btn-primary:hover {
            background-color: #008749;
            transform: translateY(-2px);
        }

        .order-card {
            background-color: #fafafa;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-info {
            flex-grow: 1;
        }

        .order-status {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .order-date {
            font-size: 0.9em;
            color: var(--light-text-color);
        }
        
        .btn-detail {
            background-color: transparent;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9em;
            transition: background-color 0.2s, color 0.2s;
        }
        
        .btn-detail:hover {
            background-color: var(--primary-color);
            color: #fff;
        }
        
        .order-details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .order-details-table th, .order-details-table td {
            border: 1px solid var(--border-color);
            padding: 10px;
            text-align: left;
        }
        
        .order-details-table th {
            background-color: var(--secondary-color);
        }
        
        .main-header .logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px;
        }
        .btn-invoice {
            background-color: #007bff; /* Warna biru */
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9em;
            transition: background-color 0.2s;
            margin-top: 10px;
            display: inline-block;
        }
        .btn-invoice:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <header class="main-header">
        <a href="index.php" class="logo"><i class="fas fa-leaf"></i> Sayurbowl</a>
    </header>

    <div class="profile-container">
        <div class="sidebar">
            <div class="profile-header">
                <img src="https://www.w3schools.com/bootstrap5/img_avatar1.png" alt="Foto Profil" class="profile-pic">
                <div>
                    <span class="profile-name"><?= htmlspecialchars($user_data['nama']) ?></span>   <div>
                        
                    </div>
                     <span class="profile-username"><?= htmlspecialchars($user_data['username']) ?></span>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="stat-item">
                    <div class="stat-value">
                        <?php
                            $stmt_total_purchases = $conn->prepare("SELECT COUNT(*) AS total_harga FROM transaksi WHERE id_pelangaan = ?");
                            $stmt_total_purchases->bind_param("i", $id_user);
                            $stmt_total_purchases->execute();
                            $result_total_purchases = $stmt_total_purchases->get_result();
                            $total_purchases = $result_total_purchases->fetch_assoc()['total_harga'];
                            $stmt_total_purchases->close();
                            echo htmlspecialchars($total_purchases);
                        ?>
                    </div>
                    <div class="stat-label">Total Pembelian</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">  <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span></div>
                    <div class="stat-label">Keranjang   </div>
                </div>
            </div>

            <div class="sidebar-menu">
                <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
                <a href="profile.php?page=edit" class="<?= ($page === 'edit') ? 'active' : '' ?>"><i class="fas fa-user-edit"></i> Ubah Profil</a>
                <a href="profile.php?page=orders" class="<?= ($page === 'orders') ? 'active' : '' ?>"><i class="fas fa-box-open"></i> Pesanan</a>
                <a href="Keranjangt.php"><i class="fas fa-shopping-basket" ></i> Keranjang</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
            
            <hr>

            <div class="sidebar-menu" style="margin-top: 20px;">
                <a href="#"><i class="fas fa-blog"></i> Blog</a>
                <a href="syarat.php"><i class="fas fa-file-alt"></i> Syarat dan Ketentuan</a>
                <a href="index.php#bantuan"><i class="fas fa-question-circle"></i> Bantuan</a>
            </div>
        </div>

        <div class="main-content">
            <?php if ($page === 'orders'): ?>
                <?php if ($sub_page === 'details' && $order_id > 0): ?>
                    <h2><a href="profile.php?page=orders" style="text-decoration: none; color: var(--primary-color);">Riwayat Pembelian</a> &gt; Detail Pesanan</h2>
                    <?php
                    // Ambil detail pesanan dan produknya
                                        $stmt_order = $conn->prepare("SELECT id_transaksi, total_harga, tanggal FROM transaksi WHERE id_pelangaan = ? AND id_transaksi = ?");
                    $stmt_order->bind_param("ii", $id_user, $order_id);
                    $stmt_order->execute();
                    $result_order = $stmt_order->get_result();
                    $order_data = $result_order->fetch_assoc();
                    $stmt_order->close();
                                        if ($order_data):
                    ?>
                        <div class="order-card" style="margin-bottom: 20px;">
                            <div>
                                <div style="font-weight: 600;">No. Pesanan: <?= htmlspecialchars($order_data['id_transaksi']) ?></div>
                                <div style="font-size: 0.9em;">Tanggal: <?= htmlspecialchars($order_data['tanggal']) ?></div>
                                <div style="font-weight: 600; margin-top: 5px;">Total: Rp<?= number_format($order_data['total_harga'], 0, ',', '.') ?></div>
                               
                            </div>
                        </div>

                        <h3>Daftar Produk</h3>
                        <table class="order-details-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                            $stmt_items = $conn->prepare("
                                SELECT p.nama_produk, p.deskripsi, p.harga, dt.jumlah 
                            FROM produk AS p
                            INNER JOIN tb_detail AS dt ON p.id = dt.id_produk
                            WHERE dt.id_transaksi = ?
                            ");
                            $stmt_items->bind_param("i", $order_id);
                            $stmt_items->execute();
                            $result_items = $stmt_items->get_result();
                            while ($item = $result_items->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                                    <td><?= htmlspecialchars($item['jumlah']) ?></td>
                                    <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td>Rp<?= number_format($item['jumlah'] * $item['harga'], 0, ',', '.') ?></td>
                                </tr>
                            <?php
                            endwhile;
                            $stmt_items->close();
                            ?>
                            </tbody>
                        </table>
                        <div style="text-align: right; margin-top: 20px;">
                            <a href="cetak.php?id=<?= $order_id ?>" target="_blank" class="btn-invoice"><i class="fas fa-print"></i> Cetak Invoice</a>
                        </div>
                    <?php else: ?>
                        <p>Detail pesanan tidak ditemukan.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <h2><i class="fas fa-history"></i> Riwayat Pembelian</h2>
                    <?php
                    // Ambil riwayat pesanan
                    $stmt = $conn->prepare("SELECT id_transaksi, tanggal, total_harga FROM transaksi WHERE id_pelangaan = ? ORDER BY tanggal DESC");
                    $stmt->bind_param("i", $id_user);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0):
                        while ($order = $result->fetch_assoc()):
                    ?>
                        <div class="order-card">
                            <div class="order-info">
                                <div class="order-number" style="font-weight: 600;">No. Pesanan: <?= htmlspecialchars($order['id_transaksi']) ?></div>
                                <div class="order-date">Tanggal: <?= htmlspecialchars($order['tanggal']) ?></div>
                
                                <div style="margin-top: 5px;">Total: Rp<?= number_format($order['total_harga'], 0, ',', '.') ?></div>
                            </div>
                            <a href="profile.php?page=orders&sub=details&id=<?= $order['id_transaksi'] ?>" class="btn-detail">Lihat Detail</a>
                        </div>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <p>Anda belum memiliki riwayat pembelian.</p>
                    <?php
                    endif;
                    $stmt->close();
                    ?>
                <?php endif; ?>
            <?php elseif ($page === 'edit'): ?>
                <h2><i class="fas fa-user-edit"></i> Ubah Profil</h2>
                <form action="profile.php?page=edit" method="POST">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($user_data['nama']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user_data['username']) ?>" disabled>
                        <p class="info-text">Username tidak bisa diubah.</p>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="hp">Nomor HP</label>
                        <input type="tel" id="hp" name="hp" value="<?= htmlspecialchars($user_data['hp']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="4"><?= htmlspecialchars($user_data['alamat']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Biarkan kosong jika tidak ingin mengubah password">
                        <p class="info-text">Isi jika Anda ingin mengganti password.</p>
                    </div>
                    <button type="submit" class="btn-update"><i class="fas fa-save"></i> Perbarui Profil</button>
                </form>
            <?php else: // Default dashboard view ?>
                <h2>Akun</h2>
                <p>Silakan gunakan menu di samping kiri untuk mengelola akun Anda.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>