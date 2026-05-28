<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lokasi - Admin Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="reservasi.php"><span class="icon">📅</span> Reservasi</a></li>
        <li><a href="menu.php"><span class="icon">🍽</span> Kelola Menu</a></li>
        <li><a href="pembayaran.php"><span class="icon">💳</span> Pembayaran</a></li>
        <li><a href="laporan.php"><span class="icon">📈</span> Laporan</a></li>
        <li><a href="lokasi.php" class="active"><span class="icon">📍</span> Lokasi</a></li>
        <li><a href="../customer/index.php" target="_blank"><span class="icon">🌐</span> Lihat Website</a></li>
        <li><a href="cek_upload.php"><span class="icon">🔧</span> Cek Upload</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout</a></div>
</aside>
<div class="main">
    <div class="topbar">
        <h1>Informasi Lokasi</h1>
        <div class="topbar-right">
            <div class="admin-badge">
                <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin_nama'], 0, 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="page-content">
        <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">
            <!-- PETA -->
            <div style="background:var(--white);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;">
                <div style="padding:20px 24px;border-bottom:1px solid var(--border);"><h3>Peta Lokasi</h3></div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322335!2d106.8195613!3d-6.1944491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sJakarta%20Pusat!5e0!3m2!1sid!2sid!4v1699999999999!5m2!1sid!2sid"
                    style="width:100%;height:380px;border:none;" allowfullscreen loading="lazy"></iframe>
            </div>
            <!-- INFO -->
            <div style="display:flex;flex-direction:column;gap:16px;">
                <?php
                $infos = [
                    ['📍','Alamat', 'Jl. Lumiere No. 88, Jakarta Pusat, DKI Jakarta 10350'],
                    ['🕐','Jam Buka', "Senin–Jumat: 08.00–22.00\nSabtu–Minggu: 08.00–23.00"],
                    ['📞','Telepon', '(021) 5555-8888'],
                    ['📱','WhatsApp', '0812-3456-7890'],
                    ['✉','Email', 'hello@cafelumiere.id'],
                    ['🅿','Parkir', 'Tersedia 50 slot kendaraan'],
                    ['📶','WiFi', 'Gratis untuk semua pengunjung'],
                ];
                foreach ($infos as [$icon, $label, $val]):
                ?>
                <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius);padding:16px 20px;display:flex;gap:14px;align-items:flex-start;">
                    <span style="font-size:1.3rem;margin-top:2px;"><?php echo $icon; ?></span>
                    <div>
                        <div style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-2);margin-bottom:4px;"><?php echo $label; ?></div>
                        <div style="font-size:0.9rem;white-space:pre-line;"><?php echo htmlspecialchars($val); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <a href="../customer/lokasi.php" target="_blank" class="btn btn-outline" style="justify-content:center;">
                    🌐 Lihat di Halaman Customer
                </a>
            </div>
        </div>
    </div>
</div>
<footer class="admin-footer">
    &copy; <?php echo date('Y'); ?> <strong>Cafe Lumiere</strong> — Admin Panel. Semua hak cipta dilindungi.
</footer>
<script src="../assets/js/admin.js"></script>
</body>
</html>
