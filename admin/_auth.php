<?php
// admin/_auth.php - Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
    header('Location: login.php');
    exit;
}
