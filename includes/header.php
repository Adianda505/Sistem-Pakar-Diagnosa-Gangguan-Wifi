<?php
$judulHalaman = $judulHalaman ?? 'Sistem Pakar Gangguan WiFi';
$halamanAktif = $halamanAktif ?? '';
$isAdmin = isset($_SESSION['admin_id']);
$isAdminShell = ($halamanAktif === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?> &mdash; SP WiFi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<header class="topbar">
    <div class="wrap topbar-inner">
        <a class="brand" href="<?= BASE_URL ?>index.php">
            <span class="brand-mark"><i data-lucide="wifi"></i></span>
            <span>WiFiCare</span>
            <span class="brand-sub">Sistem Pakar Jaringan</span>
        </a>

        <button type="button" class="nav-toggle" aria-label="Buka menu navigasi" aria-expanded="false" onclick="toggleNav(this)">
            <i data-lucide="menu"></i>
        </button>

        <nav class="nav" id="mainNav">
            <a href="<?= BASE_URL ?>index.php" class="<?= $halamanAktif === 'beranda' ? 'aktif' : '' ?>">
                <i data-lucide="home" class="icon-sm"></i> Beranda
            </a>
            <a href="<?= BASE_URL ?>diagnosa.php" class="<?= $halamanAktif === 'diagnosa' ? 'aktif' : '' ?>">
                <i data-lucide="activity" class="icon-sm"></i> Diagnosa
            </a>
            <a href="<?= BASE_URL ?>informasi.php" class="<?= $halamanAktif === 'informasi' ? 'aktif' : '' ?>">
                <i data-lucide="book-open" class="icon-sm"></i> Info Gangguan
            </a>
            <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>admin/index.php" class="<?= $halamanAktif === 'admin' ? 'aktif' : '' ?>">
                    <i data-lucide="layout-dashboard" class="icon-sm"></i> Panel Admin
                </a>
                <a href="<?= BASE_URL ?>admin/logout.php" class="nav-logout">
                    <i data-lucide="log-out" class="icon-sm"></i> Keluar
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>admin/login.php" class="<?= $halamanAktif === 'login' ? 'aktif' : '' ?>">
                    <i data-lucide="shield" class="icon-sm"></i> Login Admin
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php if ($isAdminShell): ?>
<div class="wrap admin-shell">
<?php else: ?>
<main class="wrap konten">
<?php endif; ?>
