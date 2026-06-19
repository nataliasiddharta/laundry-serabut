<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (empty($_SESSION['id_pengguna'])) {
    header("Location: login.php");
    exit;
}

$user_nama = $_SESSION['nama'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'Kasir';

// Fungsi untuk proteksi halaman Admin
function cek_admin() {
    global $user_role;
    if ($user_role !== 'Admin') {
        echo "<script>alert('Akses Ditolak! Hanya Admin.'); window.location.href='index.php';</script>";
        exit();
    }
}
?>