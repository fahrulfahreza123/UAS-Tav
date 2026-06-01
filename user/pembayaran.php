<?php
session_start();
require_once '../config/koneksi.php';

$id_order = $_GET['id_order'] ?? 0;

// Query diperbaiki: mengganti 'user' menjadi 'users' (sesuaikan jika nama tabel Anda berbeda)
$stmt = $pdo->prepare("SELECT o.*, u.nama FROM orders o JOIN users u ON o.id_user = u.id_user WHERE o.id_order = ?");
$stmt->execute([$id_order]);
$order = $stmt->fetch();

if (!$order) {
    die("Order tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .main-content { margin-left: 260px; padding: 40px; }
    </style>
</head>
<body class="bg-light">
    <?php include 'sidebar_user.php'; ?>

    <div class="main-content">
        <div class="card p-4 shadow-sm" style="max-width: 600px;">
            <h3 class="mb-4">Konfirmasi Pembayaran</h3>
            <div class="alert alert-info">
                Halo <b><?= htmlspecialchars($order['nama'] ?? 'User') ?></b>, silakan lakukan pembayaran untuk order <?= $order['id_order'] ?>.
            </div>
            
            <table class="table">
                <tr>
                    <td>Total Bayar</td>
                    <th class="text-primary">Rp <?= number_format($order['total']) ?></th>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><span class="badge bg-warning text-dark"><?= $order['status'] ?></span></td>
                </tr>
                <tr>
                    <td>Kode Tiket</td>
                    <td><span class="badge badge bg-primary text-white">AKAN DI MUNCULKAN SETELAH MENGIRIM BUKTI PEMBAYARAN<?= $order['kode_tiket'] ?></span></td>
                </tr>
            </table>

            <form action="proses_bayar.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_order" value="<?= $id_order ?>">
                <div class="mb-3">
                    <label class="form-label">Upload Bukti Transfer</label>
                    <input type="file" name="bukti" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Kirim Bukti Pembayaran</button>
            </form>
        </div>
    </div>
</body>
</html>