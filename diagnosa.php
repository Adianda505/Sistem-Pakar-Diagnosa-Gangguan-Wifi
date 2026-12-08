<?php
require 'config/koneksi.php';
require 'includes/certainty_factor.php';
$judulHalaman = 'Diagnosa';
$halamanAktif = 'diagnosa';

$gejala = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala");
$pilihan = pilihanKeyakinan();
$pesan = $_GET['pesan'] ?? '';

include 'includes/header.php';
?>
<div class="page-header">
    <div>
        <h1>Form Diagnosa Gangguan WiFi</h1>
        <p>Pilih tingkat keyakinan Anda untuk setiap gejala. Biarkan "Tidak" untuk gejala yang tidak dialami.</p>
    </div>
</div>

<section class="kartu">
    <?php if ($pesan === 'kosong'): ?>
        <div class="alert alert-peringatan">
            <i data-lucide="alert-circle" class="icon-sm"></i>
            <span>Silakan isi nama dan pilih minimal satu gejala yang dialami.</span>
        </div>
    <?php endif; ?>

    <form action="hasil.php" method="post">
        <label class="field" style="max-width: 380px;">
            <span>Nama Pengguna</span>
            <input type="text" name="nama_user" maxlength="100" required placeholder="Contoh: Budi">
        </label>

        <div class="tabel-scroll">
            <table class="tabel tabel-form">
                <thead>
                    <tr>
                        <th style="width: 80px;">Kode</th>
                        <th>Gejala</th>
                        <th>Tingkat Keyakinan</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($g = mysqli_fetch_assoc($gejala)): ?>
                    <tr>
                        <td><span class="kode"><?= e($g['kode_gejala']) ?></span></td>
                        <td><?= e($g['nama_gejala']) ?></td>
                        <td>
                            <div class="pilihan-keyakinan" role="radiogroup" aria-label="Tingkat keyakinan untuk <?= e($g['nama_gejala']) ?>">
                                <?php foreach ($pilihan as $nilai => $label): ?>
                                    <label class="opsi-radio">
                                        <input type="radio"
                                               name="jawaban[<?= e($g['kode_gejala']) ?>]"
                                               value="<?= e($nilai) ?>"
                                               <?= (string) $nilai === '0' ? 'checked' : '' ?>>
                                        <span><?= e($label) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="aksi">
            <button type="reset" class="btn btn-garis">
                <i data-lucide="rotate-ccw" class="icon-sm"></i> Reset
            </button>
            <button type="submit" class="btn btn-utama">
                <i data-lucide="check-circle" class="icon-sm"></i> Proses Diagnosa
            </button>
        </div>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
