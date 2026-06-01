<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tiket = $_POST['id_tiket'] ?? null;
    $qty = $_POST['qty'] ?? 0;
    $id_user = $_SESSION['id_user'] ?? 0;

    if (!$id_tiket || $qty <= 0) die("Data tidak valid.");

    $stmt = $pdo->prepare("SELECT harga FROM tiket WHERE id_tiket = ?");
    $stmt->execute([$id_tiket]);
    $tiket = $stmt->fetch();

    $subtotal = $tiket['harga'] * $qty;

    $order = $pdo->prepare("INSERT INTO orders (id_user, tanggal_order, total, status) VALUES (?, NOW(), ?, 'pending')");
    $order->execute([$id_user, $subtotal]);
    $id_order = $pdo->lastInsertId();

    $detail = $pdo->prepare("INSERT INTO order_detail (id_order, id_tiket, qty, subtotal) VALUES (?, ?, ?, ?)");
    $detail->execute([$id_order, $id_tiket, $qty, $subtotal]);
    
    header("Location: pembayaran.php?id_order=$id_order");
    exit;
}
?>