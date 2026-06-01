<?php
// admin/checkin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$pesan = "";
$tipe_pesan = "";

if (isset($_POST['btn_checkin'])) {
    $kode = trim($_POST['kode_tiket']);

    // Cek tiket + status order terkait
    $stmt = $pdo->prepare("
        SELECT a.*, o.status AS status_order
        FROM attendee a
        JOIN order_detail od ON od.id_detail = a.id_detail
        JOIN orders o ON o.id_order = od.id_order
        WHERE a.kode_tiket = ?
    ");
    $stmt->execute([$kode]);
    $tiket = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($tiket) {
        $statusOrder = strtolower(trim((string) ($tiket['status_order'] ?? '')));
        if ($statusOrder !== 'paid') {
            if ($statusOrder === 'cancel') {
                $pesan = "Order tiket ini sudah dibatalkan (cancel), tidak bisa check-in.";
            } else {
                $pesan = "Order tiket ini belum paid, tidak bisa check-in.";
            }
            $tipe_pesan = "warning";
        } elseif ($tiket['status_checkin'] == 'sudah') {
            $pesan = "Tiket sudah digunakan sebelumnya!";
            $tipe_pesan = "warning";
        } else {
            // Update status attendee ke 'sudah' dan catat waktu
            $update = $pdo->prepare("UPDATE attendee SET status_checkin = 'sudah', waktu_checkin = NOW() WHERE kode_tiket = ?");
            if ($update->execute([$kode])) {
                $pesan = "Check-in berhasil! Tiket valid.";
                $tipe_pesan = "success";
            }
        }
    } else {
        $pesan = "Kode tiket tidak ditemukan.";
        $tipe_pesan = "danger";
    }
}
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
            --sidebar-bg: #0f172a;
            --body-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
        }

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

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card-link:hover .card-custom {
            transform: translateY(-2px);
            transition: 0.2s ease;
        }

        .table th {
            font-size: 12px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.4px;
        }

        .table td {
            font-size: 0.92rem;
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
            <li><a href="tiket.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                    </svg> Kelola Tiket</a></li>
            <li><a href="voucher.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 5 5 15" />
                        <path d="M16 8 8 16" />
                        <path d="M8.5 8.5a1 1 0 1 0-1.41-1.42 1 1 0 0 0 1.41 1.42Zm7 7a1 1 0 1 0-1.42-1.42 1 1 0 0 0 1.42 1.42Z" />
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14Z" />
                    </svg> Kelola Voucher</a></li>
            <li><a href="checkin.php" class="nav-menu-link active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
        <h2 class="fw-bold mb-4">Check-in Tiket Peserta</h2>

        <div class="card card-custom p-4" style="max-width: 500px;">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Masukkan/Scan Kode Tiket</label>
                    <input type="text" name="kode_tiket" class="form-control" placeholder="Contoh: TIKET-12345" required autofocus>
                </div>
                <button type="submit" name="btn_checkin" class="btn btn-primary w-100">Proses Check-in</button>
            </form>

            <?php if ($pesan): ?>
                <div class="alert alert-<?= $tipe_pesan ?> mt-3">
                    <?= $pesan ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>
