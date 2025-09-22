<?php
include 'koneksi.php';

session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

  
    $stmt = $conn->prepare("SELECT id, username, nama, role FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    
    if ($result->num_rows > 0) {
       
        $data = $result->fetch_assoc();

        if ($data['role'] == "admin") {
            $_SESSION['admin'] = $data['username'];
            header("Location: admin.php");
            exit(); 
        } elseif ($data['role'] == "user") {
            $_SESSION['user'] = $data['username'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['id_user'] = $data['id'];
            header("Location: index.php");
            exit();
        }
    } else {
       
        $_SESSION['error_message'] = "Username dan Password salah!";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk</title>
   
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        :root {
            --primary-green: #00AA5B; 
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

        .login-container {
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

        .login-container:hover {
            transform: translateY(-5px);
        }

        .login-container h1 {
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

        button.login-btn {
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

        button.login-btn:hover {
            background-color: var(--dark-green);
        }

        button.login-btn:active {
            transform: scale(0.98);
        }

        .register-link {
            margin-top: 20px;
            font-size: 14px;
        }

        .register-link a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            text-decoration: underline;
            color: var(--dark-green);
        }
    </style>
</head>
<body>


<div class="decoration top-right"></div>
<div class="decoration bottom-left"></div>

<div class="login-container">
    <h1>Masuk</h1>
    <?php
   
    if (isset($_SESSION['error_message'])) {
        echo "<p style='color: #d9534f; margin-bottom: 15px;'>" . $_SESSION['error_message'] . "</p>";
        unset($_SESSION['error_message']);
    }
    ?>
    <form method="post">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="login-btn">Masuk</button>
    </form>
    <div class="register-link">
        <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
</div>

</body>
</html>
