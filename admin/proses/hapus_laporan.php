<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$id    = (int)($_GET['id'] ?? 0);
$bulan = (int)($_GET['bulan'] ?? date('m'));
$tahun = (int)($_GET['tahun'] ?? date('Y'));

if ($id > 0 && db_query($conn, "DELETE FROM laporan_keuangan WHERE id=$id")) {
    $_SESSION['flash_success'] = 'Entri berhasil dihapus.';
} else {
    $_SESSION['flash_error'] = 'Gagal menghapus entri.';
}
header("Location: ../laporan.php?bulan=$bulan&tahun=$tahun"); exit;
