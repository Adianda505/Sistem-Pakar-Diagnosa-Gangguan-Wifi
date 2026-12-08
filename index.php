<?php
require 'config/koneksi.php';
$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';

$jmlGejala   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM gejala"))[0];
$jmlGangguan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM gangguan"))[0];
$jmlAturan   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM basis_pengetahuan"))[0];

include 'includes/header.php';
?>
<section class="hero">
    <div>
        <div class="eyebrow">
            <i data-lucide="cpu" class="icon-sm"></i>
            <span>Sistem Pakar &middot; Certainty Factor</span>
        </div>
        <h1>Diagnosis gangguan jaringan WiFi secara terukur dan cepat.</h1>
        <p class="lead">Pilih gejala yang Anda alami beserta tingkat keyakinannya. Sistem akan menghitung probabilitas gangguan berdasarkan basis pengetahuan pakar dan menampilkan langkah penanganannya.</p>
        <div class="hero-actions">
            <a href="diagnosa.php" class="btn btn-utama">
                <i data-lucide="play" class="icon-sm"></i> Mulai Diagnosa
            </a>
            <a href="informasi.php" class="btn btn-garis">
                <i data-lucide="book-open" class="icon-sm"></i> Lihat Daftar Gangguan
            </a>
        </div>
    </div>

    <div class="hero-panel">
        <div class="hero-panel-title">Ringkasan Basis Pengetahuan</div>
        <div class="spec-list">
            <div class="spec-item">
                <span><i data-lucide="list-checks" class="icon-sm"></i> Total Gejala</span>
                <strong><?= $jmlGejala ?></strong>
            </div>
            <div class="spec-item">
                <span><i data-lucide="alert-triangle" class="icon-sm"></i> Jenis Gangguan</span>
                <strong><?= $jmlGangguan ?></strong>
            </div>
            <div class="spec-item">
                <span><i data-lucide="git-branch" class="icon-sm"></i> Relasi Aturan CF</span>
                <strong><?= $jmlAturan ?></strong>
            </div>
        </div>
    </div>
</section>

<section class="kartu">
    <div class="kartu-header">
        <h2>Alur Diagnosa</h2>
        <span class="muted teks-kecil">3 langkah sederhana</span>
    </div>
    <div class="langkah-grid">
        <div class="langkah-item">
            <div class="langkah-no">01</div>
            <h3>Isi Identitas &amp; Gejala</h3>
            <p>Masukkan nama Anda dan tentukan tingkat keyakinan pada setiap gejala yang muncul.</p>
        </div>
        <div class="langkah-item">
            <div class="langkah-no">02</div>
            <h3>Kalkulasi Certainty Factor</h3>
            <p>Sistem mengombinasikan nilai keyakinan pengguna dengan bobot pakar pada basis pengetahuan.</p>
        </div>
        <div class="langkah-item">
            <div class="langkah-no">03</div>
            <h3>Hasil &amp; Solusi</h3>
            <p>Lihat gangguan dengan kemungkinan tertinggi, rincian perhitungan, serta panduan perbaikan.</p>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
