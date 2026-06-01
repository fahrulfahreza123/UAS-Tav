<?php
session_start();
require_once '../config/koneksi.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_order = $_POST['id_order'];
    
    // 1. Cek apakah ada file yang diupload
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === 0) {
        
        // 2. Buat nama file unik untuk menghindari duplikasi
        $file_name = time() . '_' . $_FILES['bukti']['name'];
        $tmp_name = $_FILES['bukti']['tmp_name'];
        $upload_dir = '../asset/bukti/';
        
        // 3. Pastikan folder tujuan ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // 4. Pindahkan file ke folder tujuan
        if (move_uploaded_file($tmp_name, $upload_dir . $file_name)) {
            
            // 5. Update tabel orders dengan nama file bukti_bayar
            // Pastikan kolom 'bukti_bayar' sudah ada di tabel 'orders'
            $stmt = $pdo->prepare("UPDATE orders SET status = 'menunggu verifikasi', bukti_bayar = ? WHERE id_order = ?");
            $stmt->execute([$file_name, $id_order]);

            echo "<script>alert('Bukti pembayaran berhasil dikirim!'); window.location='riwayat.php';</script>";
        } else {
            echo "<script>alert('Gagal mengupload file ke server!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Harap pilih file bukti pembayaran yang valid!'); window.history.back();</script>";
    }
} else {
    // Jika akses langsung ke file ini, kembalikan ke dashboard
    header("Location: dashboard.php");
    exit;
}
?>