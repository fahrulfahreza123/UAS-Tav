<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$id = $_GET['id'];
$tiket = $pdo->prepare("SELECT * FROM tiket WHERE id_tiket = ?");
$tiket->execute([$id]);
$data = $tiket->fetch();

if (isset($_POST['btn_update'])) {
    $stmt = $pdo->prepare("UPDATE tiket SET id_event=?, nama_tiket=?, harga=?, kuota=? WHERE id_tiket=?");
    $stmt->execute([$_POST['id_event'], $_POST['nama_tiket'], $_POST['harga'], $_POST['kuota'], $id]);
    header("Location: tiket.php");
    exit;
}
$events = $pdo->query("SELECT id_event, nama_event FROM event")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin_style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card p-4">
        <form method="POST">
            <select name="id_event" class="form-select mb-3">
                <?php foreach ($events as $e): ?>
                    <option value="<?= $e['id_event'] ?>" <?= ($e['id_event'] == $data['id_event']) ? 'selected' : '' ?>><?= $e['nama_event'] ?></option>
                <?php endforeach; ?>
            </select>
            <select name="nama_tiket" class="form-select mb-3">
                <option value="Regular" <?= ($data['nama_tiket'] == 'Regular') ? 'selected' : '' ?>>Regular</option>
                <option value="VIP" <?= ($data['nama_tiket'] == 'VIP') ? 'selected' : '' ?>>VIP</option>
                <option value="VVIP" <?= ($data['nama_tiket'] == 'VVIP') ? 'selected' : '' ?>>VVIP</option>
            </select>
            <input type="number" name="harga" class="form-control mb-3" value="<?= $data['harga'] ?>">
            <input type="number" name="kuota" class="form-control mb-3" value="<?= $data['kuota'] ?>">
            <button type="submit" name="btn_update" class="btn btn-warning w-100">Update</button>
        </form>
    </div>
</div>
</body>
</html>