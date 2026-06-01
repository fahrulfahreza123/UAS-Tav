<?php
session_start();
require_once '../config/koneksi.php';

$id_event = $_GET['id'] ?? 0;
$e = $pdo->prepare("SELECT * FROM event WHERE id_event = ?");
$e->execute([$id_event]);
$event = $e->fetch();

$tikets = $pdo->prepare("SELECT * FROM tiket WHERE id_event = ?");
$tikets->execute([$id_event]);
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.main-content { margin-left: 260px; padding: 40px; }</style>
</head>
<body class="bg-light">
    <?php include 'sidebar_user.php'; ?>
    <div class="main-content">
        <div class="card p-4 shadow-sm" style="max-width: 600px;">
            <h2><?= htmlspecialchars($event['nama_event'] ?? 'Event') ?></h2>
            <form action="proses_order.php" method="POST">
                <input type="hidden" name="id_event" value="<?= $id_event ?>">
                <div class="mb-3">
                    <label>Pilih Kategori Tiket</label>
                    <select name="id_tiket" class="form-control" required>
                        <option value="">-- Pilih Tiket --</option>
                        <?php while($t = $tikets->fetch()): ?>
                            <option value="<?= $t['id_tiket'] ?? '' ?>">
                                <?= htmlspecialchars($t['nama_tiket'] ?? 'Tiket') ?> - Rp <?= number_format($t['harga'] ?? 0) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Jumlah Tiket</label>
                    <input type="number" name="qty" class="form-control" min="1" required>
                </div>
                <?php if (isset($_SESSION['error_order'])): ?>
                    <div class="alert alert-warning py-2">
                        <?= htmlspecialchars($_SESSION['error_order']) ?>
                    </div>
                    <?php unset($_SESSION['error_order']); ?>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>
