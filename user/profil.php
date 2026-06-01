<?php
// user/profil.php - File Lengkap Tanpa Kurang
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$sukses = null;
$error = null;

// --- LOGIC: MENAMPILKAN DATA PROFIL ---
$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$u = $stmt->fetch();

// --- LOGIC: MEMPROSES PEMBARUAN PROFIL (FORM SUBMIT) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Validasi sederhana
    if (empty($nama) || empty($email)) {
        $error = "Nama dan Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        try {
            if (!empty($password_baru)) {
                // Jika ingin ganti password
                if ($password_baru !== $konfirmasi_password) {
                    $error = "Konfirmasi password tidak cocok.";
                } elseif (strlen($password_baru) < 6) {
                    $error = "Password baru minimal 6 karakter.";
                } else {
                    // Update dengan password baru
                    $password_hashed = password_hash($password_baru, PASSWORD_DEFAULT);
                    $update_stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ?, password = ? WHERE id_user = ?");
                    $update_stmt->execute([$nama, $email, $password_hashed, $id_user]);
                    $sukses = "Profil dan Password berhasil diperbarui.";
                }
            } else {
                // Update tanpa ganti password
                $update_stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ? WHERE id_user = ?");
                $update_stmt->execute([$nama, $email, $id_user]);
                $sukses = "Profil berhasil diperbarui.";
            }

            // Refresh data terbaru
            if ($sukses) {
                $_SESSION['nama'] = $nama; // Update session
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
    <title>Profil Saya - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <?php include 'sidebar_user.php'; ?>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Profil Saya</h2>

        <div class="row g-4">
            <div class="col-md-5 col-lg-4">
                <div class="card card-custom p-4 text-center">
                    <div style="width: 100px; height: 100px; background: #e2e8f0; border-radius: 50%; font-size: 3rem; font-weight: 700; color: #64748b; line-height: 100px; margin: 0 auto 20px;">
                        <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                    </div>
                    <h5 class="fw-bold m-0"><?= htmlspecialchars($u['nama']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($u['email']) ?></p>
                </div>
            </div>

            <div class="col-md-7 col-lg-8">
                <div class="card card-custom p-4">
                    <h5 class="fw-bold mb-3">Edit Informasi Profil</h5>

                    <?php if ($sukses): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert"><?= $sukses ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-500">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($u['nama']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-500">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required>
                        </div>
                        
                        <hr class="my-4" style="border-color: #e2e8f0;">
                        <h5 class="fw-bold mb-3">Ubah Password <span class="text-muted small">(Kosongkan jika tidak ganti)</span></h5>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-500">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-500">Konfirmasi Password Baru</label>
                                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius: 10px;">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>