<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$id     = (int)($_GET['id'] ?? 0);
$action = db_escape($conn, $_GET['action'] ?? '');

if ($id > 0 && in_array($action, ['batal', 'konfirmasi'])) {
    $status = ($action === 'konfirmasi') ? 'dikonfirmasi' : 'dibatalkan';
    if (db_query($conn, "UPDATE reservasi SET status='$status' WHERE id=$id")) {
        $msg = ($action === 'konfirmasi') ? 'Reservasi berhasil dikonfirmasi.' : 'Reservasi berhasil dibatalkan.';
        $_SESSION['flash_success'] = $msg;
    } else {
        $_SESSION['flash_error'] = 'Gagal mengubah status reservasi.';
    }
}
header('Location: ../reservasi.php');
exit;
