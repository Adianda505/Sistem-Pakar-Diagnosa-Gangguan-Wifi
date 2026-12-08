<?php
require 'config/koneksi.php';
require 'includes/certainty_factor.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: diagnosa.php');
    exit;
}

$namaUser = trim($_POST['nama_user'] ?? '');
$input    = $_POST['jawaban'] ?? [];
$pilihan  = pilihanKeyakinan();

// Data gejala & gangguan untuk validasi dan label
$mapGejala = [];
$q = mysqli_query($conn, "SELECT kode_gejala, nama_gejala FROM gejala ORDER BY kode_gejala");
while ($r = mysqli_fetch_assoc($q)) {
    $mapGejala[$r['kode_gejala']] = $r['nama_gejala'];
}
$mapGangguan = [];
$q = mysqli_query($conn, "SELECT * FROM gangguan");
while ($r = mysqli_fetch_assoc($q)) {
    $mapGangguan[$r['kode_gangguan']] = $r;
}

// Ambil jawaban yang valid (kode gejala ada & nilai termasuk pilihan)
$jawaban = [];
if (is_array($input)) {
    foreach ($input as $kode => $nilai) {
        if (isset($mapGejala[$kode]) && array_key_exists((string) $nilai, $pilihan) && (float) $nilai > 0) {
            $jawaban[$kode] = (float) $nilai;
        }
    }
}
ksort($jawaban);

if ($namaUser === '' || empty($jawaban)) {
    header('Location: diagnosa.php?pesan=kosong');
    exit;
}

// Proses Certainty Factor
$hasil = certaintyFactor(ambilBasisPengetahuan($conn), $jawaban);
$teratas = $hasil[0] ?? null;

