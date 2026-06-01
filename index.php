<?php
session_start();
require_once 'config/koneksi.php';
$stmt = $pdo->query("SELECT event.*, venue.nama_venue FROM event LEFT JOIN venue ON event.id_venue = venue.id_venue");
$events = $stmt->fetchAll();
?>
<div class="row">
    <?php foreach($events as $e): ?>
    <div class="col-md-4">
        <div class="card">
            <img src="asset/poster/<?= $e['gambar_event'] ?>" class="card-img-top">
            <div class="card-body">
                <h5><?= $e['nama_event'] ?></h5>
                <p><?= $e['nama_venue'] ?></p>
                <a href="detail_event.php?id=<?= $e['id_event'] ?>" class="btn btn-primary">Lihat Tiket</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>