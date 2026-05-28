<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$id     = (int)($_GET['id'] ?? 0);
$status = db_escape($conn, $_GET['status'] ?? '');
$allowed = ['lunas','gagal','menunggu','expired'];

if ($id <= 0 || !in_array($status, $allowed)) {
    $_SESSION['flash_error'] = 'Parameter tidak valid.';
    header('Location: ../pembayaran.php'); exit;
}

// Ambil data pesanan
$p = mysqli_fetch_assoc(db_query($conn, "SELECT * FROM pesanan WHERE id=$id LIMIT 1"));
if (!$p) { $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.'; header('Location: ../pembayaran.php'); exit; }

$status_lama = $p['status_pembayaran'];

// Update status
db_query($conn, "UPDATE pesanan SET status_pembayaran='$status', updated_at=NOW() WHERE id=$id");

// Log perubahan
$admin_id = (int)$_SESSION['admin_id'];
$ket = "Status diubah dari $status_lama ke $status oleh admin";
db_query($conn, "INSERT INTO payment_log (id_pesanan, kode_pesanan, metode, status_lama, status_baru, keterangan)
                 VALUES ($id, '{$p['kode_pesanan']}', '{$p['metode_pembayaran']}', '$status_lama', '$status', '$ket')");

// Jika lunas: catat ke laporan keuangan sebagai pemasukan
if ($status === 'lunas' && $status_lama !== 'lunas') {
    $kode_esc = db_escape($conn, $p['kode_pesanan']);
    $nama_esc = db_escape($conn, $p['nama_pelanggan']);
    $total    = (float)$p['total_harga'];
    $metode   = ucfirst($p['metode_pembayaran']);
    $ket_lk   = db_escape($conn, "Pembayaran $metode - Pesanan {$p['kode_pesanan']} a.n. {$p['nama_pelanggan']}");
    db_query($conn, "INSERT INTO laporan_keuangan (jenis, kategori, keterangan, jumlah, tanggal, referensi, created_by)
                     VALUES ('pemasukan','Penjualan','$ket_lk',$total,CURDATE(),'$kode_esc',$admin_id)");
}

$pesan = [
    'lunas'   => '✅ Pembayaran berhasil dikonfirmasi sebagai LUNAS.',
    'gagal'   => '❌ Pesanan ditandai sebagai GAGAL.',
    'expired' => '⏰ Pesanan ditandai sebagai EXPIRED.',
    'menunggu'=> '🔄 Status dikembalikan ke MENUNGGU.',
];
$_SESSION['flash_success'] = $pesan[$status] ?? 'Status berhasil diperbarui.';

// Redirect ke halaman asal
$ref = $_SERVER['HTTP_REFERER'] ?? '';
if (strpos($ref, 'detail_pesanan') !== false) {
    header("Location: ../detail_pesanan.php?id=$id");
} else {
    header('Location: ../pembayaran.php');
}
exit;
