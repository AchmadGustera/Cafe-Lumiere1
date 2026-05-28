<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../reservasi.php'); exit; }

$nama    = db_escape($conn, $_POST['nama_pelanggan'] ?? '');
$email   = db_escape($conn, $_POST['email'] ?? '');
$telp    = db_escape($conn, $_POST['no_telepon'] ?? '');
$tanggal = db_escape($conn, $_POST['tanggal_reservasi'] ?? '');
$jam     = db_escape($conn, $_POST['jam_reservasi'] ?? '');
$tamu    = (int)($_POST['jumlah_tamu'] ?? 0);
$catatan = db_escape($conn, $_POST['catatan'] ?? '');

if (empty($nama) || empty($telp) || empty($tanggal) || empty($jam) || $tamu < 1) {
    $_SESSION['flash_error'] = 'Mohon lengkapi semua field yang wajib diisi.';
    header('Location: ../reservasi.php'); exit;
}
if ($tanggal < date('Y-m-d')) {
    $_SESSION['flash_error'] = 'Tanggal reservasi tidak boleh di masa lalu.';
    header('Location: ../reservasi.php'); exit;
}

$kode = generate_kode('RES');
$sql  = "INSERT INTO reservasi (kode_reservasi, nama_pelanggan, email, no_telepon, tanggal_reservasi, jam_reservasi, jumlah_tamu, catatan)
         VALUES ('$kode','$nama','$email','$telp','$tanggal','$jam',$tamu,'$catatan')";

if (db_query($conn, $sql)) {
    // Simpan kode ke session agar banner tampil terus
    $_SESSION['kode_reservasi'] = $kode;
    $_SESSION['flash_success']  = 'success';
} else {
    $_SESSION['flash_error'] = 'Gagal menyimpan reservasi. Silakan coba lagi.';
}
header('Location: ../reservasi.php'); exit;
