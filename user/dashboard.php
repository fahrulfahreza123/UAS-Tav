<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$nama_user = $_SESSION['nama'] ?? 'Customer';
$query = $pdo->query("
    SELECT event.*, venue.nama_venue
    FROM event
    LEFT JOIN venue ON event.id_venue = venue.id_venue
    ORDER BY event.tanggal ASC
");
$events = $query->fetchAll();

$today = strtotime(date('Y-m-d'));
$upcomingCount = 0;
foreach ($events as $eventItem) {
    if (!empty($eventItem['tanggal']) && strtotime($eventItem['tanggal']) >= $today) {
        $upcomingCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="user_style.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar_user.php'; ?>

    <main class="main-content">
        <div class="page-shell">
            <section class="hero-panel">
                <div class="hero-copy">
                    <div class="eyebrow">Dashboard</div>
                    <h1>Halo, <?= htmlspecialchars($nama_user); ?>. Temukan event yang cocok untuk kamu.</h1>
                    <p>Pilih event favorit, pesan tiket, dan pantau status pembelian dari satu halaman yang lebih rapi.</p>
                </div>
                <div class="stat-grid">
                    <div class="stat-tile">
                        <div class="stat-value"><?= count($events); ?></div>
                        <div class="stat-label">Total event</div>
                    </div>
                    <div class="stat-tile">
                        <div class="stat-value"><?= $upcomingCount; ?></div>
                        <div class="stat-label">Event mendatang</div>
                    </div>
                </div>
            </section>

            <div class="section-heading">
                <div>
                    <div class="eyebrow">Jelajahi</div>
                    <h2>Daftar Event Tersedia</h2>
                </div>
            </div>

            <?php if (count($events) > 0): ?>
                <div class="row g-4">
                    <?php foreach ($events as $e): ?>
                        <?php
                        $poster = $e['gambar_event'] ?? '';
                        $posterPath = '../asset/poster/' . $poster;
                        $hasPoster = !empty($poster) && file_exists($posterPath);
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <article class="event-card">
                                <div class="event-poster">
                                    <?php if ($hasPoster): ?>
                                        <img src="<?= htmlspecialchars($posterPath); ?>" alt="<?= htmlspecialchars($e['nama_event']); ?>">
                                    <?php else: ?>
                                        <div class="poster-fallback"><?= htmlspecialchars($e['nama_event']); ?></div>
                                    <?php endif; ?>
                                    <div class="date-chip"><?= date('d M Y', strtotime($e['tanggal'])); ?></div>
                                </div>
                                <div class="event-body">
                                    <h3 class="event-title"><?= htmlspecialchars($e['nama_event']); ?></h3>
                                    <div class="meta-list">
                                        <div>Berakhir: <?= !empty($e['tanggal_selesai']) ? date('d M Y', strtotime($e['tanggal_selesai'])) : date('d M Y', strtotime($e['tanggal'])); ?></div>
                                        <div>Lokasi: <?= htmlspecialchars($e['nama_venue'] ?? 'Venue belum ditentukan'); ?></div>
                                    </div>
                                    <a href="detail_event.php?id=<?= (int) $e['id_event']; ?>" class="btn btn-primary w-100">Pilih Tiket</a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="content-card empty-state">Belum ada event yang tersedia.</div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
