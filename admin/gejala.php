<?php
require 'cek_login.php';
$judulHalaman = 'Data Gejala';
$menuAktif = 'gejala';
$pesan = '';
$jenisPesan = 'sukses';

// Proses simpan / hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $id   = (int) ($_POST['id_gejala'] ?? 0);
        $kode = strtoupper(trim($_POST['kode_gejala'] ?? ''));
        $nama = trim($_POST['nama_gejala'] ?? '');

        if ($kode === '' || $nama === '') {
            $pesan = 'Kode dan nama gejala wajib diisi.';
            $jenisPesan = 'bahaya';
        } else {
            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE gejala SET kode_gejala = ?, nama_gejala = ? WHERE id_gejala = ?");
                mysqli_stmt_bind_param($stmt, 'ssi', $kode, $nama, $id);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO gejala (kode_gejala, nama_gejala) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, 'ss', $kode, $nama);
            }
            try {
                mysqli_stmt_execute($stmt);
                header('Location: gejala.php?ok=1');
                exit;
            } catch (mysqli_sql_exception $ex) {
                $pesan = 'Gagal menyimpan. Pastikan kode gejala belum dipakai.';
                $jenisPesan = 'bahaya';
            }
        }
    }

    if ($aksi === 'hapus') {
        $id = (int) ($_POST['id_gejala'] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM gejala WHERE id_gejala = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        header('Location: gejala.php?ok=1');
        exit;
    }
}
if (isset($_GET['ok'])) {
    $pesan = 'Data berhasil disimpan.';
}

// Data untuk form edit
$edit = ['id_gejala' => 0, 'kode_gejala' => '', 'nama_gejala' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM gejala WHERE id_gejala = ?");
    $idEdit = (int) $_GET['edit'];
    mysqli_stmt_bind_param($stmt, 'i', $idEdit);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $edit;
}

$data = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala");

include __DIR__ . '/../includes/header.php';
include 'menu.php';
?>
<div class="page-header">
    <div>
        <h1>Data Gejala</h1>
        <p>Kelola daftar kode dan deskripsi gejala gangguan jaringan WiFi.</p>
    </div>
</div>

<section class="kartu">
    <div class="kartu-header">
        <h3><?= $edit['id_gejala'] ? 'Ubah Gejala' : 'Tambah Gejala' ?></h3>
    </div>
    <?php if ($pesan): ?>
        <div class="alert alert-<?= $jenisPesan ?>">
            <i data-lucide="<?= $jenisPesan === 'sukses' ? 'check-circle' : 'alert-circle' ?>" class="icon-sm"></i>
            <span><?= e($pesan) ?></span>
        </div>
    <?php endif; ?>
    <form method="post" class="form-baris">
        <?= inputToken() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_gejala" value="<?= (int) $edit['id_gejala'] ?>">
        <label class="field field-kecil">
            <span>Kode</span>
            <input type="text" name="kode_gejala" maxlength="5" required value="<?= e($edit['kode_gejala']) ?>" placeholder="G21">
        </label>
        <label class="field field-lebar">
            <span>Nama Gejala</span>
            <input type="text" name="nama_gejala" maxlength="255" required value="<?= e($edit['nama_gejala']) ?>" placeholder="Masukkan deskripsi gejala">
        </label>
        <div class="aksi-form">
            <?php if ($edit['id_gejala']): ?>
                <a href="gejala.php" class="btn btn-garis">Batal</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-utama">
                <i data-lucide="save" class="icon-sm"></i> Simpan
            </button>
        </div>
    </form>
</section>

<section class="kartu">
    <div class="kartu-header">
        <h3>Daftar Gejala</h3>
        <span class="muted teks-kecil"><?= mysqli_num_rows($data) ?> data</span>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr>
                    <th style="width: 90px;">Kode</th>
                    <th>Nama Gejala</th>
                    <th class="kolom-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><span class="kode"><?= e($r['kode_gejala']) ?></span></td>
                    <td><?= e($r['nama_gejala']) ?></td>
                    <td class="kolom-aksi">
                        <a href="?edit=<?= (int) $r['id_gejala'] ?>" class="btn btn-kecil btn-garis">
                            <i data-lucide="pencil" class="icon-sm"></i> Ubah
                        </a>
                        <form method="post" class="inline" onsubmit="return confirm('Hapus gejala ini? Relasi CF terkait juga akan terhapus.')">
                            <?= inputToken() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id_gejala" value="<?= (int) $r['id_gejala'] ?>">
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
