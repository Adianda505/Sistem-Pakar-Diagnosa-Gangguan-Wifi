<?php
require 'cek_login.php';
$judulHalaman = 'Riwayat Diagnosa';
$menuAktif = 'riwayat';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    cekToken();
    $id = (int) ($_POST['id_riwayat'] ?? 0);
    $stmt = mysqli_prepare($conn, "DELETE FROM riwayat WHERE id_riwayat = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header('Location: riwayat.php');
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM riwayat ORDER BY tanggal DESC");

include __DIR__ . '/../includes/header.php';
include 'menu.php';
?>
<div class="page-header">
    <div>
        <h1>Riwayat Diagnosa</h1>
        <p>Log hasil konsultasi pengguna yang tersimpan di sistem.</p>
    </div>
</div>

<section class="kartu">
    <div class="kartu-header">
        <h3>Daftar Riwayat</h3>
        <span class="muted teks-kecil"><?= mysqli_num_rows($data) ?> catatan</span>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Gejala (Keyakinan)</th>
                    <th>Hasil</th>
                    <th>CF</th>
                    <th class="kolom-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) === 0): ?>
                <tr><td colspan="6" class="muted">Belum ada data diagnosa.</td></tr>
            <?php endif; ?>
            <?php while ($r = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td class="mono teks-kecil" style="white-space: nowrap;"><?= e(date('d-m-Y H:i', strtotime($r['tanggal']))) ?></td>
                    <td><strong><?= e($r['nama_user']) ?></strong></td>
                    <td class="teks-kecil text-secondary"><?= e($r['gejala_dipilih']) ?></td>
                    <td><?= e($r['hasil']) ?></td>
                    <td class="mono"><strong><?= number_format($r['nilai_cf'] * 100, 2, ',', '.') ?>%</strong></td>
                    <td class="kolom-aksi">
                        <form method="post" class="inline" onsubmit="return confirm('Hapus riwayat ini?')">
                            <?= inputToken() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id_riwayat" value="<?= (int) $r['id_riwayat'] ?>">
                            <button type="submit" class="btn btn-kecil btn-bahaya">
                                <i data-lucide="trash-2" class="icon-sm"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
