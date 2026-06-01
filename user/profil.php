<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$sukses = null;
$error = null;

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$u = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (empty($nama) || empty($email)) {
        $error = "Nama dan Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        try {
            if (!empty($password_baru)) {
                if ($password_baru !== $konfirmasi_password) {
                    $error = "Konfirmasi password tidak cocok.";
                } elseif (strlen($password_baru) < 6) {
                    $error = "Password baru minimal 6 karakter.";
                } else {
                    $password_hashed = password_hash($password_baru, PASSWORD_DEFAULT);
                    $update_stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ?, password = ? WHERE id_user = ?");
                    $update_stmt->execute([$nama, $email, $password_hashed, $id_user]);
                    $sukses = "Profil dan Password berhasil diperbarui.";
                }
            } else {
                $update_stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ? WHERE id_user = ?");
                $update_stmt->execute([$nama, $email, $id_user]);
                $sukses = "Profil berhasil diperbarui.";
            }

            if ($sukses) {
                $_SESSION['nama'] = $nama;
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
                $stmt->execute([$id_user]);
                $u = $stmt->fetch();
            }
        } catch (PDOException $e) {
            $error = "Gagal memperbarui profil: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="user_style.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar_user.php'; ?>

    <main class="main-content">
        <div class="page-shell">
            <div class="page-header">
                <div>
                    <div class="eyebrow">Akun</div>
                    <h1 class="page-title">Profil Saya</h1>
                    <p class="page-subtitle">Kelola nama, email, dan password akun yang dipakai untuk memesan tiket.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-5 col-lg-4">
                    <section class="profile-card p-4 text-center">
                        <div class="avatar-large"><?= strtoupper(substr($u['nama'], 0, 1)); ?></div>
                        <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($u['nama']); ?></h2>
                        <p class="text-muted mb-0"><?= htmlspecialchars($u['email']); ?></p>
                    </section>
                </div>

                <div class="col-md-7 col-lg-8">
                    <section class="content-card">
                        <h2 class="h5 fw-bold mb-3">Edit Informasi Profil</h2>

                        <?php if ($sukses): ?>
                            <div class="alert alert-success" role="alert"><?= htmlspecialchars($sukses); ?></div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($u['nama']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Alamat Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']); ?>" required>
                                </div>
                            </div>

                            <hr class="my-4">
                            <div class="mb-3">
                                <div class="eyebrow mb-1">Keamanan</div>
                                <h3 class="h5 fw-bold mb-0">Ubah Password</h3>
                                <p class="text-muted small mb-0">Kosongkan bagian ini jika tidak ingin mengganti password.</p>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                    <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Simpan Perubahan</button>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
