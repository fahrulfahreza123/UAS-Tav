<?php
// admin/event_tambah.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php'; // Pastikan file koneksi menggunakan variabel $pdo

if (isset($_POST['simpan_event'])) {
    $nama_event   = trim($_POST['nama_event']);
    $tanggal      = $_POST['tanggal'];
    $tanggal_selesai = $_POST['tanggal_selesai'] ?? null;
    $jam_mulai    = $_POST['jam_mulai'];
    $jam_selesai  = $_POST['jam_selesai'];
    $deskripsi    = trim($_POST['deskripsi']); // Mengambil input deskripsi
    $id_venue     = intval($_POST['id_venue']);


    $nama_file    = $_FILES['poster']['name'];
    $path_folder  = "../asset/poster/"; 
    
    if (!is_dir($path_folder)) mkdir($path_folder, 0755, true);

    $nama_file_baru = time() . "_" . basename($nama_file);
    $target_file = $path_folder . $nama_file_baru;

    if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
        try {
            // Query sesuai dengan kolom event (termasuk tanggal_selesai)
            $stmt = $pdo->prepare("INSERT INTO event (nama_event, tanggal, tanggal_selesai, jam_mulai, jam_selesai, deskripsi, gambar_event, id_venue) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_event, $tanggal, $tanggal_selesai, $jam_mulai, $jam_selesai, $deskripsi, $nama_file_baru, $id_venue]);

            
            $_SESSION['success'] = "Event baru sukses ditambahkan!";
            header("Location: event.php");
            exit;
        } catch (PDOException $e) {
            $_SESSION['error'] = "Gagal menyimpan data: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Gagal mengunggah poster.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .form-control { border-radius: 10px; border: 1px solid #e2e8f0; background-color: #f8fafc; }
        .card { border-radius: 16px; }
    </style>
    <link href="admin_style.css" rel="stylesheet">
</head>
<body class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-3"><a href="event.php" class="text-decoration-none text-secondary small">&larr; Kembali ke Daftar Event</a></div>
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h4 class="fw-bold text-dark mb-4">Buat Event Baru</h4>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger border-0 py-2 small mb-3" style="border-radius: 10px;">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Event Acara</label>
                        <input type="text" name="nama_event" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Pilih Venue</label>
                        <select name="id_venue" class="form-control" required>
                            <option value="">-- Pilih Venue --</option>
                            <?php
                            $venues = $pdo->query("SELECT * FROM venue")->fetchAll();
                            foreach ($venues as $v) echo "<option value='{$v['id_venue']}'>{$v['nama_venue']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col mb-3">
                            <label class="form-label small fw-semibold text-secondary">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" required>
                        </div>
                        <div class="col mb-3">
                            <label class="form-label small fw-semibold text-secondary">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Upload Poster</label>
                        <input type="file" name="poster" class="form-control" required>
                    </div>
                    <button type="submit" name="simpan_event" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius: 10px; background: #4f46e5; border:none;">Simpan Event</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>