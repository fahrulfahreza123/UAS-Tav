<?php
// auth/cek_admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah session role sudah terisi dan bernilai 'admin'
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak! Silakan login sebagai Administrator.";
    header("Location: ../login.php");
    exit;
}
?>