<?php
// auth/cek_user.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah session role sudah terisi dan bernilai 'user'
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error'] = "Akses ditolak! Silakan login sebagai User.";
    header("Location: ../login.php");
    exit;
}
?>