<?php
require 'cek_login.php';
$judulHalaman = 'Dashboard Admin';
$menuAktif = 'dashboard';

$hitung = function ($tabel) use ($conn) {
    return mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM $tabel"))[0];
};
$terbaru = mysqli_query($conn, "SELECT * FROM riwayat ORDER BY tanggal DESC LIMIT 5");

include __DIR__ . '/../includes/header.php';
include 'menu.php';
?>
<div class="page-header">
    <div>
        <h1>Selamat datang, <?= e($_SESSION['admin_nama']) ?></h1>
        <p>Ringkasan basis pengetahuan sistem pakar dan aktivitas diagnosa terbaru.</p>
    </div>
</div>

<section class="statistik">
    <div class="stat">
        <div class="stat-top">
            <span>Gejala</span>
            <i data-lucide="list-checks" class="icon-sm"></i>
        </div>
        <span class="stat-val"><?= $hitung('gejala') ?></span>
    </div>
    <div class="stat">
        <div class="stat-top">
            <span>Gangguan</span>
            <i data-lucide="alert-triangle" class="icon-sm"></i>
        </div>
        <span class="stat-val"><?= $hitung('gangguan') ?></span>
    </div>
    <div class="stat">
        <div class="stat-top">
            <span>Relasi CF</span>
            <i data-lucide="git-branch" class="icon-sm"></i>
        </div>
        <span class="stat-val"><?= $hitung('basis_pengetahuan') ?></span>
    </div>
    <div class="stat">
        <div class="stat-top">
            <span>Diagnosa</span>
            <i data-lucide="activity" class="icon-sm"></i>
        </div>
        <span class="stat-val"><?= $hitung('riwayat') ?></span>
    </div>
</section>

<section class="kartu">
    <div class="kartu-header">
        <h3>Diagnosa Terbaru</h3>
        <a href="riwayat.php" class="btn btn-kecil btn-garis">
            Lihat Semua <i data-lucide="arrow-right" class="icon-sm"></i>
        </a>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Gejala</th>
                    <th>Hasil</th>
                    <th>CF</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($terbaru) === 0): ?>
                <tr><td colspan="5" class="muted">Belum ada data diagnosa.</td></tr>
            <?php endif; ?>
            <?php while ($r = mysqli_fetch_assoc($terbaru)): ?>
                <tr>
                    <td class="mono teks-kecil" style="white-space: nowrap;"><?= e(date('d-m-Y H:i', strtotime($r['tanggal']))) ?></td>
                    <td><strong><?= e($r['nama_user']) ?></strong></td>
                    <td class="teks-kecil text-secondary"><?= e($r['gejala_dipilih']) ?></td>
                    <td><?= e($r['hasil']) ?></td>
                    <td class="mono"><strong><?= number_format($r['nilai_cf'] * 100, 2, ',', '.') ?>%</strong></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
