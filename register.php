<?php
// Pastikan file koneksi.php sudah tersedia.
include "koneksi.php";

// Memulai sesi untuk menampilkan pesan.
session_start();

// Cek apakah data formulir telah disubmit menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    // Trim untuk menghapus spasi di awal dan akhir input.
    $username = trim($_POST['username']);
    $nama     = trim($_POST['nama']);
    $hp       = trim($_POST['hp']);
    $email    = trim($_POST['email']);
    $alamat   = trim($_POST['alamat']);
    $password = trim($_POST['password']);

    // Cek apakah username sudah digunakan.
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        // Jika username sudah ada, simpan pesan error di session.
        $_SESSION['error_message'] = "Username sudah digunakan. Silakan pilih username lain.";
        header("Location: register.php");
        exit();
    } else {
        // Masukkan data pengguna baru ke database.
        // PERINGATAN: Password akan disimpan dalam teks biasa.
        $insert_stmt = $conn->prepare("INSERT INTO users (username, nama, hp, email, alamat, password) VALUES (?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("ssssss", $username, $nama, $hp, $email, $alamat, $password);
        
        if ($insert_stmt->execute()) {
            // Jika pendaftaran berhasil, simpan pesan sukses dan arahkan ke halaman login.
            $_SESSION['success_message'] = "Akun berhasil dibuat! Silakan login.";
            header("Location: login.php");
            exit();
        } else {
            // Jika terjadi kesalahan, simpan pesan error.
            $_SESSION['error_message'] = "Terjadi kesalahan saat membuat akun. Silakan coba lagi.";
            header("Location: register.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        /* Definisi variabel warna dan properti lainnya */
        :root {
            --primary-green: #00AA5B; /* Warna hijau Tokopedia */
            --dark-green: #008744;
            --light-green: #e9f7ee;
            --background-color: #f0f2f5;
            --card-background: #ffffff;
            --text-color: #333;
            --placeholder-color: #888;
            --border-color: #e0e0e0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, var(--light-green), var(--background-color));
            color: var(--text-color);
            overflow: hidden;
            position: relative;
        }

        /* Gaya untuk hiasan latar belakang */
        .decoration {
            position: absolute;
            opacity: 0.6;
            filter: blur(8px);
            z-index: -1;
        }

        .decoration.top-right {
            top: -50px;
            right: -50px;
            width: 250px;
            height: 250px;
            background: linear-gradient(45deg, var(--primary-green), var(--dark-green));
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            transform: rotate(20deg);
        }

        .decoration.bottom-left {
            bottom: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            border-radius: 50% 50% 50% 50% / 50% 50% 50% 50%;
            transform: rotate(-30deg);
        }

        .register-container {
            background-color: var(--card-background);
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            width: 380px;
            text-align: center;
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .register-container:hover {
            transform: translateY(-5px);
        }

        .register-container h1 {
            font-weight: 600;
            color: var(--primary-green);
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
            outline: none;
        }

        .input-group input:focus {
            border-color: var(--primary-green);
        }

        .input-group input::placeholder {
            color: var(--placeholder-color);
        }

        button.register-btn {
            background-color: var(--primary-green);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        button.register-btn:hover {
            background-color: var(--dark-green);
        }

        button.register-btn:active {
            transform: scale(0.98);
        }

        .login-link {
            margin-top: 20px;
            font-size: 14px;
        }

        .login-link a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: var(--dark-green);
        }
    </style>
</head>
<body>

<!-- Hiasan latar belakang -->
<div class="decoration top-right"></div>
<div class="decoration bottom-left"></div>

<div class="register-container">
    <h1>Buat Akun</h1>
    <?php
    // Menampilkan pesan error atau sukses jika ada.
    if (isset($_SESSION['error_message'])) {
        echo "<p style='color: #d9534f; margin-bottom: 15px;'>" . $_SESSION['error_message'] . "</p>";
        unset($_SESSION['error_message']);
    }
    if (isset($_SESSION['success_message'])) {
        echo "<p style='color: var(--primary-green); font-weight: 600; margin-bottom: 15px;'>" . $_SESSION['success_message'] . "</p>";
        unset($_SESSION['success_message']);
    }
    ?>
    <form method="post" action="register.php">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <div class="input-group">
            <input type="tel" name="hp" placeholder="Nomor HP" required>
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <input type="text" name="alamat" placeholder="Alamat" required>
        </div>
        <button type="submit" name="register" class="register-btn">Buat Akun</button>
    </form>
    <div class="login-link">
        <p>Sudah punya akun? <a href="login.php">Masuk sekarang</a></p>
    </div>
</div>

</body>
</html>
