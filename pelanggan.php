<?php
// Pastikan file koneksi.php sudah tersedia dan berfungsi
include "koneksi.php";

// Ambil semua data user dengan role 'pelanggan'
// Gunakan prepared statement untuk keamanan, meskipun query ini sederhana
$stmt = $conn->prepare("SELECT * FROM users WHERE role = 'pelanggan'");
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - UMKM Rev3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 50px;
        }
        .table thead th {
            background-color: #28a745;
            color: white;
            border-color: #28a745;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            transition: background-color 0.3s;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        h2 {
            color: #333;
            font-weight: 700;
            margin-bottom: 30px;
            border-left: 5px solid #28a745;
            padding-left: 15px;
        }
        .no-data-message {
            text-align: center;
            font-style: italic;
            color: #6c757d;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4">Data Pelanggan</h2>
    
    <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['hp']); ?></td>
                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                    <td>
                        <button 
                            class="btn btn-danger btn-sm" 
                            onclick="resetPassword(<?= htmlspecialchars($row['id']); ?>, '<?= htmlspecialchars($row['nama']); ?>')">
                            <i class="fas fa-key"></i> Reset Password
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p class="no-data-message">Tidak ada data pelanggan yang ditemukan.</p>
    <?php endif; ?>
</div>

<script>
function resetPassword(id, nama) {
    Swal.fire({
        title: 'Yakin Reset Password?',
        text: "Password untuk " + nama + " akan direset!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Reset!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "reset_password.php?id=" + id;
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>