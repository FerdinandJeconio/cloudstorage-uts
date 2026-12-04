
<?php
require_once __DIR__ . '/config/config.php';

if (!isset($_SESSION['access_token'])) {
    header('Location: index.php');
    exit;
}

try {
    if ($client->isAccessTokenExpired()) {
        $refresh = $client->getRefreshToken();

        if (!$refresh) {
            unset($_SESSION['access_token']);
            header('Location: index.php');
            exit;
        }

        $client->fetchAccessTokenWithRefreshToken($refresh);
        $_SESSION['access_token'] = $client->getAccessToken();
    }

    $result = $driveService->files->listFiles([
        'q' => 'trashed=false',
        'pageSize' => 100,
        'fields' => 'files(id,name,size)'
    ]);

    $files = $result->getFiles();

} catch (Throwable $e) {
    $files = [];
    $error = $e->getMessage();
}

$totalBytes = 0;
foreach ($files as $file) {
    $totalBytes += (int) $file->getSize();
}

function formatSize($bytes) {
    if ($bytes <= 0) return '0 B';

    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = min((int) floor(log($bytes, 1024)), 4);

    return number_format($bytes / (1024 ** $i), 2) . ' ' . $units[$i];
}

$currentPage = 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | CloudStorage UTS</title>
    <link rel="stylesheet" href="css/style.css?v=5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="app">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="breadcrumb">WORKSPACE / OVERVIEW</div>
                <h1>Dashboard</h1>
                <p>Selamat datang di CloudStorage UTS.</p>
            </div>

            <div class="user-chip">
                <span><i class="fa-solid fa-user"></i></span>
                <div>
                    <b>Pengguna</b>
                    <small>Akun Google Drive</small>
                </div>
            </div>
        </header>

        <?php if (isset($error)): ?>
            <div class="alert error">
                Gagal mengambil data Google Drive: <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <section class="stats">

            <article class="stat-card">
                <div class="stat-head">
                    Total File
                    <span class="stat-icon blue">
                        <i class="fa-solid fa-folder"></i>
                    </span>
                </div>
                <strong><?= count($files) ?></strong>
                <small>Jumlah file tersimpan</small>
            </article>

            <article class="stat-card">
                <div class="stat-head">
                    Total Penyimpanan
                    <span class="stat-icon purple">
                        <i class="fa-solid fa-database"></i>
                    </span>
                </div>
                <strong><?= htmlspecialchars(formatSize($totalBytes)) ?></strong>
                <small>Akumulasi ukuran file</small>
            </article>

            <article class="stat-card">
                <div class="stat-head">
                    Status Layanan
                    <span class="stat-icon green">
                        <i class="fa-solid fa-cloud"></i>
                    </span>
                </div>
                <strong class="online">Online</strong>
                <small>Koneksi Google Drive API</small>
            </article>

        </section>

        <section class="card">
            <div class="card-heading">
                <div>
                    <div class="eyebrow">OVERVIEW</div>
                    <h2>Ringkasan Penyimpanan</h2>
                    <p>Informasi singkat penyimpanan cloud Anda.</p>
                </div>
            </div>

            <div class="overview-content">
                <div class="overview-icon">
                    <i class="fa-brands fa-google-drive"></i>
                </div>
                <div>
                    <h3>Google Drive terhubung</h3>
                    <p>File Anda dikelola melalui layanan Google Drive.</p>
                </div>
            </div>

            <div class="overview-actions">
                <a href="upload-page.php" class="primary-btn">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    Upload File
                </a>

                <a href="files.php" class="secondary-btn">
                    <i class="fa-solid fa-folder-open"></i>
                    Lihat Semua File
                </a>
            </div>
        </section>

        <footer class="footer">
            © <?= date('Y') ?> <b>CloudStorage UTS</b>
            <span>Powered by Google Drive API</span>
        </footer>

    </main>
</div>

</body>
</html>
