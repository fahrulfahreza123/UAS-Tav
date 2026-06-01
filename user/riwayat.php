<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query = $pdo->prepare("SELECT 
                            o.*,
                            e.nama_event,
                            GROUP_CONCAT(a.kode_tiket ORDER BY a.id_attendee SEPARATOR ', ') AS daftar_kode_tiket
                        FROM orders o
                        JOIN order_detail od ON o.id_order = od.id_order
                        JOIN tiket t ON od.id_tiket = t.id_tiket
                        JOIN event e ON t.id_event = e.id_event
                        LEFT JOIN attendee a ON a.id_detail = od.id_detail
                        WHERE o.id_user = ?
                        GROUP BY o.id_order, e.nama_event
                        ORDER BY o.id_order DESC");
$query->execute([$id_user]);
$orders = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Order - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="user_style.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar_user.php'; ?>

    <main class="main-content">
        <div class="page-shell">
            <div class="page-header">
                <div>
                    <div class="eyebrow">Riwayat</div>
                    <h1 class="page-title">Order Saya</h1>
                    <p class="page-subtitle">Pantau status pembayaran dan lihat kode tiket dari pesanan yang sudah dibuat.</p>
                </div>
                <a href="dashboard.php" class="btn btn-primary">Cari Event</a>
            </div>

            <div class="content-card table-card p-0">
                <?php if (count($orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table align-middle order-table">
                            <thead>
                                <tr>
                                    <th class="col-event">Event</th>
                                    <th class="col-total">Total</th>
                                    <th class="col-status">Status</th>
                                    <th class="col-code">Kode Tiket</th>
                                    <th class="col-action text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $o): ?>
                                    <tr>
                                        <td>
                                            <div class="order-event-name"><?= htmlspecialchars($o['nama_event']); ?></div>
                                            <div class="order-id">Order #<?= (int) $o['id_order']; ?></div>
                                        </td>
                                        <td>
                                            <span class="order-total">Rp <?= number_format((int) $o['total'], 0, ',', '.'); ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $status = strtolower($o['status'] ?? '');
                                            $badge = $status === 'paid' ? 'success' : ($status === 'cancel' ? 'danger' : 'warning text-dark');
                                            ?>
                                            <span class="badge bg-<?= $badge; ?>"><?= htmlspecialchars($o['status']); ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($o['daftar_kode_tiket']) && $status === 'paid'): ?>
                                                <span class="ticket-code-list"><?= htmlspecialchars($o['daftar_kode_tiket']); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Belum tersedia</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="table-actions">
                                                <?php if ($status !== 'paid' && $status !== 'cancel'): ?>
                                                    <a href="pembayaran.php?id_order=<?= (int) $o['id_order']; ?>" class="btn btn-sm btn-success">Bayar</a>
                                                <?php endif; ?>
                                                <a href="detail_tiket.php?id_order=<?= (int) $o['id_order']; ?>" class="btn btn-sm btn-primary">Detail</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h2 class="h5 fw-bold">Belum ada order</h2>
                        <p class="mb-0">Event yang kamu pesan akan muncul di sini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
