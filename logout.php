<?php
// logout.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Bersihkan memori dan hancurkan session data login
$_SESSION = [];
session_unset();
session_destroy();

// Mulai session baru sesaat untuk menampung flash message informasi log out
session_start();
$_SESSION['success'] = "Anda telah berhasil keluar dari sistem.";

header("Location: login.php");
exit;
?>