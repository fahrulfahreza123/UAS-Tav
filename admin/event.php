<?php
// admin/event.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$path_gambar = '../asset/poster/';

// --- PROSES HAPUS DATA EVENT ---
if (isset($_GET['hapus'])) {
    $id_event = $_GET['hapus'];
    try {
        $stmt_img = $pdo->prepare("SELECT gambar_event FROM event WHERE id_event = :id");
        $stmt_img->execute([':id' => $id_event]);
        $ev = $stmt_img->fetch(PDO::FETCH_ASSOC);
        
        if ($ev && !empty($ev['gambar_event']) && file_exists($path_gambar . $ev['gambar_event'])) {
            unlink($path_gambar . $ev['gambar_event']); 
        }

        $stmt = $pdo->prepare("DELETE FROM event WHERE id_event = :id");
        $stmt->execute([':id' => $id_event]);
        $_SESSION['success'] = "Data event berhasil dihapus!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus data: " . $e->getMessage();
    }
    header("Location: event.php");
    exit;
}

// Mengambil data event beserta nama venue
try {
    $query = "SELECT event.*, venue.nama_venue FROM event 
              LEFT JOIN venue ON event.id_venue = venue.id_venue 
              ORDER BY event.id_event DESC";
    $stmt = $pdo->query($query);
    $data_event = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error Query: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Event - Ticket System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --sidebar-bg: #0f172a;
            --body-bg: #f8fafc;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--body-bg); color: #1e293b; }
        
        .sidebar {
            width: 260px; height: 100vh; position: fixed; top: 0; left: 0;
            background-color: var(--sidebar-bg); color: #94a3b8; padding: 24px; z-index: 100;
        }
        .sidebar-brand { color: #fff; font-size: 1.25rem; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 10px; margin-bottom: 32px; }
        .nav-menu { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
        .nav-menu-link {
            display: flex; align-items: center; gap: 12px; padding: 12px 16px;
            color: #94a3b8; text-decoration: none; border-radius: 10px; font-weight: 500; font-size: 0.95rem; transition: all 0.2s ease;
        }
        .nav-menu-link:hover { background-color: rgba(255,255,255,0.05); color: #f1f5f9; }
        .nav-menu-link.active { background-color: var(--primary); color: #fff; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        .sidebar-logout { position: absolute; bottom: 24px; left: 24px; right: 24px; }
        
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); background: #fff; }
        .btn-action { padding: 6px 10px; font-size: 13px; border-radius: 8px; }
        .poster-img { width: 45px; height: 60px; object-fit: cover; border-radius: 6px; }
    </style>
    <link href="admin_style.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/../includes/partials/admin_sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0 text-dark">Kelola Event</h2>
            <p class="text-secondary small m-0">Manajemen daftar event dan deskripsi acara</p>
        </div>
        <a href="event_tambah.php" class="btn btn-primary text-white fw-semibold px-4 rounded-3" style="background-color: var(--primary); border: none;">+ Tambah Event</a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success border-0 py-2 small mb-4" style="border-radius: 10px;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light text-secondary text-uppercase" style="font-size: 12px;">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Poster</th>
                        <th width="20%">Nama Event</th>
                        <th width="20%">Waktu</th>

                        <th width="22%">Deskripsi</th>
                        <th width="10%">Venue</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data_event) > 0): $no = 1; foreach ($data_event as $e): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if (!empty($e['gambar_event']) && file_exists($path_gambar . $e['gambar_event'])): ?>
                                    <img src="<?= $path_gambar . $e['gambar_event'] ?>" class="poster-img">
                                <?php else: ?>
                                    <span class="badge bg-secondary">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="fw-semibold"><?= htmlspecialchars($e['nama_event']) ?></span></td>
                            <td>
<small class="text-dark d-block"><b><?= date('d M Y', strtotime($e['tanggal'])) ?></b>  s/d <b><?= !empty($e['tanggal_selesai']) ? date('d M Y', strtotime($e['tanggal_selesai'])) : '-' ?></b></small>
                                <small class="text-secondary"><?= substr($e['jam_mulai'], 0, 5) ?> - <?= substr($e['jam_selesai'], 0, 5) ?></small>
                            </td>

                            <td><small class="text-muted"><?= htmlspecialchars(substr($e['deskripsi'] ?? '', 0, 50)) . (strlen($e['deskripsi'] ?? '') > 50 ? '...' : '') ?></small></td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($e['nama_venue'] ?? 'N/A') ?></span></td>
                            <td class="text-center">
                                <a href="event_edit.php?id=<?= $e['id_event'] ?>" class="btn btn-warning btn-sm text-white btn-action me-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="event.php?hapus=<?= $e['id_event'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin hapus?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="7" class="text-center py-4 text-secondary">Belum ada data event.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

