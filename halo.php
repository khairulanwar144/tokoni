<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sayurbowl</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #00AA5B;
            --secondary-color: #555555;
            --text-dark: #333333;
            --card-bg: #FFFFFF;
            --background-color: #F0F2F5; /* Warna latar belakang baru */
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: var(--background-color);
            color: var(--text-dark);
            text-align: center;
        }

        .welcome-container {
            background-color: var(--card-bg);
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            max-width: 450px;
            width: 90%;
            transition: transform 0.3s ease;
        }
        
        .welcome-container:hover {
            transform: translateY(-5px);
        }

        .logo-box img {
            width: 70%;
            height: auto;
            margin-bottom: 35px; /* Spasi lebih besar untuk pemisah visual */
        }

        h1 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            font-weight: 700;
        }

        p {
            font-size: 1rem;
            color: var(--secondary-color);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .link-box {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            width: 100%;
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 170, 91, 0.2);
        }

        .btn-login:hover {
            background-color: #008f4c;
            transform: translateY(-2px);
        }
        
        .btn-register {
            background-color: white;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }
        
        .btn-register:hover {
            background-color: #e6f7ee;
            transform: translateY(-2px);
        }

        @media (max-width: 500px) {
            .welcome-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="welcome-container">
    <div class="logo-box">
        <img src="logo (2).png" alt="Sayurbowl Logo">
    </div>
    <h1>Selamat Datang!</h1>
    <p>Silakan masuk ke akun Anda untuk melanjutkan atau buat akun baru jika Anda belum memilikinya.</p>
    <div class="link-box">
        <a href="login.php" class="btn btn-login"><i class="fas fa-sign-in-alt"></i> Masuk</a>
        <a href="register.php" class="btn btn-register"><i class="fas fa-user-plus"></i> Buat Akun Baru</a>
    </div>
</div>

</body>
</html>
