<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_event = (int) ($_POST['id_event'] ?? 0);
    $id_tiket = $_POST['id_tiket'] ?? null;
    $qty = (int) ($_POST['qty'] ?? 0);
    $id_user = $_SESSION['id_user'] ?? 0;
    $redirectDetail = "detail_event.php?id=" . $id_event;

    if (!$id_tiket || $qty <= 0 || !$id_user || $id_event <= 0) {
        $_SESSION['error_order'] = "Data pesanan tidak valid.";
        header("Location: " . ($id_event > 0 ? $redirectDetail : "dashboard.php"));
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Kunci baris tiket saat proses order untuk mencegah oversell saat request bersamaan.
        $stmt = $pdo->prepare("SELECT harga, kuota FROM tiket WHERE id_tiket = ? FOR UPDATE");
        $stmt->execute([$id_tiket]);
        $tiket = $stmt->fetch();

        if (!$tiket) {
            throw new Exception("Tiket tidak ditemukan.");
        }

        $kuotaSaatIni = (int) $tiket['kuota'];
        if ($qty > $kuotaSaatIni) {
            throw new Exception("Kuota tiket tidak mencukupi. Sisa kuota saat ini: " . max($kuotaSaatIni, 0));
        }

        $subtotal = $tiket['harga'] * $qty;

        $order = $pdo->prepare("INSERT INTO orders (id_user, tanggal_order, total, status) VALUES (?, NOW(), ?, 'pending')");
        $order->execute([$id_user, $subtotal]);
        $id_order = $pdo->lastInsertId();

        $detail = $pdo->prepare("INSERT INTO order_detail (id_order, id_tiket, qty, subtotal) VALUES (?, ?, ?, ?)");
        $detail->execute([$id_order, $id_tiket, $qty, $subtotal]);
        $id_detail = $pdo->lastInsertId();

        // Kurangi kuota fisik di tabel tiket setelah order berhasil dibuat.
        $updateKuota = $pdo->prepare("UPDATE tiket SET kuota = kuota - ? WHERE id_tiket = ?");
        $updateKuota->execute([$qty, $id_tiket]);

        // Buat 1 kode tiket unik untuk setiap quantity yang dibeli.
        $cekKode = $pdo->prepare("SELECT COUNT(*) FROM attendee WHERE kode_tiket = ?");
        $insertAttendee = $pdo->prepare("INSERT INTO attendee (id_detail, kode_tiket, status_checkin) VALUES (?, ?, 'belum')");

        for ($i = 0; $i < $qty; $i++) {
            do {
                $kode = 'TIK-' . strtoupper(bin2hex(random_bytes(3)));
                $cekKode->execute([$kode]);
                $sudahAda = (int) $cekKode->fetchColumn() > 0;
            } while ($sudahAda);

            $insertAttendee->execute([$id_detail, $kode]);
        }

        $pdo->commit();
        header("Location: pembayaran.php?id_order=$id_order");
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['error_order'] = $e->getMessage();
        header("Location: " . $redirectDetail);
        exit;
    }
}
