<?php

// Sembunyikan error di production (jangan bocorkan detail ke pengunjung)
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Deteksi HTTPS (termasuk di belakang proxy/hosting)
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['SERVER_PORT'] ?? '') == 443);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure'   => $isHttps,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Memanggil library Google API
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Membuat Google Client
$client = new Google\Client();

// Mencari lokasi file kredensial (urutan prioritas)
$kandidatCredentials = array_filter([
    getenv('GOOGLE_CREDENTIALS_PATH') ?: null,
    dirname(__DIR__) . '/private/credentials.json',
    dirname(__DIR__, 2) . '/secret/credentials.json',
    __DIR__ . '/credentials.json',
    'C:/CloudStorageUTS-Secret/credentials.json',
]);

$credentialsPath = null;
foreach ($kandidatCredentials as $path) {
    if (is_file($path)) {
        $credentialsPath = $path;
        break;
    }
}

if ($credentialsPath === null) {
    error_log('credentials.json tidak ditemukan');
    http_response_code(500);
    die('Konfigurasi server belum lengkap (credentials.json tidak ditemukan).');
}

$client->setAuthConfig($credentialsPath);

// Izin Google Drive
$client->addScope(Google\Service\Drive::DRIVE_FILE);

// Redirect URI otomatis mengikuti domain tempat aplikasi berjalan
$redirectUri = getenv('GOOGLE_REDIRECT_URI');
if (!$redirectUri) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $redirectUri = ($isHttps ? 'https://' : 'http://') . $host . $basePath . '/oauth2callback.php';
}
$client->setRedirectUri($redirectUri);

// Akses offline
$client->setAccessType('offline');
$client->setPrompt('consent');

// Menggunakan token jika tersedia
if (isset($_SESSION['access_token'])) {
    $client->setAccessToken($_SESSION['access_token']);
}

// Membuat layanan Google Drive
$driveService = new Google\Service\Drive($client);
