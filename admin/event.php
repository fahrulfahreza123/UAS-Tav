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
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php" class="sidebar-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--primary)"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
        <span>KelolaTiket</span>
    </a>
    <ul class="nav-menu">
        <li><a href="dashboard.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg> Dashboard</a></li>
        <li><a href="venue.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg> Kelola Venue</a></li>
        <li><a href="event.php" class="nav-menu-link active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg> Kelola Event</a></li>
        <li><a href="tiket.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/></svg> Kelola Tiket</a></li>
        <li><a href="voucher.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5 5 15"/><path d="M16 8 8 16"/><path d="M8.5 8.5a1 1 0 1 0-1.41-1.42 1 1 0 0 0 1.41 1.42Zm7 7a1 1 0 1 0-1.42-1.42 1 1 0 0 0 1.42 1.42Z"/><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14Z"/></svg> Kelola Voucher</a></li>
        <li><a href="checkin.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Check-in Tiket</a></li>
    </ul>
    <div class="sidebar-logout">
        <a href="../logout.php" class="nav-menu-link text-danger w-100" style="background: rgba(239, 68, 68, 0.1); color: #ef4444 !important;" onclick="return confirm('Yakin ingin keluar aplikasi?')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg> Keluar System
        </a>
    </div>
</div>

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
                        <th width="15%">Waktu</th>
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
                                <small class="text-dark d-block"><b><?= date('d M Y', strtotime($e['tanggal'])) ?></b></small>
                                <small class="text-secondary"><?= substr($e['jam_mulai'],0,5) ?> - <?= substr($e['jam_selesai'],0,5) ?></small>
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