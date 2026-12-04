
<?php
require_once __DIR__ . '/config/config.php';

// Jika sudah login, langsung masuk dashboard
if (isset($_SESSION['access_token'])) {
    if (!$client->isAccessTokenExpired()) {
        header('Location: dashboard.php');
        exit;
    }
}

// Buat URL login Google
$loginUrl = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CloudStorageUTS</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 90%;
            max-width: 420px;
            padding: 40px 30px;
            background: white;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .logo {
            font-size: 48px;
            color: #2563eb;
            margin-bottom: 15px;
        }

        h2 {
            color: #1e293b;
            margin-bottom: 10px;
        }

        p {
            color: #64748b;
            line-height: 1.6;
        }

        .google-btn {
            display: block;
            margin-top: 25px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            color: #333;
            text-decoration: none;
            font-weight: bold;
        }

        .google-btn:hover {
            background: #f8fafc;
        }

        .google-btn i {
            margin-right: 10px;
            color: #4285f4;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">
        <i class="fa-brands fa-google-drive"></i>
    </div>

    <h2>CloudStorageUTS</h2>

    <p>
        Selamat datang di aplikasi penyimpanan file berbasis
        Google Drive.
    </p>

    <a href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"
       class="google-btn">
        <i class="fa-brands fa-google"></i>
        Login dengan Google
    </a>

</div>

</body>
</html>
