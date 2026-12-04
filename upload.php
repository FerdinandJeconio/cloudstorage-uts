
<?php
require_once __DIR__ . '/config/config.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['access_token'])) {
    header('Location: index.php');
    exit;
}

// Pastikan metode pengiriman POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload-page.php');
    exit;
}

// Fungsi untuk kembali dengan pesan
function kembali($pesan, $jenis = 'error') {
    header('Location: upload-page.php?jenis=' . urlencode($jenis) .
           '&pesan=' . urlencode($pesan));
    exit;
}

// Validasi CSRF
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    kembali('Permintaan tidak valid. Silakan coba kembali.');
}

// Validasi file
if (!isset($_FILES['file'])) {
    kembali('Silakan pilih file terlebih dahulu.');
}

$file = $_FILES['file'];

// Periksa error upload PHP
if ($file['error'] !== UPLOAD_ERR_OK) {
    $pesanError = [
        UPLOAD_ERR_INI_SIZE => 'Ukuran file melebihi batas server.',
        UPLOAD_ERR_FORM_SIZE => 'Ukuran file terlalu besar.',
        UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian.',
        UPLOAD_ERR_NO_FILE => 'Anda belum memilih file.',
        UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara tidak ditemukan.',
        UPLOAD_ERR_CANT_WRITE => 'File gagal disimpan oleh server.',
        UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh konfigurasi server.'
    ];

    kembali($pesanError[$file['error']] ?? 'Terjadi kesalahan saat upload.');
}

// Validasi nama dan ukuran
$namaFile = basename($file['name']);
$ukuranFile = (int) $file['size'];
$lokasiFile = $file['tmp_name'];

if ($ukuranFile <= 0) {
    kembali('File kosong atau tidak valid.');
}

if ($ukuranFile > 10 * 1024 * 1024) {
    kembali('Ukuran file maksimal adalah 10 MB.');
}

// Validasi ekstensi
$ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

$ekstensiDiizinkan = [
    'pdf',
    'jpg',
    'jpeg',
    'png',
    'doc',
    'docx',
    'xls',
    'xlsx',
    'txt'
];

if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
    kembali('Format file tidak didukung.');
}

if (!is_uploaded_file($lokasiFile)) {
    kembali('File upload tidak valid.');
}

// Periksa koneksi dan token Google Drive
try {

    if ($client->isAccessTokenExpired()) {

        $refreshToken = $client->getRefreshToken();

        if (!$refreshToken && isset($_SESSION['access_token']['refresh_token'])) {
            $refreshToken = $_SESSION['access_token']['refresh_token'];
        }

        if (!$refreshToken) {
            unset($_SESSION['access_token']);
            header('Location: index.php');
            exit;
        }

        $client->fetchAccessTokenWithRefreshToken($refreshToken);

        $tokenBaru = $client->getAccessToken();

        if (isset($tokenBaru['error'])) {
            throw new Exception('Token Google perlu diperbarui. Silakan login kembali.');
        }

        // Pertahankan refresh token lama jika respons tidak menyertakannya
        if (empty($tokenBaru['refresh_token'])) {
            $tokenBaru['refresh_token'] = $refreshToken;
        }

        $_SESSION['access_token'] = $tokenBaru;
        $client->setAccessToken($tokenBaru);
    }

    // Ambil MIME type file
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $lokasiFile);
    finfo_close($finfo);

    if (!$mimeType) {
        $mimeType = 'application/octet-stream';
    }

    // Siapkan metadata Google Drive
    $fileMetadata = new Google\Service\Drive\DriveFile([
        'name' => $namaFile
    ]);

    // Baca isi file
    $isiFile = file_get_contents($lokasiFile);

    if ($isiFile === false) {
        throw new Exception('File gagal dibaca.');
    }

    // Upload file ke Google Drive
    $uploadedFile = $driveService->files->create(
        $fileMetadata,
        [
            'data' => $isiFile,
            'mimeType' => $mimeType,
            'uploadType' => 'multipart',
            'fields' => 'id,name'
        ]
    );

    if (!$uploadedFile || !$uploadedFile->getId()) {
        throw new Exception('Google Drive gagal menyimpan file.');
    }

    kembali('File berhasil diupload ke Google Drive!', 'success');

} catch (Throwable $e) {

    error_log('Upload Google Drive: ' . $e->getMessage());

    kembali('Upload gagal: ' . $e->getMessage());
}
