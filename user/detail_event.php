<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_event = (int) ($_GET['id'] ?? 0);
$eventStmt = $pdo->prepare("
    SELECT e.*, v.nama_venue
    FROM event e
    LEFT JOIN venue v ON v.id_venue = e.id_venue
    WHERE e.id_event = ?
");
$eventStmt->execute([$id_event]);
$event = $eventStmt->fetch();

if (!$event) {
    die("Event tidak ditemukan.");
}

$tikets = $pdo->prepare("SELECT * FROM tiket WHERE id_event = ? ORDER BY harga ASC");
$tikets->execute([$id_event]);
$daftarTiket = $tikets->fetchAll();

$poster = $event['gambar_event'] ?? '';
$posterPath = '../asset/poster/' . $poster;
$hasPoster = !empty($poster) && file_exists($posterPath);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event['nama_event']); ?> - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="user_style.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar_user.php'; ?>

    <main class="main-content">
        <div class="page-shell">
            <div class="page-header">
                <div>
                    <div class="eyebrow">Detail Event</div>
                    <h1 class="page-title"><?= htmlspecialchars($event['nama_event']); ?></h1>
                    <p class="page-subtitle"><?= htmlspecialchars($event['deskripsi'] ?? 'Pilih kategori tiket dan jumlah pembelian untuk melanjutkan.'); ?></p>
                </div>
                <a href="dashboard.php" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="event-detail">
                <section class="content-card detail-poster p-0">
                    <?php if ($hasPoster): ?>
                        <img src="<?= htmlspecialchars($posterPath); ?>" alt="<?= htmlspecialchars($event['nama_event']); ?>">
                    <?php else: ?>
                        <div class="poster-fallback"><?= htmlspecialchars($event['nama_event']); ?></div>
                    <?php endif; ?>
                </section>

                <aside class="ticket-card">
                    <div class="mb-4">
                        <div class="eyebrow">Pesan Tiket</div>
                        <h2 class="h4 fw-bold mb-0">Atur pembelian</h2>
                    </div>

                    <div class="info-grid mb-4">
                        <div class="info-item">
                            <div class="info-label">Tanggal</div>
                            <div>
                                <?= date('d M Y', strtotime($event['tanggal'])); ?> s/d 
                            </div>
                            <div>
                                <?= !empty($event['tanggal_selesai']) ? date('d M Y', strtotime($event['tanggal_selesai'])) : '-'; ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Jam</div>
                            <div><?= substr($event['jam_mulai'], 0, 5); ?> - <?= substr($event['jam_selesai'], 0, 5); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Lokasi</div>
                            <div><?= htmlspecialchars($event['nama_venue'] ?? 'Venue belum ditentukan'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Tiket</div>
                            <div><?= count($daftarTiket); ?> kategori</div>
                        </div>
                    </div>

                    <form action="proses_order.php" method="POST">
                        <input type="hidden" name="id_event" value="<?= $id_event; ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Kategori Tiket</label>
                            <select name="id_tiket" class="form-select" required>
                                <option value="">Pilih tiket</option>
                                <?php foreach ($daftarTiket as $t): ?>
                                    <option value="<?= (int) ($t['id_tiket'] ?? 0); ?>">
                                        <?= htmlspecialchars($t['nama_tiket'] ?? 'Tiket'); ?> - Rp <?= number_format((int) ($t['harga'] ?? 0), 0, ',', '.'); ?>
                                        (Sisa <?= (int) ($t['kuota'] ?? 0); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Tiket</label>
                            <input type="number" name="qty" class="form-control" min="1" value="1" required>
                        </div>

                        <?php if (isset($_SESSION['error_order'])): ?>
                            <div class="alert alert-warning py-2">
                                <?= htmlspecialchars($_SESSION['error_order']); ?>
                            </div>
                            <?php unset($_SESSION['error_order']); ?>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" <?= count($daftarTiket) === 0 ? 'disabled' : ''; ?>>
                            Pesan Sekarang
                        </button>
                    </form>
                </aside>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
