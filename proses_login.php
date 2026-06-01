<?php
// proses_login.php
require_once 'config/koneksi.php';

if (isset($_POST['btn_login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email dan password wajib diisi!";
        header("Location: login.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                // --- KUNCI PERBAIKAN WARNING NAMA ---
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama']    = $user['nama']; // Menyimpan nama ke session
                $_SESSION['role']    = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                    exit;
                } else {
                    header("Location: user/dashboard.php");
                    exit;
                }
            } else {
                $_SESSION['error'] = "Kombinasi password salah!";
                header("Location: login.php");
                exit;
            }
        } else {
            $_SESSION['error'] = "Email tidak terdaftar!";
            header("Location: login.php");
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Eror sistem: " . $e->getMessage();
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>