<?php
// ============================================
// config/database.php
// Konfigurasi Koneksi Database - Cafe Lumiere
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cafe_lumiere');
define('BASE_URL', 'http://localhost/cafe-lumiere/');

// Koneksi MySQLi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;padding:20px;background:#fee;color:#a00;border:1px solid #faa;border-radius:8px;margin:20px;">
        <strong>Koneksi Database Gagal!</strong><br>
        Error: ' . mysqli_connect_error() . '<br><br>
        Pastikan MySQL/XAMPP sudah berjalan dan database cafe_lumiere sudah diimport.
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');

function db_query($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        error_log("Query Error: " . mysqli_error($conn) . " | SQL: " . $sql);
        return false;
    }
    return $result;
}

function db_escape($conn, $str) {
    return mysqli_real_escape_string($conn, trim($str));
}

function generate_kode($prefix = 'ORD') {
    return $prefix . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
}

function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function menu_has_img($gambar) {
    if (!$gambar || $gambar === 'default.jpg') return false;
    $full_path = __DIR__ . '/../assets/img/menu/' . $gambar;
    return file_exists($full_path);
}
