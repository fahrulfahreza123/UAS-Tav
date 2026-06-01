<?php
session_start();
require_once '../config/koneksi.php';

$id_order = $_GET['id_order'] ?? 0;

// Ambil data order + daftar kode tiket (jika ada)
$stmt = $pdo->prepare("SELECT 
                            o.*,
                            u.nama,
                            GROUP_CONCAT(a.kode_tiket ORDER BY a.id_attendee SEPARATOR ', ') AS daftar_kode_tiket
                        FROM orders o
                        JOIN users u ON o.id_user = u.id_user
                        LEFT JOIN order_detail od ON od.id_order = o.id_order
                        LEFT JOIN attendee a ON a.id_detail = od.id_detail
                        WHERE o.id_order = ?
                        GROUP BY o.id_order, u.nama");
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
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }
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
                    <td>
                        <?php if (($order['status'] ?? '') === 'paid' && !empty($order['daftar_kode_tiket'])): ?>
                            <span class="badge bg-success text-white"><?= htmlspecialchars($order['daftar_kode_tiket']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary text-white">Kode tiket akan tampil setelah pembayaran berhasil diverifikasi</span>
                        <?php endif; ?>
                    </td>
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