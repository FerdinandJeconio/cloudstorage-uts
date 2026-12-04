
<?php
require_once __DIR__ . '/config/config.php';

// Periksa login
if (!isset($_SESSION['access_token'])) {
    header('Location: index.php');
    exit;
}

// Perbarui token jika diperlukan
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
        unset($_SESSION['access_token']);
        header('Location: index.php');
        exit;
    }

    if (empty($tokenBaru['refresh_token'])) {
        $tokenBaru['refresh_token'] = $refreshToken;
    }

    $_SESSION['access_token'] = $tokenBaru;
    $client->setAccessToken($tokenBaru);
}

// Token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$currentPage = 'upload';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Upload File | CloudStorage UTS</title>

    <link rel="stylesheet" href="css/style.css?v=4">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="app">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="breadcrumb">WORKSPACE / FILE MANAGEMENT</div>
                <h1>Upload File</h1>
                <p>Unggah dokumen dari komputer ke Google Drive.</p>
            </div>

            <div class="user-chip">
                <span><i class="fa-solid fa-user"></i></span>
                <div>
                    <b>Pengguna</b>
                    <small>Akun Google Drive</small>
                </div>
            </div>
        </header>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert <?= ($_GET['jenis'] ?? '') === 'success' ? 'success' : 'error' ?>">
                <i class="fa-solid fa-circle-info"></i>
                <?= htmlspecialchars($_GET['pesan'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <section class="card">

            <div class="card-heading">
                <div>
                    <div class="eyebrow">FILE MANAGEMENT</div>
                    <h2>Upload Dokumen</h2>
                    <p>Tambahkan file baru ke penyimpanan cloud Anda.</p>
                </div>

                <span class="heading-icon">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </span>
            </div>

            <form class="upload-zone"
                  action="upload.php"
                  method="POST"
                  enctype="multipart/form-data">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="upload-icon">
                    <i class="fa-solid fa-file-arrow-up"></i>
                </div>

                <h3>Pilih dokumen untuk diupload</h3>

                <p>Pilih file dari komputer Anda untuk disimpan ke Google Drive.</p>

                <label for="file-input" class="choose">
                    <i class="fa-solid fa-folder-open"></i>
                    Pilih File
                </label>

                <input
                    type="file"
                    name="file"
                    id="file-input"
                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.txt"
                    required
                >

                <div class="file-name" id="file-name">
                    Belum ada file dipilih
                </div>

                <button type="submit" class="primary-btn">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    Upload File
                </button>

                <div class="format-info">
                    PDF, JPG, JPEG, PNG, DOC, DOCX, XLS, XLSX, TXT
                    <span>•</span>
                    Maksimal 10 MB
                </div>

            </form>

        </section>

        <footer class="footer">
            © <?= date('Y') ?> <b>CloudStorage UTS</b>
            <span>Powered by Google Drive API</span>
        </footer>

    </main>

</div>

<script>
document.getElementById('file-input').addEventListener('change', function () {
    const nama = this.files.length
        ? this.files[0].name
        : 'Belum ada file dipilih';

    document.getElementById('file-name').textContent = nama;
});
</script>

</body>
</html>
