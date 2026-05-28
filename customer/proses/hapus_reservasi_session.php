<?php
session_start();
unset($_SESSION['kode_reservasi']);
header('Location: ../index.php');
exit;
