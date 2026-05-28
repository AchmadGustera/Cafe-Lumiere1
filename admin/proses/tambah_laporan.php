<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../laporan.php'); exit; }

$jenis      = db_escape($conn, $_POST['jenis'] ?? '');
$kategori   = db_escape($conn, $_POST['kategori'] ?? '');
$keterangan = db_escape($conn, $_POST['keterangan'] ?? '');
$jumlah     = (float)($_POST['jumlah'] ?? 0);
$tanggal    = db_escape($conn, $_POST['tanggal'] ?? date('Y-m-d'));
$referensi  = db_escape($conn, $_POST['referensi'] ?? '');
$bulan      = (int)($_POST['redirect_bulan'] ?? date('m'));
$tahun      = (int)($_POST['redirect_tahun'] ?? date('Y'));
$admin_id   = (int)$_SESSION['admin_id'];

if (!in_array($jenis, ['pemasukan','pengeluaran']) || empty($keterangan) || $jumlah <= 0) {
    $_SESSION['flash_error'] = 'Data tidak valid. Periksa kembali isian form.';
    header("Location: ../laporan.php?bulan=$bulan&tahun=$tahun"); exit;
}

$sql = "INSERT INTO laporan_keuangan (jenis, kategori, keterangan, jumlah, tanggal, referensi, created_by)
        VALUES ('$jenis','$kategori','$keterangan',$jumlah,'$tanggal','$referensi',$admin_id)";

if (db_query($conn, $sql)) {
    $_SESSION['flash_success'] = 'Entri berhasil ditambahkan.';
} else {
    $_SESSION['flash_error'] = 'Gagal menyimpan entri: ' . mysqli_error($conn);
}
header("Location: ../laporan.php?bulan=$bulan&tahun=$tahun"); exit;
