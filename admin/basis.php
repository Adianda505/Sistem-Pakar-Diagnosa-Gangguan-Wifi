<?php
require 'cek_login.php';
$judulHalaman = 'Basis Pengetahuan';
$menuAktif = 'basis';
$pesan = '';
$jenisPesan = 'sukses';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $id         = (int) ($_POST['id_basis'] ?? 0);
        $idGangguan = (int) ($_POST['id_gangguan'] ?? 0);
        $idGejala   = (int) ($_POST['id_gejala'] ?? 0);
        $mb         = (float) ($_POST['mb'] ?? -1);
        $md         = (float) ($_POST['md'] ?? -1);

        if ($idGangguan <= 0 || $idGejala <= 0 || $mb < 0 || $mb > 1 || $md < 0 || $md > 1) {
            $pesan = 'Lengkapi data. Nilai MB dan MD harus di antara 0 dan 1.';
            $jenisPesan = 'bahaya';
        } elseif ($md > $mb) {
            $pesan = 'Nilai MD tidak boleh lebih besar dari MB (CF pakar menjadi negatif).';
            $jenisPesan = 'bahaya';
        } else {
            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE basis_pengetahuan SET id_gangguan = ?, id_gejala = ?, mb = ?, md = ? WHERE id_basis = ?");
                mysqli_stmt_bind_param($stmt, 'iiddi', $idGangguan, $idGejala, $mb, $md, $id);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO basis_pengetahuan (id_gangguan, id_gejala, mb, md) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'iidd', $idGangguan, $idGejala, $mb, $md);
            }
            try {
                mysqli_stmt_execute($stmt);
                header('Location: basis.php?ok=1');
                exit;
            } catch (mysqli_sql_exception $ex) {
                $pesan = 'Gagal menyimpan. Relasi gangguan dan gejala tersebut sudah ada.';
                $jenisPesan = 'bahaya';
            }
        }
    }

    if ($aksi === 'hapus') {
        $id = (int) ($_POST['id_basis'] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM basis_pengetahuan WHERE id_basis = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        header('Location: basis.php?ok=1');
        exit;
    }
}
if (isset($_GET['ok'])) {
    $pesan = 'Data berhasil disimpan.';
}

$edit = ['id_basis' => 0, 'id_gangguan' => 0, 'id_gejala' => 0, 'mb' => '', 'md' => ''];
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM basis_pengetahuan WHERE id_basis = ?");
    $idEdit = (int) $_GET['edit'];
    mysqli_stmt_bind_param($stmt, 'i', $idEdit);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $edit;
}

$daftarGangguan = mysqli_fetch_all(mysqli_query($conn, "SELECT id_gangguan, kode_gangguan, nama_gangguan FROM gangguan ORDER BY kode_gangguan"), MYSQLI_ASSOC);
$daftarGejala   = mysqli_fetch_all(mysqli_query($conn, "SELECT id_gejala, kode_gejala, nama_gejala FROM gejala ORDER BY kode_gejala"), MYSQLI_ASSOC);

$data = mysqli_query($conn, "SELECT b.*, p.kode_gangguan, p.nama_gangguan, g.kode_gejala, g.nama_gejala
                             FROM basis_pengetahuan b
                             JOIN gangguan p ON p.id_gangguan = b.id_gangguan
                             JOIN gejala g ON g.id_gejala = b.id_gejala
                             ORDER BY p.kode_gangguan, g.kode_gejala");

include __DIR__ . '/../includes/header.php';
include 'menu.php';
?>
<div class="page-header">
    <div>
        <h1>Basis Pengetahuan</h1>
        <p>Atur relasi antara gangguan dan gejala beserta bobot MB dan MD pakar (<span class="mono">CF = MB &minus; MD</span>).</p>
    </div>
</div>

<section class="kartu">
    <div class="kartu-header">
        <h3><?= $edit['id_basis'] ? 'Ubah Relasi CF' : 'Tambah Relasi CF' ?></h3>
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
        <input type="hidden" name="id_basis" value="<?= (int) $edit['id_basis'] ?>">
        <div class="form-baris">
            <label class="field field-lebar">
                <span>Gangguan</span>
                <select name="id_gangguan" required>
                    <option value="">-- Pilih gangguan --</option>
                    <?php foreach ($daftarGangguan as $p): ?>
                        <option value="<?= (int) $p['id_gangguan'] ?>" <?= (int) $edit['id_gangguan'] === (int) $p['id_gangguan'] ? 'selected' : '' ?>>
                            <?= e($p['kode_gangguan'] . ' - ' . $p['nama_gangguan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field field-lebar">
                <span>Gejala</span>
                <select name="id_gejala" required>
                    <option value="">-- Pilih gejala --</option>
                    <?php foreach ($daftarGejala as $g): ?>
                        <option value="<?= (int) $g['id_gejala'] ?>" <?= (int) $edit['id_gejala'] === (int) $g['id_gejala'] ? 'selected' : '' ?>>
                            <?= e($g['kode_gejala'] . ' - ' . $g['nama_gejala']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div class="form-baris">
            <label class="field field-kecil">
                <span>MB (0 &ndash; 1)</span>
                <input type="number" name="mb" min="0" max="1" step="0.01" required value="<?= e($edit['mb']) ?>" placeholder="0.80">
            </label>
            <label class="field field-kecil">
                <span>MD (0 &ndash; 1)</span>
                <input type="number" name="md" min="0" max="1" step="0.01" required value="<?= e($edit['md']) ?>" placeholder="0.10">
            </label>
            <div class="aksi-form">
                <?php if ($edit['id_basis']): ?>
                    <a href="basis.php" class="btn btn-garis">Batal</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-utama">
                    <i data-lucide="save" class="icon-sm"></i> Simpan
                </button>
            </div>
        </div>
    </form>
</section>

<section class="kartu">
    <div class="kartu-header">
        <h3>Daftar Relasi Certainty Factor</h3>
        <span class="muted teks-kecil"><?= mysqli_num_rows($data) ?> relasi</span>
    </div>
    <div class="tabel-scroll">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Gangguan</th>
                    <th>Gejala</th>
                    <th>MB</th>
                    <th>MD</th>
                    <th>CF Pakar</th>
                    <th class="kolom-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><span class="kode"><?= e($r['kode_gangguan']) ?></span> <?= e($r['nama_gangguan']) ?></td>
                    <td><span class="kode"><?= e($r['kode_gejala']) ?></span> <?= e($r['nama_gejala']) ?></td>
                    <td class="mono"><?= e($r['mb']) ?></td>
                    <td class="mono"><?= e($r['md']) ?></td>
                    <td class="mono"><strong><?= number_format($r['mb'] - $r['md'], 2) ?></strong></td>
                    <td class="kolom-aksi">
                        <a href="?edit=<?= (int) $r['id_basis'] ?>" class="btn btn-kecil btn-garis">
                            <i data-lucide="pencil" class="icon-sm"></i> Ubah
                        </a>
                        <form method="post" class="inline" onsubmit="return confirm('Hapus relasi ini?')">
                            <?= inputToken() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id_basis" value="<?= (int) $r['id_basis'] ?>">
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
