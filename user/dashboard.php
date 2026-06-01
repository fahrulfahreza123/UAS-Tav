<?php
session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Customer';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard User - KelolaTiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --sidebar-bg: #0f172a;
            --body-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            padding: 24px;
            color: #fff;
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
        }

        .nav-menu-link:hover,
        .nav-menu-link.active {
            background-color: var(--primary);
            color: #fff;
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <?php include 'sidebar_user.php'; ?>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Halo, <?= htmlspecialchars($nama_user); ?>! 👋</h2>

        <h4 class="mb-4">Daftar Event Tersedia</h4>
        <div class="row g-4">
            <?php
            $query = $pdo->query("SELECT event.*, venue.nama_venue FROM event LEFT JOIN venue ON event.id_venue = venue.id_venue");
            while ($e = $query->fetch()): ?>
                <div class="col-md-4">
                    <div class="card card-custom h-100">
                        <img src="../asset/poster/<?= $e['gambar_event'] ?>" class="card-img-top" style="height: 180px; object-fit: cover; border-radius: 16px 16px 0 0;">
                        <div class="card-body">
                            <h5 class="fw-bold"><?= $e['nama_event'] ?></h5>
                            <p class="text-muted small mb-1">Mulai : <?= date('d M Y', strtotime($e['tanggal'])) ?></p>
                            <p class="text-muted small mb-1">Selesai : <?= date('d M Y', strtotime($e['tanggal_selesai'])) ?></p>
                            <p class="text-secondary small mb-3">Lokasi: <?= $e['nama_venue'] ?></p>
                            <a href="detail_event.php?id=<?= $e['id_event'] ?>" class="btn btn-primary w-100">Pilih Tiket</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>