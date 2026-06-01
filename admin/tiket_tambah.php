<?php
// admin/tiket_tambah.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$error = '';
$sukses = '';

// Ambil list event untuk dropdown
try {
    $query_event = "SELECT id_event, nama_event FROM event";
    $stmt_event = $pdo->query($query_event);
    $data_event = $stmt_event->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Gagal mengambil data event: " . $e->getMessage();
}

if (isset($_POST['simpan_tiket'])) {
    $id_event = $_POST['id_event'];
    $nama_tiket = $_POST['nama_tiket']; // Sesuai kolom database
    $harga = $_POST['harga'];
    $kuota = $_POST['kuota'];           // Sesuai kolom database

    if (empty($id_event)) {
        $error = "Silakan pilih event acara terlebih dahulu.";
    } else {
        try {
            // Memastikan query INSERT sesuai dengan nama kolom di tabel 'tiket'
            $query = "INSERT INTO tiket (id_event, nama_tiket, harga, kuota) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$id_event, $nama_tiket, $harga, $kuota]);
            
            $sukses = "Pengaturan tiket berhasil disimpan!";
        } catch (PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Kategori & Harga Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
    <link href="admin_style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <a href="tiket.php" class="text-decoration-none text-secondary">← Kembali</a>
            <div class="card shadow-sm border-0 mt-3 p-4">
                <h3 class="fw-bold mb-4">Atur Kategori & Harga Tiket</h3>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($sukses): ?>
                    <div class="alert alert-success"><?= $sukses ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pilih Event Acara</label>
                        <select name="id_event" class="form-select" required>
                            <option value="">-- Pilih Event --</option>
                            <?php foreach ($data_event as $ev): ?>
                                <option value="<?= $ev['id_event'] ?>"><?= htmlspecialchars($ev['nama_event']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jenis/Kategori Kelas Tiket</label>
                        <select name="nama_tiket" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Regular">Regular</option>
                            <option value="VIP">VIP</option>
                            <option value="VVIP">VVIP</option>
                            <option value="Festival">Festival</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Per Tiket (Rupiah)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 150000" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah Kuota Tiket</label>
                        <input type="number" name="kuota" class="form-control" placeholder="Contoh: 1000" required>
                    </div>
                    
                    <button type="submit" name="simpan_tiket" class="btn btn-primary w-100 py-2">Simpan Pengaturan Tiket</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.