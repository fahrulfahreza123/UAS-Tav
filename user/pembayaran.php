<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];
$id_order = (int) ($_GET['id_order'] ?? 0);

$stmt = $pdo->prepare("SELECT 
                            o.*,
                            u.nama,
                            GROUP_CONCAT(a.kode_tiket ORDER BY a.id_attendee SEPARATOR ', ') AS daftar_kode_tiket
                        FROM orders o
                        JOIN users u ON o.id_user = u.id_user
                        LEFT JOIN order_detail od ON od.id_order = o.id_order
                        LEFT JOIN attendee a ON a.id_detail = od.id_detail
                        WHERE o.id_order = ? AND o.id_user = ?
                        GROUP BY o.id_order, u.nama");
$stmt->execute([$id_order, $id_user]);
$order = $stmt->fetch();

if (!$order) {
    die("Order tidak ditemukan!");
}

$status = strtolower($order['status'] ?? '');
$badge = $status === 'paid' ? 'success' : ($status === 'cancel' ? 'danger' : 'warning text-dark');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - TiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="user_style.css" rel="stylesheet">
</head>

<body>
    <?php include 'sidebar_user.php'; ?>

    <main class="main-content">
        <div class="page-shell">
            <div class="page-header">
                <div>
                    <div class="eyebrow">Pembayaran</div>
                    <h1 class="page-title">Konfirmasi Pembayaran</h1>
                    <p class="page-subtitle">Upload bukti transfer agar admin bisa memverifikasi pesanan kamu.</p>
                </div>
                <a href="riwayat.php" class="btn btn-outline-secondary">Riwayat Order</a>
            </div>

            <div class="row g-4">
                <div class="col-lg-5">
                    <section class="content-card">
                        <div class="payment-total mb-4">
                            <div class="small text-white-50 mb-1">Total Bayar</div>
                            <div class="amount">Rp <?= number_format((int) $order['total'], 0, ',', '.'); ?></div>
                            <div class="mt-2">Order #<?= (int) $order['id_order']; ?></div>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Nama</div>
                                <div><?= htmlspecialchars($order['nama'] ?? 'User'); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div><span class="badge bg-<?= $badge; ?>"><?= htmlspecialchars($order['status']); ?></span></div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-lg-7">
                    <section class="content-card">
                        <h2 class="h5 fw-bold mb-3">Upload Bukti Transfer</h2>

                        <?php if ($status === 'paid' && !empty($order['daftar_kode_tiket'])): ?>
                            <div class="alert alert-success">
                                Pembayaran sudah diverifikasi. Kode tiket: <b><?= htmlspecialchars($order['daftar_kode_tiket']); ?></b>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                Setelah bukti dikirim, status pesanan akan menunggu verifikasi admin.
                            </div>
                        <?php endif; ?>

                        <form action="proses_bayar.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_order" value="<?= $id_order; ?>">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">File Bukti Transfer</label>
                                <input type="file" name="bukti" class="form-control" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Kirim Bukti Pembayaran</button>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
