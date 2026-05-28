<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    if (db_query($conn, "DELETE FROM reservasi WHERE id=$id")) {
        $_SESSION['flash_success'] = 'Reservasi berhasil dihapus.';
    } else {
        $_SESSION['flash_error'] = 'Gagal menghapus reservasi.';
    }
}
header('Location: ../reservasi.php');
exit;
