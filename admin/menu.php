<?php $menuAktif = $menuAktif ?? ''; ?>
<aside class="admin-sidebar" aria-label="Navigasi Admin">
    <div class="sidebar-heading">Menu Admin</div>
    <nav class="submenu">
        <a href="index.php" class="<?= $menuAktif === 'dashboard' ? 'aktif' : '' ?>">
            <i data-lucide="layout-dashboard" class="icon-sm"></i> Dashboard
        </a>
        <a href="gejala.php" class="<?= $menuAktif === 'gejala' ? 'aktif' : '' ?>">
            <i data-lucide="list-checks" class="icon-sm"></i> Data Gejala
        </a>
        <a href="gangguan.php" class="<?= $menuAktif === 'gangguan' ? 'aktif' : '' ?>">
            <i data-lucide="alert-triangle" class="icon-sm"></i> Data Gangguan
        </a>
        <a href="basis.php" class="<?= $menuAktif === 'basis' ? 'aktif' : '' ?>">
            <i data-lucide="git-branch" class="icon-sm"></i> Basis Pengetahuan
        </a>
        <a href="riwayat.php" class="<?= $menuAktif === 'riwayat' ? 'aktif' : '' ?>">
            <i data-lucide="history" class="icon-sm"></i> Riwayat Diagnosa
        </a>
    </nav>
    <div class="sidebar-divider"></div>
    <nav class="submenu">
        <a href="<?= BASE_URL ?>index.php">
            <i data-lucide="external-link" class="icon-sm"></i> Situs Publik
        </a>
    </nav>
</aside>
<main class="admin-content">
