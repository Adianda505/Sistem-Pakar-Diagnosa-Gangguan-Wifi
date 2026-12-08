<?php
require 'cek_login.php';
$judulHalaman = 'Data Gangguan';
$menuAktif = 'gangguan';
$pesan = '';
$jenisPesan = 'sukses';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $id     = (int) ($_POST['id_gangguan'] ?? 0);
        $kode   = strtoupper(trim($_POST['kode_gangguan'] ?? ''));
        $nama   = trim($_POST['nama_gangguan'] ?? '');
        $ket    = trim($_POST['keterangan'] ?? '');
        $solusi = trim($_POST['solusi'] ?? '');

        if ($kode === '' || $nama === '') {
            $pesan = 'Kode dan nama gangguan wajib diisi.';
            $jenisPesan = 'bahaya';
        } else {
            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE gangguan SET kode_gangguan = ?, nama_gangguan = ?, keterangan = ?, solusi = ? WHERE id_gangguan = ?");
                mysqli_stmt_bind_param($stmt, 'ssssi', $kode, $nama, $ket, $solusi, $id);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO gangguan (kode_gangguan, nama_gangguan, keterangan, solusi) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'ssss', $kode, $nama, $ket, $solusi);
            }
            try {
                mysqli_stmt_execute($stmt);
                header('Location: gangguan.php?ok=1');
                exit;
            } catch (mysqli_sql_exception $ex) {
                $pesan = 'Gagal menyimpan. Pastikan kode gangguan belum dipakai.';
                $jenisPesan = 'bahaya';
            }
        }
    }

    if ($aksi === 'hapus') {
        $id = (int) ($_POST['id_gangguan'] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM gangguan WHERE id_gangguan = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        header('Location: gangguan.php?ok=1');
        exit;
    }
}
if (isset($_GET['ok'])) {
    $pesan = 'Data berhasil disimpan.';
}

$edit = ['id_gangguan' => 0, 'kode_gangguan' => '', 'nama_gangguan' => '', 'keterangan' => '', 'solusi' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM gangguan WHERE id_gangguan = ?");
    $idEdit = (int) $_GET['edit'];
    mysqli_stmt_bind_param($stmt, 'i', $idEdit);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $edit;
}

$data = mysqli_query($conn, "SELECT * FROM gangguan ORDER BY kode_gangguan");

include __DIR__ . '/../includes/header.php';
include 'menu.php';
?>
<div class="page-header">
    <div>
        <h1>Data Gangguan</h1>
        <p>Kelola jenis gangguan WiFi beserta keterangan dan langkah penanganannya.</p>
    </div>
</div>

<section class="kartu">
    <div class="kartu-header">
        <h3><?= $edit['id_gangguan'] ? 'Ubah Gangguan' : 'Tambah Gangguan' ?></h3>
    </div>
    <?php if ($pesan): ?>
        <div class="alert alert-<?= $jenisPesan ?>">
            <i data-lucide="<?= $jenisPesan === 'sukses' ? 'check-circle' : 'alert-circle' ?>" class="icon-sm"></i>
            <span><?= e($pesan) ?></span>
        </div>
    <?php endif; ?>
    <form method="post">
        <?= inputToken() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_gangguan" value="<?= (int) $edit['id_gangguan'] ?>">
        <div class="form-baris">
            <label class="field field-kecil">
                <span>Kode</span>
                <input type="text" name="kode_gangguan" maxlength="5" required value="<?= e($edit['kode_gangguan']) ?>" placeholder="P11">
            </label>
            <label class="field field-lebar">
                <span>Nama Gangguan</span>
                <input type="text" name="nama_gangguan" maxlength="255" required value="<?= e($edit['nama_gangguan']) ?>" placeholder="Masukkan nama gangguan">
            </label>
        </div>
        <label class="field">
            <span>Keterangan</span>
            <textarea name="keterangan" rows="2" placeholder="Penjelasan singkat gangguan"><?= e($edit['keterangan']) ?></textarea>
        </label>
        <label class="field">
            <span>Solusi</span>
            <textarea name="solusi" rows="3" placeholder="Langkah penanganan gangguan"><?= e($edit['solusi']) ?></textarea>
        </label>
        <div class="aksi">
            <?php if ($edit['id_gangguan']): ?>
                <a href="gangguan.php" class="btn btn-garis">Batal</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-utama">
                <i data-lucide="save" class="icon-sm"></i> Simpan
            </button>
        </div>
    </form>
</section>

<section class="kartu">
    <div class="kartu-header">
        <h3>Daftar Gangguan</h3>
        <span class="muted teks-kecil"><?= mysqli_num_rows($data) ?> data</span>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr>
                    <th style="width: 90px;">Kode</th>
                    <th>Nama Gangguan</th>
                    <th>Solusi</th>
                    <th class="kolom-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><span class="kode"><?= e($r['kode_gangguan']) ?></span></td>
                    <td><strong><?= e($r['nama_gangguan']) ?></strong></td>
                    <td class="teks-kecil text-secondary"><?= e($r['solusi']) ?></td>
                    <td class="kolom-aksi">
                        <a href="?edit=<?= (int) $r['id_gangguan'] ?>" class="btn btn-kecil btn-garis">
                            <i data-lucide="pencil" class="icon-sm"></i> Ubah
                        </a>
                        <form method="post" class="inline" onsubmit="return confirm('Hapus gangguan ini? Relasi CF terkait juga akan terhapus.')">
                            <?= inputToken() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id_gangguan" value="<?= (int) $r['id_gangguan'] ?>">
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
