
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
        'orderBy' => 'createdTime desc',
        'fields' => 'files(id,name,mimeType,size,createdTime)'
    ]);

    $files = $result->getFiles();

} catch (Throwable $e) {
    $files = [];
    $error = $e->getMessage();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function eFile($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function sizeFile($bytes) {
    if (!$bytes) return '—';

    $units = ['B', 'KB', 'MB', 'GB'];
    $i = min((int) floor(log($bytes, 1024)), 3);

    return number_format($bytes / (1024 ** $i), 2) . ' ' . $units[$i];
}

function iconFile($mime) {
    if (strpos($mime, 'pdf') !== false) return 'fa-file-pdf pdf';
    if (strpos($mime, 'image') !== false) return 'fa-file-image image';
    if (strpos($mime, 'word') !== false || strpos($mime, 'document') !== false) return 'fa-file-word word';
    if (strpos($mime, 'sheet') !== false || strpos($mime, 'excel') !== false) return 'fa-file-excel excel';

    return 'fa-file-lines';
}

$currentPage = 'files';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua File | CloudStorage UTS</title>
    <link rel="stylesheet" href="css/style.css?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="app">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="breadcrumb">WORKSPACE / STORAGE</div>
                <h1>Semua File</h1>
                <p>Lihat dan kelola seluruh file yang tersimpan di Google Drive.</p>
            </div>

            <a href="upload-page.php" class="primary-btn">
                <i class="fa-solid fa-plus"></i>
                Upload File
            </a>
        </header>

        <?php if (isset($error)): ?>
            <div class="alert error">
                Gagal memuat file: <?= eFile($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_GET['status'])): ?>
            <div class="alert success">
                <i class="fa-solid fa-circle-check"></i>
                <?= eFile($_GET['status']) ?>
            </div>
        <?php endif; ?>

        <section class="card">

            <div class="card-heading">
                <div>
                    <div class="eyebrow">YOUR CLOUD STORAGE</div>
                    <h2>Daftar File</h2>
                    <p>File yang tersimpan pada Google Drive Anda.</p>
                </div>

                <span class="count"><?= count($files) ?> FILE</span>
            </div>

            <?php if ($files): ?>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NAMA FILE</th>
                                <th>FORMAT</th>
                                <th>UKURAN</th>
                                <th>TANGGAL DITAMBAHKAN</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($files as $file):
                            $name = $file->getName();
                            $extension = strtoupper(pathinfo($name, PATHINFO_EXTENSION) ?: 'FILE');
                            $mime = $file->getMimeType() ?? '';
                        ?>
                            <tr>
                                <td>
                                    <div class="file-info">
                                        <span class="file-icon">
                                            <i class="fa-solid <?= eFile(iconFile($mime)) ?>"></i>
                                        </span>

                                        <span>
                                            <b><?= eFile($name) ?></b>
                                            <small>Google Drive</small>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="format-tag"><?= eFile($extension) ?></span>
                                </td>

                                <td><?= eFile(sizeFile((int) $file->getSize())) ?></td>

                                <td>
                                    <?= $file->getCreatedTime()
                                        ? eFile(date('d M Y', strtotime($file->getCreatedTime())))
                                        : '—' ?>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a class="download"
                                           href="download.php?id=<?= rawurlencode($file->getId()) ?>"
                                           title="Download">
                                            <i class="fa-solid fa-download"></i>
                                        </a>

                                        <form action="delete.php"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus file ini?')">

                                            <input type="hidden" name="csrf_token"
                                                   value="<?= eFile($_SESSION['csrf_token']) ?>">

                                            <input type="hidden" name="id"
                                                   value="<?= eFile($file->getId()) ?>">

                                            <button class="delete" type="submit" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="empty">
                    <i class="fa-regular fa-folder-open"></i>
                    <b>Belum ada file</b>
                    <p>Silakan upload dokumen terlebih dahulu.</p>
                    <br>
                    <a href="upload-page.php" class="primary-btn">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        Upload File
                    </a>
                </div>

            <?php endif; ?>

        </section>

        <footer class="footer">
            © <?= date('Y') ?> <b>CloudStorage UTS</b>
            <span>Powered by Google Drive API</span>
        </footer>

    </main>
</div>

</body>
</html>
