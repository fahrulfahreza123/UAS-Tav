<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';
require_once '../includes/helpers/format.php';

$pesan = '';
$tipe_pesan = '';

if (isset($_POST['btn_checkin'])) {
    $kode = trim($_POST['kode_tiket']);

    $stmt = $pdo->prepare("\n        SELECT a.*, o.status AS status_order\n        FROM attendee a\n        JOIN order_detail od ON od.id_detail = a.id_detail\n        JOIN orders o ON o.id_order = od.id_order\n        WHERE a.kode_tiket = ?\n    ");
    $stmt->execute([$kode]);
    $tiket = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($tiket) {
        $statusOrder = strtolower(trim((string) ($tiket['status_order'] ?? '')));
        if ($statusOrder !== 'paid') {
            $pesan = $statusOrder === 'cancel'
                ? 'Order tiket ini sudah dibatalkan (cancel), tidak bisa check-in.'
                : 'Order tiket ini belum paid, tidak bisa check-in.';
            $tipe_pesan = 'warning';
        } elseif (($tiket['status_checkin'] ?? '') === 'sudah') {
            $pesan = 'Tiket sudah digunakan sebelumnya!';
            $tipe_pesan = 'warning';
        } else {
            $update = $pdo->prepare("UPDATE attendee SET status_checkin = 'sudah', waktu_checkin = NOW() WHERE kode_tiket = ?");
            if ($update->execute([$kode])) {
                $pesan = 'Check-in berhasil! Tiket valid.';
                $tipe_pesan = 'success';
            }
        }
    } else {
        $pesan = 'Kode tiket tidak ditemukan.';
        $tipe_pesan = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check-in Tiket - KelolaTiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); background: #fff; }
    </style>
    <link href="admin_style.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/../includes/partials/admin_sidebar.php'; ?>

<div class="main-content">
    <h2 class="fw-bold mb-4">Check-in Tiket Peserta</h2>

    <div class="card card-custom p-4" style="max-width: 500px;">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Masukkan/Scan Kode Tiket</label>
                <input type="text" name="kode_tiket" class="form-control" placeholder="Contoh: TIKET-12345" required autofocus>
            </div>
            <button type="submit" name="btn_checkin" class="btn btn-primary w-100">Proses Check-in</button>
        </form>

        <?php if ($pesan): ?>
            <div class="alert alert-<?= htmlspecialchars($tipe_pesan) ?> mt-3">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
