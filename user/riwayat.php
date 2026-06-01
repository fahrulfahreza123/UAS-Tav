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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.main-content { margin-left: 260px; padding: 40px; }</style>
</head>
<body class="bg-light">
    <?php include 'sidebar_user.php'; ?>
    <div class="main-content">
        <h2>Riwayat Order Saya</h2>
        <table class="table bg-white shadow-sm mt-3">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Kode Tiket</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= htmlspecialchars($o['nama_event']) ?></td>
                    <td>Rp <?= number_format($o['total']) ?></td>
                    <td>
                        <?php
                        $status = strtolower($o['status'] ?? '');
                        $badge = $status === 'paid' ? 'success' : ($status === 'cancel' ? 'danger' : 'warning text-dark');
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($o['status']) ?></span>
                    </td>
                    <td>
                        <?php if (!empty($o['daftar_kode_tiket'])): ?>
                            <small><?= htmlspecialchars($o['daftar_kode_tiket']) ?></small>
                        <?php else: ?>
                            <span class="badge bg-secondary">Belum tersedia</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="detail_tiket.php?id_order=<?= (int) $o['id_order'] ?>" class="btn btn-sm btn-primary">Detail Tiket</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
