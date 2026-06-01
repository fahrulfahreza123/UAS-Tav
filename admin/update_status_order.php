<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$id_order = (int) ($_POST['id_order'] ?? 0);
$action = $_POST['action'] ?? '';
if ($id_order <= 0) {
    $_SESSION['error_admin'] = "Order tidak valid.";
    header("Location: dashboard.php");
    exit;
}
if (!in_array($action, ['paid', 'cancel'], true)) {
    $_SESSION['error_admin'] = "Aksi tidak valid.";
    header("Location: dashboard.php");
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT id_order, status, bukti_bayar FROM orders WHERE id_order = ? LIMIT 1 FOR UPDATE");
    $stmt->execute([$id_order]);
    $order = $stmt->fetch();

    if (!$order) {
        throw new Exception("Order tidak ditemukan.");
    }

    if (($order['status'] ?? '') !== 'pending') {
        throw new Exception("Hanya order pending yang bisa diproses.");
    }

    if ($action === 'paid') {
        if (empty($order['bukti_bayar'])) {
            throw new Exception("Bukti bayar belum tersedia.");
        }

        $update = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id_order = ?");
        $update->execute([$id_order]);

        $_SESSION['success_admin'] = "Order #{$id_order} berhasil dikonfirmasi menjadi paid.";
    } else {
        $detail = $pdo->prepare("SELECT id_tiket, qty FROM order_detail WHERE id_order = ?");
        $detail->execute([$id_order]);
        $items = $detail->fetchAll(PDO::FETCH_ASSOC);

        if (count($items) === 0) {
            throw new Exception("Detail order tidak ditemukan.");
        }

        $restoreKuota = $pdo->prepare("UPDATE tiket SET kuota = kuota + ? WHERE id_tiket = ?");
        foreach ($items as $item) {
            $restoreKuota->execute([(int) $item['qty'], (int) $item['id_tiket']]);
        }

        $update = $pdo->prepare("UPDATE orders SET status = 'cancel' WHERE id_order = ?");
        $update->execute([$id_order]);

        $_SESSION['success_admin'] = "Order #{$id_order} dibatalkan dan kuota tiket sudah dikembalikan.";
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error_admin'] = $e->getMessage();
}

header("Location: dashboard.php");
exit;
?>
