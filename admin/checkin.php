<?php
// admin/checkin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$pesan = "";
$tipe_pesan = "";

if (isset($_POST['btn_checkin'])) {
    $kode = trim($_POST['kode_tiket']);
    
    // Cek apakah tiket ada dan belum di-checkin
    $stmt = $pdo->prepare("SELECT * FROM attendee WHERE kode_tiket = ?");
    $stmt->execute([$kode]);
    $tiket = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($tiket) {
        if ($tiket['status_checkin'] == 'sudah') {
            $pesan = "⚠️ Tiket sudah digunakan sebelumnya!";
            $tipe_pesan = "warning";
        } else {
            // Update status ke 'sudah' dan catat waktu
            $update = $pdo->prepare("UPDATE attendee SET status_checkin = 'sudah', waktu_checkin = NOW() WHERE kode_tiket = ?");
            if ($update->execute([$kode])) {
                $pesan = "✅ Check-in berhasil! Tiket valid.";
                $tipe_pesan = "success";
            }
        }
    } else {
        $pesan = "❌ Kode tiket tidak ditemukan.";
        $tipe_pesan = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Check-in Tiket - KelolaTiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Menggunakan style yang konsisten dengan halaman admin lainnya */
        :root { --primary: #4f46e5; --sidebar-bg: #0f172a; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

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
            <div class="alert alert-<?= $tipe_pesan ?> mt-3">
                <?= $pesan ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>