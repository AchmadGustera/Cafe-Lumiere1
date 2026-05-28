<?php
session_start();
require_once '../../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../menu.php'); exit; }

$action    = $_POST['action'] ?? 'tambah';
$id        = (int)($_POST['id'] ?? 0);
$nama      = db_escape($conn, $_POST['nama_menu'] ?? '');
$harga     = (float)($_POST['harga'] ?? 0);
$id_kat    = (int)($_POST['id_kategori'] ?? 0);
$deskripsi = db_escape($conn, $_POST['deskripsi'] ?? '');
$tersedia  = (int)($_POST['tersedia'] ?? 1);

// Validasi dasar
if (empty($nama) || $harga <= 0 || $id_kat <= 0) {
    $_SESSION['flash_error'] = 'Nama menu, harga, dan kategori wajib diisi.';
    header('Location: ../menu.php');
    exit;
}

// ============================================================
// PROSES UPLOAD GAMBAR
// Path dari admin/proses/ ke assets/img/menu/ = ../../assets/img/menu/
// ============================================================
$gambar_baru = null;

if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {

    $allowed_ext  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $allowed_mime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $max_size     = 2 * 1024 * 1024; // 2MB

    $file_name = $_FILES['gambar']['name'];
    $file_tmp  = $_FILES['gambar']['tmp_name'];
    $file_size = $_FILES['gambar']['size'];
    $file_mime = mime_content_type($file_tmp);
    $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Validasi ekstensi & MIME
    if (!in_array($ext, $allowed_ext)) {
        $_SESSION['flash_error'] = 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.';
        header('Location: ../menu.php');
        exit;
    }
    if (!in_array($file_mime, $allowed_mime)) {
        $_SESSION['flash_error'] = 'Tipe file tidak valid.';
        header('Location: ../menu.php');
        exit;
    }
    if ($file_size > $max_size) {
        $_SESSION['flash_error'] = 'Ukuran gambar maksimal 2MB.';
        header('Location: ../menu.php');
        exit;
    }

    // Buat nama file unik
    $filename   = 'menu_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $upload_dir = realpath(__DIR__ . '/../../assets/img/menu');

    // Buat folder jika belum ada
    if (!$upload_dir) {
        $upload_dir = __DIR__ . '/../../assets/img/menu';
        mkdir($upload_dir, 0755, true);
        $upload_dir = realpath($upload_dir);
    }

    $upload_path = $upload_dir . '/' . $filename;

    if (move_uploaded_file($file_tmp, $upload_path)) {
        $gambar_baru = $filename;
    } else {
        $_SESSION['flash_error'] = 'Gagal mengupload gambar. Pastikan folder assets/img/menu/ memiliki izin write (chmod 755).';
        header('Location: ../menu.php');
        exit;
    }
}

// ============================================================
// SIMPAN KE DATABASE
// ============================================================
if ($action === 'edit' && $id > 0) {
    // Jika tidak ada gambar baru, pertahankan gambar lama
    if ($gambar_baru) {
        $gambar_db = db_escape($conn, $gambar_baru);
        // Hapus gambar lama (opsional)
        $lama = mysqli_fetch_assoc(db_query($conn, "SELECT gambar FROM menu WHERE id=$id"));
        if ($lama && $lama['gambar'] && $lama['gambar'] !== 'default.jpg') {
            $old_path = __DIR__ . '/../../assets/img/menu/' . $lama['gambar'];
            if (file_exists($old_path)) @unlink($old_path);
        }
        $sql = "UPDATE menu SET nama_menu='$nama', harga=$harga, id_kategori=$id_kat,
                deskripsi='$deskripsi', gambar='$gambar_db', tersedia=$tersedia WHERE id=$id";
    } else {
        $sql = "UPDATE menu SET nama_menu='$nama', harga=$harga, id_kategori=$id_kat,
                deskripsi='$deskripsi', tersedia=$tersedia WHERE id=$id";
    }
    $msg = 'Menu berhasil diperbarui.';
} else {
    $gambar_db = $gambar_baru ? db_escape($conn, $gambar_baru) : 'default.jpg';
    $sql = "INSERT INTO menu (nama_menu, harga, id_kategori, deskripsi, gambar, tersedia)
            VALUES ('$nama', $harga, $id_kat, '$deskripsi', '$gambar_db', $tersedia)";
    $msg = "Menu '<strong>$nama</strong>' berhasil ditambahkan.";
}

if (db_query($conn, $sql)) {
    $_SESSION['flash_success'] = $msg;
} else {
    $_SESSION['flash_error'] = 'Gagal menyimpan menu: ' . mysqli_error($conn);
}

header('Location: ../menu.php');
exit;
