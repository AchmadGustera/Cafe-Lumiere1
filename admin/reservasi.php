<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$success = $error = '';
if (isset($_SESSION['flash_success'])) { $success = $_SESSION['flash_success']; unset($_SESSION['flash_success']); }
if (isset($_SESSION['flash_error']))   { $error   = $_SESSION['flash_error'];   unset($_SESSION['flash_error']);   }

// Filter status
$filter = isset($_GET['status']) ? db_escape($conn, $_GET['status']) : '';
$where  = $filter ? "WHERE status='$filter'" : '';
$reservasi_list = db_query($conn, "SELECT * FROM reservasi $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Reservasi - Admin Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="reservasi.php" class="active"><span class="icon">📅</span> Reservasi</a></li>
        <li><a href="menu.php"><span class="icon">🍽</span> Kelola Menu</a></li>
        <li><a href="pembayaran.php"><span class="icon">💳</span> Pembayaran</a></li>
        <li><a href="laporan.php"><span class="icon">📈</span> Laporan</a></li>
        <li><a href="lokasi.php"><span class="icon">📍</span> Lokasi</a></li>
        <li><a href="../customer/index.php" target="_blank"><span class="icon">🌐</span> Lihat Website</a></li>
        <li><a href="cek_upload.php"><span class="icon">🔧</span> Cek Upload</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout</a></div>
</aside>

<div class="main">
    <div class="topbar">
        <h1>Kelola Reservasi</h1>
        <div class="topbar-right">
            <div class="admin-badge">
                <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin_nama'], 0, 2)); ?></div>
                <span><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
            </div>
        </div>
    </div>

    <div class="page-content">
        <?php if ($success): ?><div class="alert alert-success">✅ <?php echo $success; ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <!-- Filter & Search -->
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Cari nama, kode, telepon...">
            <select id="statusFilter">
                <option value="">Semua Status</option>
                <option value="pending" <?php echo $filter==='pending'?'selected':''; ?>>Pending</option>
                <option value="dikonfirmasi" <?php echo $filter==='dikonfirmasi'?'selected':''; ?>>Dikonfirmasi</option>
                <option value="dibatalkan" <?php echo $filter==='dibatalkan'?'selected':''; ?>>Dibatalkan</option>
            </select>
            <a href="reservasi.php" class="btn btn-outline btn-sm">Reset</a>
        </div>

        <div class="table-card">
            <div class="table-card-header">
                <h3>Daftar Reservasi</h3>
                <span style="font-size:0.82rem;color:var(--text-2);">
                    Total: <?php echo $reservasi_list ? mysqli_num_rows($reservasi_list) : 0; ?> reservasi
                </span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Pelanggan</th>
                            <th>Telepon</th>
                            <th>Tanggal & Jam</th>
                            <th>Tamu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($reservasi_list && mysqli_num_rows($reservasi_list) > 0):
                        while ($r = mysqli_fetch_assoc($reservasi_list)):
                        $bc = ['pending'=>'badge-pending','dikonfirmasi'=>'badge-confirmed','dibatalkan'=>'badge-cancelled'];
                    ?>
                    <tr data-status="<?php echo $r['status']; ?>">
                        <td><strong><?php echo htmlspecialchars($r['kode_reservasi']); ?></strong></td>
                        <td>
                            <?php echo htmlspecialchars($r['nama_pelanggan']); ?>
                            <?php if ($r['catatan']): ?>
                            <br><small style="color:var(--text-2);"><?php echo htmlspecialchars(mb_substr($r['catatan'], 0, 40)); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($r['no_telepon']); ?></td>
                        <td>
                            <?php echo date('d M Y', strtotime($r['tanggal_reservasi'])); ?><br>
                            <small><?php echo $r['jam_reservasi']; ?> WIB</small>
                        </td>
                        <td><?php echo $r['jumlah_tamu']; ?> orang</td>
                        <td><span class="badge <?php echo $bc[$r['status']] ?? ''; ?>"><?php echo $r['status']; ?></span></td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <?php if ($r['status'] === 'pending'): ?>
                                <a href="proses/batal_reservasi.php?id=<?php echo $r['id']; ?>&action=konfirmasi"
                                   class="btn btn-success btn-sm"
                                   data-confirm="Konfirmasi reservasi atas nama <?php echo htmlspecialchars($r['nama_pelanggan']); ?>?">
                                   ✅ Konfirmasi
                                </a>
                                <?php endif; ?>
                                <?php if ($r['status'] !== 'dibatalkan'): ?>
                                <a href="proses/batal_reservasi.php?id=<?php echo $r['id']; ?>&action=batal"
                                   class="btn btn-warning btn-sm"
                                   data-confirm="Batalkan reservasi ini?">
                                   ⚠ Batalkan
                                </a>
                                <?php endif; ?>
                                <a href="proses/hapus_reservasi.php?id=<?php echo $r['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Hapus permanen reservasi ini? Tindakan tidak bisa dibatalkan!">
                                   🗑 Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7"><div class="empty-state"><span class="icon">📅</span><p>Tidak ada reservasi ditemukan.</p></div></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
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
