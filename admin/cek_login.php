<?php
require_once __DIR__ . '/../config/koneksi.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
$halamanAktif = 'admin';

// Token sederhana untuk mencegah CSRF pada form admin
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
function cekToken()
{
    if (!hash_equals($_SESSION['token'] ?? '', $_POST['token'] ?? '')) {
        die('Token tidak valid. Muat ulang halaman.');
    }
}
function inputToken()
{
    return '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}
