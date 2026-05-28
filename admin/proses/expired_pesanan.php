<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$result = db_query($conn,
    "UPDATE pesanan SET status_pembayaran='expired', updated_at=NOW()
     WHERE status_pembayaran='menunggu'
     AND payment_expired IS NOT NULL
     AND payment_expired < NOW()");

$affected = mysqli_affected_rows($conn);
$_SESSION['flash_success'] = "$affected pesanan berhasil ditandai sebagai expired.";
header('Location: ../pembayaran.php'); exit;
