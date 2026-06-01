<?php
// admin/tiket.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

// --- PROSES HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id_tiket = $_GET['hapus'];
    try {
        $stmt = $pdo->prepare("DELETE FROM tiket WHERE id_tiket = :id");
        $stmt->execute([':id' => $id_tiket]);
        $_SESSION['success'] = "Data tiket berhasil dihapus!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus data: " . $e->getMessage();
    }
    header("Location: tiket.php");
    exit;
}

// --- AMBIL DATA TIKET JOIN EVENT ---
$query = "SELECT tiket.*, event.nama_event FROM tiket 
          LEFT JOIN event ON tiket.id_event = event.id_event 
          ORDER BY tiket.id_tiket DESC";
$data_tiket = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tiket - Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --sidebar-bg: #0f172a;
            --body-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            color: #94a3b8;
            padding: 24px;
            z-index: 100;
        }

        .sidebar-brand {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 32px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .nav-menu-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #f1f5f9;
        }

        .nav-menu-link.active {
            background-color: var(--primary);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .sidebar-logout {
            position: absolute;
            bottom: 24px;
            left: 24px;
            right: 24px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            background: #fff;
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #64748b;
            background-color: #f8fafc;
            padding: 16px;
        }

        .table td {
            padding: 16px;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--primary)">
                <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                <path d="M13 5v2" />
                <path d="M13 17v2" />
                <path d="M13 11v2" />
            </svg>
            <span>KelolaTiket</span>
        </a>
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg> Dashboard</a></li>
            <li><a href="venue.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg> Kelola Venue</a></li>
            <li><a href="event.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                        <line x1="16" x2="16" y1="2" y2="6" />
                        <line x1="8" x2="8" y1="2" y2="6" />
                        <line x1="3" x2="21" y1="10" y2="10" />
                    </svg> Kelola Event</a></li>
            <li><a href="tiket.php" class="nav-menu-link active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                    </svg> Kelola Tiket</a></li>
            <li><a href="voucher.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 5 5 15" />
                        <path d="M16 8 8 16" />
                        <path d="M8.5 8.5a1 1 0 1 0-1.41-1.42 1 1 0 0 0 1.41 1.42Zm7 7a1 1 0 1 0-1.42-1.42 1 1 0 0 0 1.42 1.42Z" />
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14Z" />
                    </svg> Kelola Voucher</a></li>
            <li><a href="checkin.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg> Check-in Tiket</a></li>
        </ul>
        <div class="sidebar-logout">
            <a href="../logout.php" class="nav-menu-link text-danger w-100" style="background: rgba(239, 68, 68, 0.1); color: #ef4444 !important;" onclick="return confirm('Yakin ingin keluar aplikasi?')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg> Keluar System
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark m-0">Kelola Tiket</h2>
                <p class="text-muted small m-0">Pengaturan kategori, harga, dan kuota tiket acara</p>
            </div>
            <a href="tiket_tambah.php" class="btn btn-primary px-4 py-2 fw-semibold rounded-3" style="background-color: var(--primary); border: none;">+ Tambah Tiket</a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success border-0 py-2 small mb-4">🎉 <?= $_SESSION['success'];
                                                                            unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger border-0 py-2 small mb-4">⚠️ <?= $_SESSION['error'];
                                                                        unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="card card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 text-center" style="width: 70px;">No</th>
                            <th>Event</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Kuota</th>
                            <th class="text-center pe-4" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-dark">
                        <?php if (count($data_tiket) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted small">Belum ada data tiket terdaftar.</td>
                            </tr>
                            <?php else: $no = 1;
                            foreach ($data_tiket as $t): ?>
                                <tr>
                                    <td class="ps-4 text-center fw-medium text-secondary"><?= $no++; ?></td>
                                    <td><span class="fw-bold"><?= htmlspecialchars($t['nama_event'] ?? '-'); ?></span></td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2"><?= htmlspecialchars($t['nama_tiket']); ?></span></td>
                                    <td>Rp <?= number_format($t['harga'], 0, ',', '.'); ?></td>
                                    <td><?= htmlspecialchars($t['kuota']); ?></td>
                                    <td class="text-center pe-4">
                                        <a href="tiket_edit.php?id=<?= $t['id_tiket']; ?>" class="btn btn-warning btn-action text-white me-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                            </svg></a>
                                        <a href="tiket.php?hapus=<?= $t['id_tiket']; ?>" class="btn btn-danger btn-action" onclick="return confirm('Yakin hapus tiket ini?')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg></a>
                                    </td>
                                </tr>
                        <?php endforeach;
                        endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>