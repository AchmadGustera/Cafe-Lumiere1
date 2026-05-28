<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$success = $error = '';
if (isset($_SESSION['flash_success'])) { $success = $_SESSION['flash_success']; unset($_SESSION['flash_success']); }
if (isset($_SESSION['flash_error']))   { $error   = $_SESSION['flash_error'];   unset($_SESSION['flash_error']); }

$filter = isset($_GET['status']) ? db_escape($conn, $_GET['status']) : '';
$where  = $filter ? "WHERE p.status_pembayaran='$filter'" : '';
$pesanan_list = db_query($conn,
    "SELECT p.*, COUNT(dp.id) as jml_item
     FROM pesanan p LEFT JOIN detail_pesanan dp ON dp.id_pesanan=p.id
     $where GROUP BY p.id ORDER BY p.created_at DESC");

$total_lunas   = mysqli_fetch_row(db_query($conn,"SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE status_pembayaran='lunas'"))[0];
$today_lunas   = mysqli_fetch_row(db_query($conn,"SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE status_pembayaran='lunas' AND DATE(updated_at)=CURDATE()"))[0];
$cnt_menunggu  = mysqli_fetch_row(db_query($conn,"SELECT COUNT(*) FROM pesanan WHERE status_pembayaran='menunggu'"))[0];
$cnt_expired   = mysqli_fetch_row(db_query($conn,"SELECT COUNT(*) FROM pesanan WHERE status_pembayaran='menunggu' AND payment_expired IS NOT NULL AND payment_expired < NOW()"))[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Pembayaran - Admin Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="reservasi.php"><span class="icon">📅</span> Reservasi</a></li>
        <li><a href="menu.php"><span class="icon">🍽</span> Kelola Menu</a></li>
        <li><a href="pembayaran.php" class="active"><span class="icon">💳</span> Pembayaran</a></li>
        <li><a href="laporan.php"><span class="icon">📈</span> Laporan</a></li>
        <li><a href="lokasi.php"><span class="icon">📍</span> Lokasi</a></li>
        <li><a href="../customer/index.php" target="_blank"><span class="icon">🌐</span> Lihat Website</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout (<?php echo htmlspecialchars($_SESSION['admin_user']); ?>)</a></div>
</aside>
<div class="main">
    <div class="topbar">
        <h1>Kelola Pembayaran</h1>
        <div class="topbar-right">
            <?php if ($cnt_expired > 0): ?>
            <a href="proses/expired_pesanan.php" class="btn btn-warning btn-sm"
               data-confirm="Tandai <?php echo $cnt_expired; ?> pesanan sebagai expired?">
               ⏰ Proses <?php echo $cnt_expired; ?> Expired
            </a>
            <?php endif; ?>
            <div class="admin-badge">
                <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin_nama'],0,2)); ?></div>
                <span><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
            </div>
        </div>
    </div>
    <div class="page-content">

    <?php if ($success): ?><div class="alert alert-success">✅ <?php echo $success; ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(190px,1fr));margin-bottom:20px;">
        <div class="stat-card"><div class="stat-icon green">💰</div><div class="stat-info"><label>Total Pendapatan</label><strong style="font-size:1.1rem;"><?php echo format_rupiah($total_lunas); ?></strong></div></div>
        <div class="stat-card"><div class="stat-icon gold">📅</div><div class="stat-info"><label>Pendapatan Hari Ini</label><strong style="font-size:1.1rem;"><?php echo format_rupiah($today_lunas); ?></strong></div></div>
        <div class="stat-card"><div class="stat-icon blue">⏳</div><div class="stat-info"><label>Menunggu Konfirmasi</label><strong><?php echo $cnt_menunggu; ?></strong></div></div>
        <div class="stat-card"><div class="stat-icon red">⏰</div><div class="stat-info"><label>Expired / Kadaluarsa</label><strong><?php echo $cnt_expired; ?></strong></div></div>
    </div>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="🔍 Cari kode, nama...">
        <select id="statusFilter">
            <option value="">Semua Status</option>
            <option value="menunggu">⏳ Menunggu</option>
            <option value="lunas">✅ Lunas</option>
            <option value="gagal">❌ Gagal</option>
            <option value="expired">⏰ Expired</option>
        </select>
        <select id="metodeFilter">
            <option value="">Semua Metode</option>
            <option value="cash">💵 Cash</option>
            <option value="transfer">🏦 Transfer</option>
            <option value="qris">📱 QRIS</option>
        </select>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <h3>Daftar Pesanan</h3>
            <span style="font-size:.82rem;color:var(--text2);"><?php echo $pesanan_list?mysqli_num_rows($pesanan_list):0; ?> pesanan</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Metode</th><th>Status</th><th>Expired</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php
                $bp = ['menunggu'=>'badge-menunggu','lunas'=>'badge-lunas','gagal'=>'badge-gagal','expired'=>'badge-expired'];
                $mi = ['cash'=>'💵','transfer'=>'🏦','qris'=>'📱'];
                if ($pesanan_list && mysqli_num_rows($pesanan_list) > 0):
                    while ($p = mysqli_fetch_assoc($pesanan_list)):
                    $is_expired = $p['payment_expired'] && strtotime($p['payment_expired']) < time() && $p['status_pembayaran']==='menunggu';
                ?>
                <tr data-status="<?php echo $p['status_pembayaran']; ?>" data-metode="<?php echo $p['metode_pembayaran']; ?>">
                    <td><strong><?php echo htmlspecialchars($p['kode_pesanan']); ?></strong><br>
                        <small style="color:var(--text2);"><?php echo date('d/m/Y H:i', strtotime($p['created_at'])); ?></small></td>
                    <td><?php echo htmlspecialchars($p['nama_pelanggan']); ?><br>
                        <small style="color:var(--text2);"><?php echo htmlspecialchars($p['no_telepon']?:'-'); ?></small></td>
                    <td><span style="background:var(--bg);padding:2px 8px;border-radius:10px;font-size:.78rem;"><?php echo $p['jml_item']; ?> item</span></td>
                    <td><strong><?php echo format_rupiah($p['total_harga']); ?></strong></td>
                    <td><?php echo ($mi[$p['metode_pembayaran']]??'').' '.ucfirst($p['metode_pembayaran']); ?></td>
                    <td>
                        <?php if ($is_expired): ?>
                        <span class="badge badge-expired">⏰ Expired</span>
                        <?php else: ?>
                        <span class="badge <?php echo $bp[$p['status_pembayaran']]??''; ?>"><?php echo $p['status_pembayaran']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['payment_expired'] && $p['status_pembayaran']==='menunggu'): ?>
                        <small style="color:<?php echo $is_expired?'var(--danger)':'var(--warning)'; ?>;">
                            <?php echo $is_expired ? '❌ Sudah expired' : '⏱ '.date('d/m H:i', strtotime($p['payment_expired'])); ?>
                        </small>
                        <?php else: echo '-'; endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;flex-wrap:wrap;">
                        <?php if ($p['status_pembayaran']==='menunggu' && !$is_expired): ?>
                            <a href="proses/update_status_bayar.php?id=<?php echo $p['id']; ?>&status=lunas"
                               class="btn btn-success btn-sm"
                               data-confirm="Konfirmasi pembayaran <?php echo htmlspecialchars($p['kode_pesanan']); ?> sebagai LUNAS?">✅ Lunas</a>
                            <a href="proses/update_status_bayar.php?id=<?php echo $p['id']; ?>&status=gagal"
                               class="btn btn-danger btn-sm"
                               data-confirm="Tandai sebagai GAGAL?">✖ Gagal</a>
                        <?php elseif ($is_expired): ?>
                            <a href="proses/update_status_bayar.php?id=<?php echo $p['id']; ?>&status=expired"
                               class="btn btn-warning btn-sm"
                               data-confirm="Tandai sebagai EXPIRED?">⏰ Expired</a>
                        <?php endif; ?>
                            <a href="detail_pesanan.php?id=<?php echo $p['id']; ?>" class="btn btn-outline btn-sm">🔍 Detail</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile;
                else: ?>
                <tr><td colspan="8"><div class="empty-state"><span class="icon">💳</span><p>Belum ada pesanan.</p></div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
    <footer class="admin-footer">&copy; <?php echo date('Y'); ?> <strong>Cafe Lumiere</strong> — Admin Panel. Semua hak cipta dilindungi.</footer>
</div>
<script src="../assets/js/admin.js"></script>
<script>
document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(r => { r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none'; });
});
document.getElementById('statusFilter').addEventListener('change', function() {
    const v = this.value;
    document.querySelectorAll('tbody tr').forEach(r => { r.style.display = !v || r.dataset.status===v ? '' : 'none'; });
});
document.getElementById('metodeFilter').addEventListener('change', function() {
    const v = this.value;
    document.querySelectorAll('tbody tr').forEach(r => { r.style.display = !v || r.dataset.metode===v ? '' : 'none'; });
});
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => { if (!confirm(el.dataset.confirm)) e.preventDefault(); });
});
</script>
</body>
</html>
