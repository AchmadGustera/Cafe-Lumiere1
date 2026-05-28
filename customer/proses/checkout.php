<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    header('Location: ../pembayaran.php'); exit;
}

$nama    = db_escape($conn, $_POST['nama_pelanggan'] ?? '');
$email   = db_escape($conn, $_POST['email'] ?? '');
$telp    = db_escape($conn, $_POST['no_telepon'] ?? '');
$catatan = db_escape($conn, $_POST['catatan'] ?? '');
$metode  = db_escape($conn, $_POST['metode_pembayaran'] ?? 'cash');

if (empty($nama)) {
    $_SESSION['flash_error'] = 'Nama pelanggan wajib diisi.';
    header('Location: ../pembayaran.php'); exit;
}

$allowed_metode = ['cash','transfer','qris'];
if (!in_array($metode, $allowed_metode)) $metode = 'cash';

// Hitung total
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += (float)$item['harga'] * (int)$item['jumlah'];
}
$pajak = round($subtotal * 0.11);
$total = $subtotal + $pajak;

// Pastikan kolom subtotal, pajak, payment_expired, payment_token ada di tabel
// (auto-migrate jika user masih pakai database lama)
$cols = [];
$r = mysqli_query($conn, "SHOW COLUMNS FROM pesanan");
while ($c = mysqli_fetch_assoc($r)) $cols[] = $c['Field'];

if (!in_array('subtotal', $cols))
    mysqli_query($conn, "ALTER TABLE pesanan ADD COLUMN subtotal DECIMAL(12,2) DEFAULT 0 AFTER total_harga");
if (!in_array('pajak', $cols))
    mysqli_query($conn, "ALTER TABLE pesanan ADD COLUMN pajak DECIMAL(12,2) DEFAULT 0 AFTER subtotal");
if (!in_array('payment_expired', $cols))
    mysqli_query($conn, "ALTER TABLE pesanan ADD COLUMN payment_expired DATETIME DEFAULT NULL");
if (!in_array('payment_token', $cols))
    mysqli_query($conn, "ALTER TABLE pesanan ADD COLUMN payment_token VARCHAR(255) DEFAULT NULL");
if (!in_array('payment_url', $cols))
    mysqli_query($conn, "ALTER TABLE pesanan ADD COLUMN payment_url VARCHAR(500) DEFAULT NULL");
if (!in_array('updated_at', $cols))
    mysqli_query($conn, "ALTER TABLE pesanan ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");

// Pastikan tabel payment_log ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS payment_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    kode_pesanan VARCHAR(20) NOT NULL,
    metode VARCHAR(50) NOT NULL,
    status_lama VARCHAR(50),
    status_baru VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Pastikan tabel laporan_keuangan ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS laporan_keuangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('pemasukan','pengeluaran') NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    keterangan TEXT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal DATE NOT NULL,
    referensi VARCHAR(50) DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Expired time untuk transfer/qris
$expired_sql = 'NULL';
if (in_array($metode, ['transfer','qris'])) {
    $expired = date('Y-m-d H:i:s', strtotime('+24 hours'));
    $expired_sql = "'$expired'";
}

$kode = generate_kode('ORD');

$sql = "INSERT INTO pesanan
        (kode_pesanan, nama_pelanggan, email, no_telepon,
         subtotal, pajak, total_harga,
         metode_pembayaran, payment_expired, catatan, status_pembayaran)
        VALUES
        ('$kode', '$nama', '$email', '$telp',
         $subtotal, $pajak, $total,
         '$metode', $expired_sql, '$catatan', 'menunggu')";

if (!db_query($conn, $sql)) {
    $_SESSION['flash_error'] = 'Gagal membuat pesanan: ' . mysqli_error($conn);
    header('Location: ../pembayaran.php'); exit;
}

$id_pesanan = (int)mysqli_insert_id($conn);

// Simpan detail pesanan
foreach ($_SESSION['cart'] as $item) {
    $nm   = db_escape($conn, $item['nama_menu']);
    $hrg  = (float)$item['harga'];
    $qty  = (int)$item['jumlah'];
    $sub  = $hrg * $qty;
    $id_m = (int)$item['id_menu'];
    db_query($conn, "INSERT INTO detail_pesanan
                     (id_pesanan, id_menu, nama_menu, harga_satuan, jumlah, subtotal)
                     VALUES ($id_pesanan, $id_m, '$nm', $hrg, $qty, $sub)");
}

// Log pembayaran
db_query($conn, "INSERT INTO payment_log
                 (id_pesanan, kode_pesanan, metode, status_lama, status_baru, keterangan)
                 VALUES ($id_pesanan, '$kode', '$metode', '', 'menunggu', 'Pesanan dibuat customer')");

// Cash: langsung lunas + catat pemasukan
if ($metode === 'cash') {
    db_query($conn, "UPDATE pesanan SET status_pembayaran='lunas' WHERE id=$id_pesanan");
    db_query($conn, "INSERT INTO laporan_keuangan
                     (jenis, kategori, keterangan, jumlah, tanggal, referensi)
                     VALUES ('pemasukan','Penjualan',
                     'Cash - Pesanan $kode a.n. $nama',
                     $total, CURDATE(), '$kode')");
    db_query($conn, "INSERT INTO payment_log
                     (id_pesanan, kode_pesanan, metode, status_lama, status_baru, keterangan)
                     VALUES ($id_pesanan, '$kode', 'cash', 'menunggu', 'lunas', 'Cash - otomatis lunas')");
}

$_SESSION['cart']            = [];
$_SESSION['last_order_kode'] = $kode;
$_SESSION['flash_success']   = 'success';
header('Location: ../pembayaran.php');
exit;