// Simpan riwayat
$teksGejala = implode(', ', array_map(
    fn($k, $v) => $k . ' (' . $pilihan[(string) $v] . ')',
    array_keys($jawaban), $jawaban
));
$teksHasil = $teratas ? $teratas['gangguan'] . ' - ' . $mapGangguan[$teratas['gangguan']]['nama_gangguan'] : 'Tidak teridentifikasi';
$nilaiCf = $teratas ? $teratas['cf'] : 0;
$stmt = mysqli_prepare($conn, "INSERT INTO riwayat (nama_user, gejala_dipilih, hasil, nilai_cf) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'sssd', $namaUser, $teksGejala, $teksHasil, $nilaiCf);
mysqli_stmt_execute($stmt);

function persen($cf)
{
    return number_format($cf * 100, 2, ',', '.') . '%';
}

$judulHalaman = 'Hasil Diagnosa';
$halamanAktif = 'diagnosa';
include 'includes/header.php';
?>
<div class="page-header">
    <div>
        <h1>Hasil Diagnosa</h1>
        <p>Pengguna: <strong><?= e($namaUser) ?></strong> &middot; <?= date('d-m-Y H:i') ?> WIB</p>
    </div>
    <div class="aksi" style="margin-top: 0;">
        <a href="diagnosa.php" class="btn btn-garis">
            <i data-lucide="rotate-ccw" class="icon-sm"></i> Diagnosa Ulang
        </a>
        <button type="button" onclick="window.print()" class="btn btn-utama">
            <i data-lucide="printer" class="icon-sm"></i> Cetak Hasil
        </button>
    </div>
</div>

<?php if ($teratas): $p = $mapGangguan[$teratas['gangguan']]; ?>
    <section class="kartu hasil-utama">
        <div class="eyebrow">
            <span class="kode"><?= e($p['kode_gangguan']) ?></span>
            <span>Kemungkinan Terbesar</span>
        </div>
        <div class="hasil-judul">
            <h2><?= e($p['nama_gangguan']) ?></h2>
            <span class="angka-cf"><?= persen($teratas['cf']) ?></span>
        </div>
        <p class="text-secondary"><?= e($p['keterangan']) ?></p>
        <div class="solusi">
            <h3><i data-lucide="wrench" class="icon-sm"></i> Rekomendasi Penanganan</h3>
            <p><?= e($p['solusi']) ?></p>
        </div>
    </section>

    <section class="kartu">
        <div class="kartu-header">
            <h3>Gejala yang Dialami</h3>
            <span class="muted teks-kecil"><?= count($jawaban) ?> gejala dipilih</span>
        </div>
        <ul class="chip-list">
            <?php foreach ($jawaban as $kode => $nilai): ?>
                <li>
                    <span class="chip-gejala">
                        <span class="kode"><?= e($kode) ?></span>
                        <span><?= e($mapGejala[$kode]) ?></span>
                    </span>
                    <span class="tag"><?= e($pilihan[(string) $nilai]) ?> (<?= $nilai ?>)</span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="kartu">
        <div class="kartu-header">
            <h3>Peringkat Kemungkinan Gangguan</h3>
        </div>
        <div class="peringkat">
            <?php foreach ($hasil as $i => $h): ?>
                <div class="baris-peringkat">
                    <span class="no"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="nama"><span class="kode"><?= e($h['gangguan']) ?></span> <?= e($mapGangguan[$h['gangguan']]['nama_gangguan']) ?></span>
                    <span class="bar"><span style="width: <?= round($h['cf'] * 100, 2) ?>%"></span></span>
                    <span class="nilai"><?= persen($h['cf']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="kartu">
        <div class="kartu-header">
            <h3>Detail Perhitungan Certainty Factor</h3>
        </div>
        <p class="muted teks-kecil" style="margin-bottom: 14px;">
            Rumus: <span class="mono">CF[H,E] = CF pakar &times; CF user</span> dan <span class="mono">CF kombinasi = CF lama + CF[H,E] &times; (1 &minus; CF lama)</span>.
        </p>
        <?php foreach ($hasil as $h): ?>
            <details class="rincian">
                <summary><?= e($h['gangguan']) ?> &ndash; <?= e($mapGangguan[$h['gangguan']]['nama_gangguan']) ?> (<?= persen($h['cf']) ?>)</summary>
                <div class="tabel-scroll">
                    <table class="tabel">
                        <thead>
                            <tr>
                                <th>Gejala</th>
                                <th>CF Pakar</th>
                                <th>CF User</th>
                                <th>CF[H,E]</th>
                                <th>Perhitungan Kombinasi</th>
                                <th>CF Kombinasi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($h['langkah'] as $l): ?>
                            <tr>
                                <td><span class="kode"><?= e($l['gejala']) ?></span></td>
                                <td class="mono"><?= $l['cf_pakar'] ?></td>
                                <td class="mono"><?= $l['cf_user'] ?></td>
                                <td class="mono"><?= round($l['cf_he'], 4) ?></td>
                                <td class="mono teks-kecil"><?= $l['cf_lama'] === null ? '&ndash;' : round($l['cf_lama'], 4) . ' + ' . round($l['cf_he'], 4) . ' &times; (1 &minus; ' . round($l['cf_lama'], 4) . ')' ?></td>
                                <td class="mono"><strong><?= round($l['cf_kombinasi'], 4) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </details>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="kartu">
        <div class="alert alert-peringatan">
            <i data-lucide="alert-triangle" class="icon-sm"></i>
            <span>Gejala yang dipilih tidak terkait dengan gangguan mana pun di basis pengetahuan. Silakan periksa kembali gejala atau hubungi teknisi.</span>
        </div>
        <div class="kartu-header" style="margin-top: 16px;">
            <h3>Gejala yang Dipilih</h3>
        </div>
        <ul class="chip-list">
            <?php foreach ($jawaban as $kode => $nilai): ?>
                <li>
                    <span class="chip-gejala">
                        <span class="kode"><?= e($kode) ?></span>
                        <span><?= e($mapGejala[$kode]) ?></span>
                    </span>
                    <span class="tag"><?= e($pilihan[(string) $nilai]) ?> (<?= $nilai ?>)</span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
