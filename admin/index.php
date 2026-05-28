<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$total_menu     = mysqli_fetch_row(db_query($conn,"SELECT COUNT(*) FROM menu WHERE tersedia=1"))[0];
$total_res_today= mysqli_fetch_row(db_query($conn,"SELECT COUNT(*) FROM reservasi WHERE DATE(created_at)=CURDATE()"))[0];
$total_order_today= mysqli_fetch_row(db_query($conn,"SELECT COUNT(*) FROM pesanan WHERE DATE(created_at)=CURDATE()"))[0];
$pendapatan_today = mysqli_fetch_row(db_query($conn,"SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE status_pembayaran='lunas' AND DATE(updated_at)=CURDATE()"))[0];
$pendapatan_bulan = mysqli_fetch_row(db_query($conn,"SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE status_pembayaran='lunas' AND MONTH(updated_at)=MONTH(NOW()) AND YEAR(updated_at)=YEAR(NOW())"))[0];
$menunggu_count   = mysqli_fetch_row(db_query($conn,"SELECT COUNT(*) FROM pesanan WHERE status_pembayaran='menunggu'"))[0];

$reservasi_baru = db_query($conn,"SELECT * FROM reservasi ORDER BY created_at DESC LIMIT 6");
$pesanan_baru   = db_query($conn,"SELECT * FROM pesanan ORDER BY created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dashboard - Admin Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php" class="active"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="reservasi.php"><span class="icon">📅</span> Reservasi</a></li>
        <li><a href="menu.php"><span class="icon">🍽</span> Kelola Menu</a></li>
        <li><a href="pembayaran.php"><span class="icon">💳</span> Pembayaran</a></li>
        <li><a href="laporan.php"><span class="icon">📈</span> Laporan Keuangan</a></li>
        <div class="sidebar-sep"></div>
        <li><a href="lokasi.php"><span class="icon">📍</span> Lokasi</a></li>
        <li><a href="../customer/index.php" target="_blank"><span class="icon">🌐</span> Lihat Website</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout (<?php echo htmlspecialchars($_SESSION['admin_user']); ?>)</a></div>
</aside>
<div class="main">
    <div class="topbar">
        <h1>Dashboard</h1>
        <div class="topbar-right">
            <?php if ($menunggu_count > 0): ?>
            <a href="pembayaran.php?status=menunggu" class="btn btn-warning btn-sm">⏳ <?php echo $menunggu_count; ?> Menunggu Konfirmasi</a>
            <?php endif; ?>
            <div class="admin-badge">
                <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin_nama'],0,2)); ?></div>
                <span><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
            </div>
        </div>
    </div>
    <div class="page-content">

        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon gold">🍽</div><div class="stat-info"><label>Menu Aktif</label><strong><?php echo $total_menu; ?></strong></div></div>
            <div class="stat-card"><div class="stat-icon blue">📅</div><div class="stat-info"><label>Reservasi Hari Ini</label><strong><?php echo $total_res_today; ?></strong></div></div>
            <div class="stat-card"><div class="stat-icon green">🛒</div><div class="stat-info"><label>Pesanan Hari Ini</label><strong><?php echo $total_order_today; ?></strong></div></div>
            <div class="stat-card"><div class="stat-icon red">💰</div><div class="stat-info"><label>Pendapatan Hari Ini</label><strong style="font-size:1.1rem;"><?php echo format_rupiah($pendapatan_today); ?></strong></div></div>
            <div class="stat-card"><div class="stat-icon purple">📈</div><div class="stat-info"><label>Pendapatan Bulan Ini</label><strong style="font-size:1.1rem;"><?php echo format_rupiah($pendapatan_bulan); ?></strong><div class="stat-trend up">↑ Bulan berjalan</div></div></div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;">
            <!-- Reservasi terbaru -->
            <div class="table-card">
                <div class="table-card-header"><h3>Reservasi Terbaru</h3><a href="reservasi.php" class="btn btn-outline btn-sm">Lihat Semua</a></div>
                <div class="table-responsive">
                    <table>
                        <thead><tr><th>Nama</th><th>Tgl & Jam</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php $bc=['pending'=>'badge-pending','dikonfirmasi'=>'badge-confirmed','dibatalkan'=>'badge-cancelled'];
                        if ($reservasi_baru && mysqli_num_rows($reservasi_baru)>0):
                            while ($r=mysqli_fetch_assoc($reservasi_baru)): ?>
                        <tr><td><?php echo htmlspecialchars($r['nama_pelanggan']); ?></td>
                            <td><?php echo date('d M',strtotime($r['tanggal_reservasi'])); ?> <?php echo $r['jam_reservasi']; ?></td>
                            <td><span class="badge <?php echo $bc[$r['status']]??''; ?>"><?php echo $r['status']; ?></span></td></tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--text2);">Belum ada reservasi</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Pesanan terbaru -->
            <div class="table-card">
                <div class="table-card-header"><h3>Pesanan Terbaru</h3><a href="pembayaran.php" class="btn btn-outline btn-sm">Lihat Semua</a></div>
                <div class="table-responsive">
                    <table>
                        <thead><tr><th>Kode</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php $bp=['menunggu'=>'badge-menunggu','lunas'=>'badge-lunas','gagal'=>'badge-gagal','expired'=>'badge-expired'];
                        if ($pesanan_baru && mysqli_num_rows($pesanan_baru)>0):
                            while ($p=mysqli_fetch_assoc($pesanan_baru)): ?>
                        <tr><td><strong><?php echo htmlspecialchars($p['kode_pesanan']); ?></strong></td>
                            <td><?php echo format_rupiah($p['total_harga']); ?></td>
                            <td><span class="badge <?php echo $bp[$p['status_pembayaran']]??''; ?>"><?php echo $p['status_pembayaran']; ?></span></td></tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--text2);">Belum ada pesanan</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="admin-footer">&copy; <?php echo date('Y'); ?> <strong>Cafe Lumiere</strong> — Admin Panel. Semua hak cipta dilindungi.</footer>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
