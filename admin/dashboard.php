<?php
// admin/dashboard.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php'; // Pastikan file koneksi dipanggil

// Validasi penanganan error undefined key session nama
$nama_admin = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Admin';

// --- AMBIL DATA STATISTIK ---
// 1. Total User (Role User)
$stmt_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'");
$total_user = $stmt_user->fetchColumn();

// 2. Total Order (Yang sudah dibayar/paid)
$stmt_order = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='paid'");
$total_order = $stmt_order->fetchColumn();

// 3. Total Pendapatan
$stmt_pendapatan = $pdo->query("SELECT SUM(total) FROM orders WHERE status='paid'");
$total_pendapatan = $stmt_pendapatan->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KelolaTiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --sidebar-bg: #0f172a;
            --body-bg: #f8fafc;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--body-bg); color: #1e293b; }
        
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background-color: var(--sidebar-bg); color: #94a3b8; padding: 24px; z-index: 100; }
        .sidebar-brand { color: #fff; font-size: 1.25rem; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 10px; margin-bottom: 32px; }
        .nav-menu { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
        .nav-menu-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #94a3b8; text-decoration: none; border-radius: 10px; font-weight: 500; font-size: 0.95rem; transition: all 0.2s ease; }
        .nav-menu-link:hover { background-color: rgba(255,255,255,0.05); color: #f1f5f9; }
        .nav-menu-link.active { background-color: var(--primary); color: #fff; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        .sidebar-logout { position: absolute; bottom: 24px; left: 24px; right: 24px; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); background: #fff; }
        .card-menu { transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: pointer; }
        .card-menu:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="dashboard.php" class="sidebar-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--primary)"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
        <span>KelolaTiket</span>
    </a>
    <ul class="nav-menu">
        <li><a href="dashboard.php" class="nav-menu-link active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg> Dashboard</a></li>
        <li><a href="venue.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg> Kelola Venue</a></li>
        <li><a href="event.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg> Kelola Event</a></li>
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
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark m-0">Selamat Datang, <?= htmlspecialchars($nama_admin); ?>! 👋</h2>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-custom p-4 text-center">
                <h6 class="text-secondary">Total User</h6>
                <h2 class="fw-bold"><?= number_format($total_user) ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 text-center">
                <h6 class="text-secondary">Total Order (Paid)</h6>
                <h2 class="fw-bold"><?= number_format($total_order) ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 text-center">
                <h6 class="text-secondary">Total Pendapatan</h6>
                <h2 class="fw-bold">Rp <?= number_format($total_pendapatan ?? 0) ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-custom p-4 p-md-5 mb-5" style="background: linear-gradient(135deg, #ffffff 0%, #f5f7ff 100%);">
        <h4 class="fw-bold text-dark mb-2">Pusat Kendali Tiket Acara 🎟️</h4>
        <p class="text-secondary mb-0" style="max-width: 750px; font-size: 0.95rem; line-height: 1.6;">
            Melalui panel dashboard ini, Anda memegang kontrol penuh atas ketersediaan lokasi, rilis konser, kuota tiket, hingga manajemen voucher.
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>