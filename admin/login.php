<?php
require_once __DIR__ . '/../config/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id_admin, nama, password FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id_admin'];
        $_SESSION['admin_nama'] = $admin['nama'];
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}

$judulHalaman = 'Login Admin';
$halamanAktif = 'login';
include __DIR__ . '/../includes/header.php';
?>
<section class="kartu kartu-kecil">
    <div style="margin-bottom: 18px;">
        <div class="eyebrow">
            <i data-lucide="shield-check" class="icon-sm"></i>
            <span>Akses Administrator</span>
        </div>
        <h2>Login Admin</h2>
        <p class="muted teks-kecil">Masuk untuk mengelola gejala, gangguan, dan basis pengetahuan pakar.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-bahaya">
            <i data-lucide="alert-circle" class="icon-sm"></i>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <form method="post">
        <label class="field">
            <span>Username</span>
            <input type="text" name="username" required autofocus placeholder="Masukkan username">
        </label>
        <label class="field">
            <span>Password</span>
            <input type="password" name="password" required placeholder="Masukkan password">
        </label>
        <button type="submit" class="btn btn-utama btn-penuh" style="margin-top: 6px;">
            <i data-lucide="log-in" class="icon-sm"></i> Masuk ke Panel Admin
        </button>
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
