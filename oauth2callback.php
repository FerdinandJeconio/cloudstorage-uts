
<?php
require_once __DIR__ . '/config/config.php';

// Periksa apakah Google mengirim authorization code
if (!isset($_GET['code'])) {
    header('Location: index.php?error=login_gagal');
    exit;
}

try {
    // Tukarkan authorization code dengan access token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    // Periksa apakah terjadi error
    if (isset($token['error'])) {
        throw new Exception(
            $token['error_description'] ?? $token['error']
        );
    }

    // Simpan token ke session
    $_SESSION['access_token'] = $token;

    // Pasang token ke Google Client
    $client->setAccessToken($token);

    // Masuk ke dashboard
    header('Location: dashboard.php');
    exit;

} catch (Throwable $e) {
    error_log('Google OAuth Error: ' . $e->getMessage());

    header('Location: index.php?error=oauth');
    exit;
}
