
<?php
$currentPage = $currentPage ?? 'dashboard';
?>

<aside class="sidebar">
    <a href="dashboard.php" class="brand">
        <span class="brand-logo">
            <i class="fa-solid fa-cloud"></i>
        </span>
        <span>
            <b>CloudStorage</b>
            <small>UTS PROJECT</small>
        </span>
    </a>

    <div class="nav-caption">WORKSPACE</div>

    <nav>
        <a class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>"
           href="dashboard.php">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <a class="nav-item <?= $currentPage === 'upload' ? 'active' : '' ?>"
           href="upload-page.php">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            Upload File
        </a>

        <a class="nav-item <?= $currentPage === 'files' ? 'active' : '' ?>"
           href="files.php">
            <i class="fa-solid fa-folder-open"></i>
            Semua File
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="drive-status">
            <span class="drive-symbol">
                <i class="fa-brands fa-google-drive"></i>
            </span>
            <span>
                <b>Google Drive</b>
                <small><i></i> Terhubung</small>
            </span>
        </div>

        <a href="logout.php" class="logout">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar dari akun
        </a>
    </div>
</aside>
