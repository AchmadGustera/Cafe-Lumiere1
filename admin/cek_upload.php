<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$upload_dir  = realpath(__DIR__ . '/../assets/img/menu');
$is_dir      = is_dir(__DIR__ . '/../assets/img/menu');
$is_writable = $is_dir && is_writable(__DIR__ . '/../assets/img/menu');
$php_upload  = ini_get('upload_max_filesize');
$post_max    = ini_get('post_max_size');
$file_uploads = ini_get('file_uploads');

// Test tulis file
$test_write = false;
if ($is_writable) {
    $test_file = __DIR__ . '/../assets/img/menu/.write_test';
    $test_write = file_put_contents($test_file, 'test') !== false;
    if ($test_write) @unlink($test_file);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cek Upload - Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="menu.php" class="active"><span class="icon">🍽</span> Kelola Menu</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout</a></div>
</aside>
<div class="main">
    <div class="topbar"><h1>Diagnostik Upload Gambar</h1></div>
    <div class="page-content" style="max-width:700px;">

        <div class="table-card">
            <div class="table-card-header"><h3>Status Sistem Upload</h3></div>
            <table>
                <tbody>
                <tr>
                    <td style="padding:14px 20px;font-weight:600;">File Upload PHP</td>
                    <td style="padding:14px 20px;">
                        <?php if ($file_uploads): ?>
                        <span class="badge badge-active">✅ Aktif</span>
                        <?php else: ?>
                        <span class="badge badge-inactive">❌ Nonaktif — aktifkan file_uploads di php.ini</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 20px;font-weight:600;">Folder Upload Ada</td>
                    <td style="padding:14px 20px;">
                        <?php if ($is_dir): ?>
                        <span class="badge badge-active">✅ Ada</span>
                        <small style="display:block;color:var(--text-2);margin-top:4px;"><?php echo htmlspecialchars($upload_dir ?: __DIR__ . '/../assets/img/menu'); ?></small>
                        <?php else: ?>
                        <span class="badge badge-inactive">❌ Tidak Ada</span>
                        <small style="display:block;color:#c0392b;margin-top:4px;">Buat folder: <code>assets/img/menu/</code></small>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 20px;font-weight:600;">Folder Bisa Ditulis</td>
                    <td style="padding:14px 20px;">
                        <?php if ($is_writable): ?>
                        <span class="badge badge-active">✅ Writable</span>
                        <?php else: ?>
                        <span class="badge badge-inactive">❌ Tidak Writable</span>
                        <small style="display:block;color:#c0392b;margin-top:4px;">
                            Jalankan: <code>chmod 755 assets/img/menu/</code><br>
                            Atau di Windows: klik kanan folder → Properties → Security → Full Control
                        </small>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 20px;font-weight:600;">Test Tulis File</td>
                    <td style="padding:14px 20px;">
                        <?php if ($test_write): ?>
                        <span class="badge badge-active">✅ Berhasil</span>
                        <?php else: ?>
                        <span class="badge badge-inactive">❌ Gagal</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 20px;font-weight:600;">Max Upload Size</td>
                    <td style="padding:14px 20px;"><strong><?php echo $php_upload; ?></strong></td>
                </tr>
                <tr>
                    <td style="padding:14px 20px;font-weight:600;">Max POST Size</td>
                    <td style="padding:14px 20px;"><strong><?php echo $post_max; ?></strong></td>
                </tr>
                </tbody>
            </table>
        </div>

        <?php if (!$is_writable): ?>
        <div class="alert alert-error" style="margin-top:20px;">
            <strong>Solusi untuk XAMPP Windows:</strong><br>
            1. Buka File Explorer → navigasi ke folder <code>cafe-lumiere/assets/img/</code><br>
            2. Klik kanan folder <code>menu</code> → Properties → Security<br>
            3. Klik Edit → pilih user → centang Full Control → Apply<br><br>
            <strong>Atau:</strong> Jalankan XAMPP sebagai Administrator
        </div>
        <?php elseif ($test_write): ?>
        <div class="alert alert-success" style="margin-top:20px;">
            ✅ Semua oke! Upload gambar sudah siap digunakan. <a href="menu.php" class="btn btn-gold btn-sm" style="margin-left:12px;">Kembali ke Menu</a>
        </div>
        <?php endif; ?>

        <!-- TEST UPLOAD LANGSUNG -->
        <div class="table-card" style="margin-top:24px;">
            <div class="table-card-header"><h3>Test Upload Gambar</h3></div>
            <div style="padding:20px;">
                <?php
                $upload_result = '';
                if (!empty($_FILES['test_img']['name']) && $_FILES['test_img']['error'] === 0) {
                    $ext  = strtolower(pathinfo($_FILES['test_img']['name'], PATHINFO_EXTENSION));
                    $dest = __DIR__ . '/../assets/img/menu/test_upload_' . time() . '.' . $ext;
                    if (move_uploaded_file($_FILES['test_img']['tmp_name'], $dest)) {
                        $upload_result = '<div class="alert alert-success">✅ Upload berhasil! File tersimpan di: <code>assets/img/menu/' . basename($dest) . '</code><br><img src="../assets/img/menu/' . basename($dest) . '" style="max-width:200px;margin-top:10px;border-radius:8px;"></div>';
                    } else {
                        $upload_result = '<div class="alert alert-error">❌ Upload gagal saat move_uploaded_file(). Cek permission folder.</div>';
                    }
                }
                echo $upload_result;
                ?>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display:flex;gap:12px;align-items:center;">
                        <input type="file" name="test_img" class="form-control" accept="image/*" required>
                        <button type="submit" class="btn btn-primary" style="white-space:nowrap;">Upload Test</button>
                    </div>
                </form>
            </div>
        </div>

        <div style="margin-top:16px;">
            <a href="menu.php" class="btn btn-outline">← Kembali ke Kelola Menu</a>
        </div>
    </div>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
