<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query = $pdo->prepare("SELECT o.*, e.nama_event FROM orders o 
                        JOIN order_detail od ON o.id_order = od.id_order 
                        JOIN tiket t ON od.id_tiket = t.id_tiket 
                        JOIN event e ON t.id_event = e.id_event 
                        WHERE o.id_user = ?");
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
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= htmlspecialchars($o['nama_event']) ?></td>
                    <td>Rp <?= number_format($o['total']) ?></td>
                    <td><span class="badge bg-warning"><?= $o['status'] ?></span></td>
                    <td><span class="badge bg-info">INI KODE TIKET</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>