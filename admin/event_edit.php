<?php
// admin/event_edit.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: event.php");
    exit;
}

$id_event = $_GET['id'];

// Ambil data event lama
$stmt_event = $pdo->prepare("SELECT * FROM event WHERE id_event = :id LIMIT 1");
$stmt_event->execute([':id' => $id_event]);
$event = $stmt_event->fetch();

if (!$event) {
    header("Location: event.php");
    exit;
}

$venues = $pdo->query("SELECT id_venue, nama_venue FROM venue ORDER BY nama_venue ASC")->fetchAll();

if (isset($_POST['btn_update'])) {
    $nama_event  = trim($_POST['nama_event']);
    $id_venue    = $_POST['id_venue'];
    $tanggal     = $_POST['tanggal'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $deskripsi   = trim($_POST['deskripsi']);
    
    $nama_file   = $_FILES['gambar_event']['name'];
    $tmp_file    = $_FILES['gambar_event']['tmp_name'];
    $nama_poster_baru = $event['gambar_event'];

    // Proses Upload jika ada file baru
    if (!empty($nama_file)) {
        $path_folder = "../asset/poster/";
        if (!is_dir($path_folder)) mkdir($path_folder, 0755, true);
        
        $nama_poster_baru = time() . '_' . rand(100, 999) . '_' . basename($nama_file);
        if (move_uploaded_file($tmp_file, $path_folder . $nama_poster_baru)) {
            // Hapus file lama jika ada
            if (!empty($event['gambar_event']) && file_exists($path_folder . $event['gambar_event'])) {
                unlink($path_folder . $event['gambar_event']);
            }
        }
    }

    try {
        $sql = "UPDATE event SET nama_event = :nama, tanggal = :tanggal, jam_mulai = :jam_mulai, 
                jam_selesai = :jam_selesai, deskripsi = :deskripsi, gambar_event = :gambar, id_venue = :id_venue 
                WHERE id_event = :id";
        
        $stmt_update = $pdo->prepare($sql);
        $stmt_update->execute([
            ':nama'        => $nama_event,
            ':tanggal'     => $tanggal,
            ':jam_mulai'   => $jam_mulai,
            ':jam_selesai' => $jam_selesai,
            ':deskripsi'   => $deskripsi,
            ':gambar'      => $nama_poster_baru,
            ':id_venue'    => $id_venue,
            ':id'          => $id_event
        ]);
        
        $_SESSION['success'] = "Data event berhasil diperbarui!";
        header("Location: event.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Eror basis data: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .form-control, .form-select { border-radius: 10px; border: 1px solid #e2e8f0; background-color: #f8fafc; }
        .card { border-radius: 16px; }
    </style>
    <link href="admin_style.css" rel="stylesheet">
</head>
<body class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-3"><a href="event.php" class="text-decoration-none text-secondary small">&larr; Kembali ke Daftar</a></div>
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h4 class="fw-bold text-dark mb-4">Ubah Rincian Event</h4>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger border-0 py-2 small mb-3" style="border-radius: 10px;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Event</label>
                        <input type="text" name="nama_event" class="form-control" value="<?= htmlspecialchars($event['nama_event']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Pilih Venue</label>
                        <select name="id_venue" class="form-select" required>
                            <?php foreach ($venues as $v): ?>
                                <option value="<?= $v['id_venue']; ?>" <?= $v['id_venue'] == $event['id_venue'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($v['nama_venue']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $event['tanggal']; ?>" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col"><label class="form-label small fw-semibold text-secondary">Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" value="<?= $event['jam_mulai']; ?>" required></div>
                        <div class="col"><label class="form-label small fw-semibold text-secondary">Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" value="<?= $event['jam_selesai']; ?>" required></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($event['deskripsi'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Ganti Poster (Opsional)</label>
                        <?php if(!empty($event['gambar_event'])): ?>
                            <div class="mb-2"><img src="../asset/poster/<?= $event['gambar_event']; ?>" style="width:80px; border-radius:8px;"></div>
                        <?php endif; ?>
                        <input type="file" name="gambar_event" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" name="btn_update" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius: 10px; border:none; background-color: #4f46e5;">Perbarui Event</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>