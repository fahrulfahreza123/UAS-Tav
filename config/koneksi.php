<?php
// config/koneksi.php

// Mengaktifkan session di baris paling awal agar semua file yang memanggil koneksi langsung terhubung dengan session global
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika menggunakan XAMPP, sesuaikan jika WampServer menggunakan password
$db   = "event_tiket1";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>