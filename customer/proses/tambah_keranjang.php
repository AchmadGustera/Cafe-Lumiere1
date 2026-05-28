<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method tidak valid']);
    exit;
}

$id_menu = (int)($_POST['id_menu'] ?? 0);
if ($id_menu <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID menu tidak valid']);
    exit;
}

// Cek menu ada di database
$menu = db_query($conn, "SELECT * FROM menu WHERE id=$id_menu AND tersedia=1");
if (!$menu || mysqli_num_rows($menu) === 0) {
    echo json_encode(['success' => false, 'message' => 'Menu tidak tersedia']);
    exit;
}
$m = mysqli_fetch_assoc($menu);

// Tambah ke session cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_SESSION['cart'][$id_menu])) {
    $_SESSION['cart'][$id_menu]['jumlah']++;
} else {
    $_SESSION['cart'][$id_menu] = [
        'id_menu'   => $m['id'],
        'nama_menu' => $m['nama_menu'],
        'harga'     => $m['harga'],
        'jumlah'    => 1
    ];
}

$total_items = 0;
foreach ($_SESSION['cart'] as $item) $total_items += $item['jumlah'];

echo json_encode([
    'success'     => true,
    'total_items' => $total_items,
    'message'     => 'Item ditambahkan ke keranjang'
]);
