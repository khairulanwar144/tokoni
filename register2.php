<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun Berhasil Dibuat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #0f75f1ff, #3ce7c8ff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .message-container {
            background-color: rgba(255, 255, 255, 0.3);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            width: 380px;
        }

        h2 {
            color: white;
            margin-bottom: 20px;
        }

        .login-btn {
            background-color: #2ecc71;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.1s ease;
            display: inline-block;
        }

        .login-btn:hover {
            background-color: #27ae60;
        }

        .login-btn:active {
            transform: scale(0.97);
        }
    </style>
</head>
<body>

<div class="message-container">
    <h2>Akun berhasil dibuat! 🎉</h2>
    <a href="login.php" class="login-btn">Login Sekarang</a>
</div>

</body>
</html>
