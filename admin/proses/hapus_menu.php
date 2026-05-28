<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    if (db_query($conn, "DELETE FROM menu WHERE id=$id")) {
        $_SESSION['flash_success'] = 'Menu berhasil dihapus.';
    } else {
        $_SESSION['flash_error'] = 'Gagal menghapus menu.';
    }
}
header('Location: ../menu.php');
exit;
