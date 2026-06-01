<?php
// admin/venue_tambah.php
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

if (isset($_POST['btn_simpan'])) {
    $nama_venue = trim($_POST['nama_venue']);
    $alamat     = trim($_POST['alamat']);
    $kapasitas  = intval($_POST['kapasitas']);

    if (!empty($nama_venue) && !empty($alamat) && $kapasitas > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO venue (nama_venue, alamat, kapasitas) VALUES (:nama, :alamat, :kapasitas)");
            $stmt->execute([
                ':nama' => $nama_venue,
                ':alamat' => $alamat,
                ':kapasitas' => $kapasitas
            ]);
            $_SESSION['success'] = "Venue baru sukses ditambahkan!";
            header("Location: venue.php");
            exit;
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menyimpan data: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Harap isi semua data dengan benar!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Venue - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .form-control { border-radius: 10px; border: 1px solid #e2e8f0; background-color: #f8fafc; }
    </style>
    <link href="admin_style.css" rel="stylesheet">
</head>
<body class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-3"><a href="venue.php" class="text-decoration-none text-secondary small">&larr; Kembali ke Daftar</a></div>
            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 16px;">
                <h4 class="fw-bold text-dark mb-4">Tambah Venue Baru</h4>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger border-0 py-2 small mb-3" style="border-radius: 10px;">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Venue / Gedung</label>
                        <input type="text" name="nama_venue" class="form-control" placeholder="Contoh: Borobudur Ballroom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alamat Lokasi</label>
                        <textarea name="alamat" rows="3" class="form-control" placeholder="Tulis alamat jalan dan kota..." required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Kapasitas Maksimal (Orang)</label>
                        <input type="number" name="kapasitas" class="form-control" placeholder="500" required>
                    </div>
                    <button type="submit" name="btn_simpan" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius: 10px; background: #4f46e5; border:none;">Simpan Venue</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>