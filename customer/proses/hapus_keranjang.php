<?php
session_start();
if (isset($_POST['id_menu'])) {
    $id = (int)$_POST['id_menu'];
    unset($_SESSION['cart'][$id]);
}
header('Content-Type: application/json');
echo json_encode(['success' => true]);
