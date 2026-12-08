<?php
require 'config/koneksi.php';
$judulHalaman = 'Informasi Gangguan';
$halamanAktif = 'informasi';
$data = mysqli_query($conn, "SELECT * FROM gangguan ORDER BY kode_gangguan");
include 'includes/header.php';
?>
<div class="page-header">
    <div>
        <h1>Informasi Gangguan Jaringan WiFi</h1>
        <p>Daftar jenis gangguan yang dapat didiagnosis oleh sistem beserta langkah penanganannya.</p>
    </div>
    <a href="diagnosa.php" class="btn btn-utama">
        <i data-lucide="activity" class="icon-sm"></i> Mulai Diagnosa
    </a>
</div>

<div class="grid-info">
    <?php while ($p = mysqli_fetch_assoc($data)): ?>
        <article class="kartu">
            <div style="margin-bottom: 8px;">
                <span class="kode"><?= e($p['kode_gangguan']) ?></span>
            </div>
            <h3><?= e($p['nama_gangguan']) ?></h3>
            <p class="info-desc"><?= e($p['keterangan']) ?></p>
            <div class="solusi-kecil">
                <strong>Solusi Penanganan</strong>
                <?= e($p['solusi']) ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>
<?php include 'includes/footer.php'; ?>
