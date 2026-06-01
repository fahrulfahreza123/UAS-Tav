<?php
// admin/voucher_edit.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

// Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    header("Location: voucher.php");
    exit;
}

$id = $_GET['id'];

// Ambil data voucher berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM voucher WHERE id_voucher = ?");
$stmt->execute([$id]);
$v = $stmt->fetch();

// Jika data tidak ditemukan
if (!$v) {
    echo "Voucher tidak ditemukan.";
    exit;
}

// Proses Update Data
if (isset($_POST['btn_update'])) {
    $kode = strtoupper(trim($_POST['kode_voucher']));
    $potongan = intval($_POST['potongan']);
    $kuota = intval($_POST['kuota']);
    $status = $_POST['status'];

    $sql = "UPDATE voucher SET kode_voucher=?, potongan=?, kuota=?, status=? WHERE id_voucher=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$kode, $potongan, $kuota, $status, $id]);
    
    $_SESSION['success'] = "Data voucher berhasil diperbarui!";
    header("Location: voucher.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Voucher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin_style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <a href="voucher.php">← Kembali</a>
            <div class="card shadow-sm border-0 mt-3 p-4">
                <h3 class="fw-bold mb-4">Edit Voucher</h3>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label>Kode Voucher</label>
                        <input type="text" name="kode_voucher" class="form-control" value="<?= htmlspecialchars($v['kode_voucher']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Nominal Potongan (Rp)</label>
                        <input type="number" name="potongan" class="form-control" value="<?= $v['potongan']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Kuota</label>
                        <input type="number" name="kuota" class="form-control" value="<?= $v['kuota']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" <?= $v['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="nonaktif" <?= $v['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                    <button type="submit" name="btn_update" class="btn btn-primary w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>