
<?php
require_once __DIR__ . '/config/config.php';

// Pastikan pengguna sudah login ke Google
if (!isset($_SESSION['access_token'])) {
    header('Location: index.php');
    exit;
}

// Hanya menerima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: files.php');
    exit;
}

// Validasi CSRF
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    header('Location: files.php?jenis=error&pesan=' .
        urlencode('Permintaan tidak valid. Silakan coba lagi.'));
    exit;
}

// Validasi ID file
$fileId = $_POST['id'] ?? '';

if (empty($fileId)) {
    header('Location: files.php?jenis=error&pesan=' .
        urlencode('ID file tidak ditemukan.'));
    exit;
}

try {
    // Periksa dan perbarui token jika sudah kedaluwarsa
    if ($client->isAccessTokenExpired()) {
        $refreshToken = $client->getRefreshToken();

        if (!$refreshToken && isset($_SESSION['access_token']['refresh_token'])) {
            $refreshToken = $_SESSION['access_token']['refresh_token'];
        }

        if (!$refreshToken) {
            throw new Exception('Token Google telah kedaluwarsa. Silakan login kembali.');
        }

        $client->fetchAccessTokenWithRefreshToken($refreshToken);

        $_SESSION['access_token'] = $client->getAccessToken();
    }

    // Hapus file dari Google Drive
    $driveService->files->delete($fileId);

    header('Location: files.php?jenis=success&pesan=' .
        urlencode('File berhasil dihapus dari Google Drive.'));
    exit;

} catch (Throwable $e) {
    header('Location: files.php?jenis=error&pesan=' .
        urlencode('Gagal menghapus file: ' . $e->getMessage()));
    exit;
}
