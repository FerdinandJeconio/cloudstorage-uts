
<?php

require_once __DIR__ . '/config/config.php';

// Memeriksa login
if (!isset($_SESSION['access_token'])) {
    header("Location: index.php");
    exit;
}

// Memeriksa ID file
$fileId = $_GET['id'] ?? '';

if (empty($fileId)) {
    die("ID file tidak ditemukan.");
}

// Memperbarui token jika kedaluwarsa
if ($client->isAccessTokenExpired()) {

    $refreshToken = $_SESSION['access_token']['refresh_token'] ?? null;

    if (!$refreshToken) {
        unset($_SESSION['access_token']);
        header("Location: index.php");
        exit;
    }

    $newToken = $client->fetchAccessTokenWithRefreshToken($refreshToken);

    if (isset($newToken['error'])) {
        die("Token Google gagal diperbarui.");
    }

    $_SESSION['access_token'] = array_merge(
        $_SESSION['access_token'],
        $newToken
    );

    $client->setAccessToken($_SESSION['access_token']);
}

try {

    // Mengambil informasi file
    $file = $driveService->files->get($fileId, [
        'fields' => 'id,name,mimeType'
    ]);

    // Mengambil isi file
    /** @var \Psr\Http\Message\ResponseInterface $response */
$response = $driveService->files->get(
    $fileId,
    ['alt' => 'media']
);

$content = $response->getBody()->getContents();

    // Mengirim file ke browser
    header('Content-Type: ' . $file->getMimeType());

    header(
        'Content-Disposition: attachment; filename="' .
        str_replace(['"', "\r", "\n"], '', $file->getName()) . '"'
    );

    header('Content-Length: ' . strlen($content));

    echo $content;
    exit;

} catch (Exception $e) {

    die("Download gagal: " .
        htmlspecialchars($e->getMessage()));

}

?>
