<?php
// admin/voucher_tambah.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$error = '';
$sukses = '';

if (isset($_POST['terbit_voucher'])) {
    $kode = strtoupper(trim($_POST['kode_voucher']));
    $potongan = intval($_POST['potongan']); // Diubah dari potongan_harga ke potongan
    $kuota = intval($_POST['kuota']);
    $status = $_POST['status'];

    try {
        $query = "INSERT INTO voucher (kode_voucher, potongan, kuota, status) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$kode, $potongan, $kuota, $status]);
        $sukses = "Kode voucher diskon baru berhasil diterbitkan!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Gagal: Kode voucher '$kode' sudah ada. Silakan gunakan kode lain.";
        } else {
            $error = "Gagal menerbitkan voucher: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Kupon Diskon Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin_style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <a href="voucher.php">← Kembali</a>
            <div class="card shadow-sm border-0 mt-3 p-4">
                <h3 class="fw-bold mb-4">Buat Kupon Diskon Baru</h3>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                <?php if ($sukses): ?><div class="alert alert-success"><?= $sukses ?></div><?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label>Kode Voucher</label>
                        <input type="text" name="kode_voucher" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nominal Potongan (Rp)</label>
                        <input type="number" name="potongan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kuota</label>
                        <input type="number" name="kuota" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <button type="submit" name="terbit_voucher" class="btn btn-warning w-100">Terbitkan Kode Voucher</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>