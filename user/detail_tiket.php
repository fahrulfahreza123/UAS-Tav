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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket - KelolaTiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <?php include 'sidebar_user.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0">Detail Tiket</h2>
            <a href="riwayat.php" class="btn btn-outline-secondary">Kembali ke Riwayat</a>
        </div>

        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold mb-3"><?= htmlspecialchars($order['nama_event']) ?></h5>
            <div class="row">
                <div class="col-md-6 mb-2"><small class="text-muted">Order ID</small><div>#<?= (int) $order['id_order'] ?></div></div>
                <div class="col-md-6 mb-2"><small class="text-muted">Tanggal Order</small><div><?= date('d M Y H:i', strtotime($order['tanggal_order'])) ?></div></div>
                <div class="col-md-6 mb-2"><small class="text-muted">Kategori Tiket</small><div><?= htmlspecialchars($order['nama_tiket']) ?></div></div>
                <div class="col-md-6 mb-2"><small class="text-muted">Jumlah Tiket</small><div><?= (int) $order['qty'] ?></div></div>
                <div class="col-md-6 mb-2"><small class="text-muted">Venue</small><div><?= htmlspecialchars($order['nama_venue'] ?? '-') ?></div></div>
                <div class="col-md-6 mb-2"><small class="text-muted">Jadwal Event</small><div><?= date('d M Y', strtotime($order['tanggal'])) ?>, <?= substr($order['jam_mulai'], 0, 5) ?> - <?= substr($order['jam_selesai'], 0, 5) ?></div></div>
                <div class="col-md-6 mb-2"><small class="text-muted">Total Bayar</small><div class="fw-semibold">Rp <?= number_format((int) $order['total'], 0, ',', '.') ?></div></div>
                <div class="col-md-6 mb-2">
                    <small class="text-muted">Status Order</small>
                    <div>
                        <?php
                        $status = strtolower($order['status'] ?? '');
                        $badge = $status === 'paid' ? 'success' : ($status === 'cancel' ? 'danger' : 'warning text-dark');
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($order['status']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-3">Daftar Kode Tiket</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Kode Tiket</th>
                            <th>Status Check-in</th>
                            <th>Waktu Check-in</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($daftarTiket) > 0): ?>
                            <?php foreach ($daftarTiket as $i => $t): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><span class="fw-semibold"><?= htmlspecialchars($t['kode_tiket']) ?></span></td>
                                    <td>
                                        <?php if (($t['status_checkin'] ?? '') === 'sudah'): ?>
                                            <span class="badge bg-success">Sudah Check-in</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Belum Check-in</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= !empty($t['waktu_checkin']) ? date('d M Y H:i', strtotime($t['waktu_checkin'])) : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada kode tiket.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
