<?php
// proses_register.php
require_once 'config/koneksi.php';

if (isset($_POST['btn_register'])) {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Validasi input kosong
    if (empty($nama) || empty($email) || empty($password) || empty($role)) {
        $_SESSION['error'] = "Semua form pendaftaran wajib diisi!";
        header("Location: register.php");
        exit;
    }

    try {
        // 1. Cek apakah email yang dimasukkan sudah pernah terdaftar atau belum
        $stmt_cek = $pdo->prepare("SELECT id_user FROM users WHERE email = :email LIMIT 1");
        $stmt_cek->execute([':email' => $email]);
        
        if ($stmt_cek->fetch()) {
            $_SESSION['error'] = "Email tersebut sudah terdaftar! Gunakan email lain.";
            header("Location: register.php");
            exit;
        }

        // 2. Enkripsi password secara aman menggunakan bcrypt algorithm
        $password_aman = password_hash($password, PASSWORD_BCRYPT);

        // 3. Insert data user baru ke dalam database
        $sql = "INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, :role)";
        $stmt_insert = $pdo->prepare($sql);
        $stmt_insert->execute([
            ':nama'     => $nama,
            ':email'    => $email,
            ':password' => $password_aman,
            ':role'     => $role
        ]);

        // Jika berhasil, kirim pesan sukses dan pindahkan ke halaman login
        $_SESSION['success'] = "Registrasi Berhasil! Silakan login menggunakan akun baru.";
        header("Location: login.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal mendaftarkan akun: " . $e->getMessage();
        header("Location: register.php");
        exit;
    }
} else {
    header("Location: register.php");
    exit;
}
?>