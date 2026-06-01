<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];
$id_order = (int) ($_GET['id_order'] ?? 0);

if ($id_order <= 0) {
    die("Order tidak valid.");
}

$orderStmt = $pdo->prepare("
    SELECT
        o.id_order,
        o.tanggal_order,
        o.total,
        o.status,
        e.nama_event,
        e.tanggal,
        e.jam_mulai,
        e.jam_selesai,
        v.nama_venue,
        t.nama_tiket,
        od.qty
    FROM orders o
    JOIN order_detail od ON od.id_order = o.id_order
    JOIN tiket t ON t.id_tiket = od.id_tiket
    JOIN event e ON e.id_event = t.id_event
    LEFT JOIN venue v ON v.id_venue = e.id_venue
    WHERE o.id_order = ? AND o.id_user = ?
    LIMIT 1
");
$orderStmt->execute([$id_order, $id_user]);
$order = $orderStmt->fetch();

if (!$order) {
    die("Detail tiket tidak ditemukan atau bukan milik akun Anda.");
}

$attendeeStmt = $pdo->prepare("
    SELECT kode_tiket, status_checkin, waktu_checkin
    FROM attendee a
    JOIN order_detail od ON od.id_detail = a.id_detail
    WHERE od.id_order = ?
    ORDER BY a.id_attendee ASC
");
$attendeeStmt->execute([$id_order]);
$daftarTiket = $attendeeStmt->fetchAll();

$status = strtolower($order['status'] ?? '');
$badge = $status === 'paid' ? 'success' : ($status === 'cancel' ? 'danger' : 'warning text-dark');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="user_style.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar_user.php'; ?>

    <main class="main-content">
        <div class="page-shell">
            <div class="page-header">
                <div>
                    <div class="eyebrow">Tiket</div>
                    <h1 class="page-title">Detail Tiket</h1>
                    <p class="page-subtitle">Informasi pesanan, jadwal event, dan daftar kode tiket kamu.</p>
                </div>
                <a href="riwayat.php" class="btn btn-outline-secondary">Kembali ke Riwayat</a>
            </div>

            <section class="content-card mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h2 class="h4 fw-bold mb-1"><?= htmlspecialchars($order['nama_event']); ?></h2>
                        <span class="badge bg-<?= $badge; ?>"><?= htmlspecialchars($order['status']); ?></span>
                    </div>
                    <div class="text-md-end">
                        <div class="text-muted small">Total Bayar</div>
                        <div class="h4 fw-bold mb-0">Rp <?= number_format((int) $order['total'], 0, ',', '.'); ?></div>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Order ID</div>
                        <div>#<?= (int) $order['id_order']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Order</div>
                        <div><?= date('d M Y H:i', strtotime($order['tanggal_order'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Kategori Tiket</div>
                        <div><?= htmlspecialchars($order['nama_tiket']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jumlah Tiket</div>
                        <div><?= (int) $order['qty']; ?> tiket</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Venue</div>
                        <div><?= htmlspecialchars($order['nama_venue'] ?? '-'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jadwal Event</div>
                        <div><?= date('d M Y', strtotime($order['tanggal'])); ?>, <?= substr($order['jam_mulai'], 0, 5); ?> - <?= substr($order['jam_selesai'], 0, 5); ?></div>
                    </div>
                </div>
            </section>

            <section class="content-card table-card p-0">
                <div class="p-4 border-bottom">
                    <div class="eyebrow mb-1">Kode Tiket</div>
                    <h2 class="h5 fw-bold mb-0">Daftar Tiket</h2>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th width="70">No</th>
                                <th>Kode Tiket</th>
                                <th>Status Check-in</th>
                                <th>Waktu Check-in</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($daftarTiket) > 0): ?>
                                <?php foreach ($daftarTiket as $i => $t): ?>
                                    <tr>
                                        <td><?= $i + 1; ?></td>
                                        <td><span class="fw-bold"><?= htmlspecialchars($t['kode_tiket']); ?></span></td>
                                        <td>
                                            <?php if (($t['status_checkin'] ?? '') === 'sudah'): ?>
                                                <span class="badge bg-success">Sudah Check-in</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Belum Check-in</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= !empty($t['waktu_checkin']) ? date('d M Y H:i', strtotime($t['waktu_checkin'])) : '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="empty-state">Belum ada kode tiket.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</body>

</html>
