<?php
date_default_timezone_set('Asia/Jakarta');

// Konfigurasi koneksi database (default XAMPP)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sp_wifi";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL aplikasi (otomatis mengikuti lokasi folder, baik via Laragon/XAMPP maupun PHP built-in server)
$projectDir = str_replace('\\', '/', dirname(__DIR__));
$docRoot    = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
if ($docRoot !== '' && strpos($projectDir, $docRoot) === 0) {
    $basePath = substr($projectDir, strlen($docRoot));
} else {
    $basePath = '';
}
define('BASE_URL', rtrim($basePath, '/') . '/');

// Helper untuk escape output HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
