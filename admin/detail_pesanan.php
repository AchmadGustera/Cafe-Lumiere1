<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: pembayaran.php'); exit; }

$pesanan = mysqli_fetch_assoc(db_query($conn, "SELECT * FROM pesanan WHERE id=$id"));
if (!$pesanan) { header('Location: pembayaran.php'); exit; }

$detail = db_query($conn, "SELECT * FROM detail_pesanan WHERE id_pesanan=$id");
$bp = ['menunggu'=>'badge-menunggu','lunas'=>'badge-lunas','gagal'=>'badge-gagal'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Pesanan - Admin</title>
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
        <li><a href="lokasi.php"><span class="icon">📍</span> Lokasi</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout</a></div>
</aside>
<div class="main">
    <div class="topbar">
        <h1>Detail Pesanan</h1>
        <div class="topbar-right"><a href="pembayaran.php" class="btn btn-outline btn-sm">← Kembali</a></div>
    </div>
    <div class="page-content">
        <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">
            <!-- DETAIL ITEM -->
            <div class="table-card">
                <div class="table-card-header"><h3>Item Pesanan</h3></div>
                <div class="table-responsive">
                    <table>
                        <thead><tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                        <tbody>
                        <?php if ($detail && mysqli_num_rows($detail) > 0):
                            while ($d = mysqli_fetch_assoc($detail)):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($d['nama_menu']); ?></td>
                            <td><?php echo format_rupiah($d['harga_satuan']); ?></td>
                            <td><?php echo $d['jumlah']; ?></td>
                            <td><strong><?php echo format_rupiah($d['subtotal']); ?></strong></td>
                        </tr>
                        <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- INFO PESANAN -->
            <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius);padding:24px;">
                <h3 style="margin-bottom:20px;">Info Pesanan</h3>
                <div style="display:flex;flex-direction:column;gap:12px;font-size:0.875rem;">
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        <span style="color:var(--text-2);">Kode</span>
                        <strong><?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        <span style="color:var(--text-2);">Pelanggan</span>
                        <strong><?php echo htmlspecialchars($pesanan['nama_pelanggan']); ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        <span style="color:var(--text-2);">Telepon</span>
                        <span><?php echo htmlspecialchars($pesanan['no_telepon'] ?: '-'); ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        <span style="color:var(--text-2);">Metode</span>
                        <span><?php echo ucfirst($pesanan['metode_pembayaran']); ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        <span style="color:var(--text-2);">Status</span>
                        <span class="badge <?php echo $bp[$pesanan['status_pembayaran']] ?? ''; ?>"><?php echo $pesanan['status_pembayaran']; ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-bottom:10px;border-bottom:1px solid var(--border);">
                        <span style="color:var(--text-2);">Total</span>
                        <strong style="color:var(--gold);font-size:1.1rem;"><?php echo format_rupiah($pesanan['total_harga']); ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-2);">Waktu</span>
                        <span><?php echo date('d M Y H:i', strtotime($pesanan['created_at'])); ?></span>
                    </div>
                </div>

                <?php if ($pesanan['status_pembayaran'] === 'menunggu'): ?>
                <div style="display:flex;gap:10px;margin-top:20px;">
                    <a href="proses/update_status_bayar.php?id=<?php echo $pesanan['id']; ?>&status=lunas" class="btn btn-success" style="flex:1;justify-content:center;" data-confirm="Tandai LUNAS?">✅ Lunas</a>
                    <a href="proses/update_status_bayar.php?id=<?php echo $pesanan['id']; ?>&status=gagal" class="btn btn-danger" style="flex:1;justify-content:center;" data-confirm="Tandai GAGAL?">✖ Gagal</a>
                </div>
                <?php endif; ?>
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
