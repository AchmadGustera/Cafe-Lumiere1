<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

$action  = $_REQUEST['action'] ?? '';
$id_menu = (int)($_REQUEST['id_menu'] ?? 0);

if ($action === 'get') {
    $items = [];
    $total = 0;
    $total_items = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $items[] = $item;
            $total += $item['harga'] * $item['jumlah'];
            $total_items += $item['jumlah'];
        }
    }
    echo json_encode(['items' => $items, 'total' => $total, 'total_items' => $total_items]);
    exit;
}

if ($id_menu <= 0 || !isset($_SESSION['cart'][$id_menu])) {
    echo json_encode(['success' => false]);
    exit;
}

if ($action === 'plus') {
    $_SESSION['cart'][$id_menu]['jumlah']++;
} elseif ($action === 'minus') {
    $_SESSION['cart'][$id_menu]['jumlah']--;
    if ($_SESSION['cart'][$id_menu]['jumlah'] <= 0) {
        unset($_SESSION['cart'][$id_menu]);
    }
} elseif ($action === 'delete') {
    unset($_SESSION['cart'][$id_menu]);
}

echo json_encode(['success' => true]);
