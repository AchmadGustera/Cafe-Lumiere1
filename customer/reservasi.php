<?php
session_start();
require_once '../config/database.php';

$success = false;
if (isset($_SESSION['flash_success'])) { $success = true; unset($_SESSION['flash_success']); }
$error = '';
if (isset($_SESSION['flash_error'])) { $error = $_SESSION['flash_error']; unset($_SESSION['flash_error']); }

// Ambil data reservasi dari session jika ada
$res_data = null;
if (!empty($_SESSION['kode_reservasi'])) {
    $kode_esc = db_escape($conn, $_SESSION['kode_reservasi']);
    $q = db_query($conn, "SELECT * FROM reservasi WHERE kode_reservasi='$kode_esc' LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) $res_data = mysqli_fetch_assoc($q);
}

// Cek status by kode GET
$cek_data = null;
if (!empty($_GET['kode'])) {
    $kode_get = db_escape($conn, $_GET['kode']);
    $q2 = db_query($conn, "SELECT * FROM reservasi WHERE kode_reservasi='$kode_get' LIMIT 1");
    if ($q2 && mysqli_num_rows($q2) > 0) $cek_data = mysqli_fetch_assoc($q2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Reservasi - Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="main-content">

<div class="page-header">
    <div class="breadcrumb">Beranda / Reservasi</div>
    <h1>Reservasi Meja</h1>
    <p>Pesan meja Anda dan nikmati pengalaman terbaik</p>
</div>

<div class="section" style="max-width:820px;">

<?php if ($success && $res_data): ?>
<!-- KARTU SUKSES RESERVASI -->
<div style="background:linear-gradient(135deg,#0d1a0f,#1a3320);border-radius:var(--radius-lg);padding:32px;margin-bottom:32px;text-align:center;border:1px solid rgba(45,138,78,.4);">
    <div style="font-size:3rem;margin-bottom:12px;">🎉</div>
    <h2 style="color:#5cb85c;margin-bottom:8px;font-size:1.5rem;">Reservasi Berhasil!</h2>
    <p style="color:rgba(255,255,255,.6);margin-bottom:24px;">Simpan kode reservasi Anda di bawah ini</p>
    <div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:20px 32px;display:inline-block;">
        <div style="font-size:.72rem;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:6px;">Kode Reservasi</div>
        <div style="font-family:'Playfair Display',serif;font-size:2rem;color:#C9A84C;font-weight:700;letter-spacing:.08em;">
            <?php echo htmlspecialchars($res_data['kode_reservasi']); ?>
        </div>
    </div>
    <p style="color:rgba(255,255,255,.4);font-size:.78rem;margin-top:16px;">
        Kode ini akan tetap tampil di banner atas selama sesi Anda aktif
    </p>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:<?php echo $res_data ? '1fr 380px' : '1fr'; ?>;gap:28px;align-items:start;">

<!-- FORM RESERVASI BARU (hanya tampil jika belum ada reservasi aktif) -->
<?php if (!$res_data): ?>
<div class="form-card fade-in">
    <h2 style="margin-bottom:6px;font-size:1.4rem;">Buat Reservasi Baru</h2>
    <p style="color:var(--text2);font-size:.85rem;margin-bottom:28px;">Isi form di bawah untuk memesan meja</p>
    <form action="proses/simpan_reservasi.php" method="POST" id="reservasiForm">
        <div class="form-row">
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama lengkap Anda" required>
            </div>
            <div class="form-group">
                <label>No. Telepon *</label>
                <input type="tel" name="no_telepon" class="form-control" placeholder="08xx-xxxx-xxxx" required>
            </div>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal *</label>
                <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label>Jam *</label>
                <select name="jam_reservasi" class="form-control" required>
                    <option value="">-- Pilih Jam --</option>
                    <?php for ($j=8;$j<=21;$j++): $js=sprintf('%02d:00',$j); $j30=sprintf('%02d:30',$j); ?>
                    <option value="<?php echo $js; ?>"><?php echo $js; ?> WIB</option>
                    <?php if($j<21): ?><option value="<?php echo $j30; ?>"><?php echo $j30; ?> WIB</option><?php endif; ?>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Jumlah Tamu *</label>
            <select name="jumlah_tamu" class="form-control" required>
                <option value="">-- Pilih Jumlah --</option>
                <?php for($i=1;$i<=20;$i++): ?><option value="<?php echo $i; ?>"><?php echo $i; ?> Orang</option><?php endfor; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="3" placeholder="Anniversary, butuh kursi bayi, dll."></textarea>
        </div>
        <div style="background:var(--cream);border-radius:var(--radius-sm);padding:14px 18px;margin-bottom:22px;font-size:.82rem;color:var(--text2);line-height:1.7;">
            📋 Reservasi dikonfirmasi admin dalam 1x24 jam · Hadir tepat waktu · Toleransi 15 menit
        </div>
        <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;font-size:.92rem;padding:14px;">
            📅 Buat Reservasi Sekarang
        </button>
    </form>
</div>
<?php else: ?>
<!-- TAMPILKAN DETAIL RESERVASI AKTIF -->
<div class="form-card fade-in">
    <h2 style="margin-bottom:6px;font-size:1.4rem;">Reservasi Aktif Anda</h2>
    <p style="color:var(--text2);font-size:.85rem;margin-bottom:24px;">Detail reservasi yang sedang berjalan</p>
    <?php
    $bc = ['pending'=>'badge-pending','dikonfirmasi'=>'badge-confirmed','dibatalkan'=>'badge-cancelled'];
    ?>
    <div style="background:var(--cream);border-radius:var(--radius);padding:24px;border:1px solid var(--cream3);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
            <div>
                <div style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--text2);margin-bottom:4px;">Kode Reservasi</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--gold);font-weight:700;"><?php echo htmlspecialchars($res_data['kode_reservasi']); ?></div>
            </div>
            <span class="badge <?php echo $bc[$res_data['status']] ?? 'badge-pending'; ?>" style="font-size:.8rem;padding:6px 16px;">
                <?php echo strtoupper($res_data['status']); ?>
            </span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:.875rem;">
            <div><div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Nama</div><strong><?php echo htmlspecialchars($res_data['nama_pelanggan']); ?></strong></div>
            <div><div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Telepon</div><strong><?php echo htmlspecialchars($res_data['no_telepon']); ?></strong></div>
            <div><div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Tanggal</div><strong><?php echo date('d M Y', strtotime($res_data['tanggal_reservasi'])); ?></strong></div>
            <div><div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Jam</div><strong><?php echo $res_data['jam_reservasi']; ?> WIB</strong></div>
            <div><div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Jumlah Tamu</div><strong><?php echo $res_data['jumlah_tamu']; ?> Orang</strong></div>
            <div><div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Dibuat</div><strong><?php echo date('d M Y H:i', strtotime($res_data['created_at'])); ?></strong></div>
        </div>
        <?php if ($res_data['catatan']): ?>
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--cream3);">
            <div style="color:var(--text2);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px;">Catatan</div>
            <div style="font-size:.875rem;"><?php echo htmlspecialchars($res_data['catatan']); ?></div>
        </div>
        <?php endif; ?>
    </div>
    <div style="display:flex;gap:10px;margin-top:20px;">
        <a href="proses/hapus_reservasi_session.php"
           style="flex:1;"
           class="btn btn-outline"
           onclick="return confirm('Hapus reservasi ini dari tampilan?')">
           ✕ Hapus dari Tampilan
        </a>
        <a href="menu.php" class="btn btn-gold" style="flex:1;justify-content:center;">🍽 Pesan Menu</a>
    </div>
</div>
<?php endif; ?>

<!-- PANEL CEK STATUS -->
<div class="form-card fade-in" style="<?php echo $res_data ? '' : 'display:none;'; ?>">
    <h3 style="margin-bottom:16px;font-size:1.1rem;">Cek Status Reservasi Lain</h3>
    <form action="reservasi.php" method="GET">
        <div class="form-group">
            <label>Kode Reservasi</label>
            <div style="display:flex;gap:10px;">
                <input type="text" name="kode" class="form-control" placeholder="RES-XXXXXXXX" value="<?php echo htmlspecialchars($_GET['kode'] ?? ''); ?>">
                <button type="submit" class="btn btn-dark" style="white-space:nowrap;">Cek</button>
            </div>
        </div>
    </form>
    <?php if ($cek_data): ?>
    <div style="background:var(--cream);border-radius:var(--radius-sm);padding:16px;border:1px solid var(--cream3);margin-top:12px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div>
                <div style="font-size:.72rem;color:var(--text2);margin-bottom:2px;">Kode</div>
                <strong><?php echo htmlspecialchars($cek_data['kode_reservasi']); ?></strong>
            </div>
            <span class="badge <?php echo $bc[$cek_data['status']] ?? ''; ?>"><?php echo strtoupper($cek_data['status']); ?></span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:12px;font-size:.82rem;">
            <div>👤 <?php echo htmlspecialchars($cek_data['nama_pelanggan']); ?></div>
            <div>📅 <?php echo date('d M Y', strtotime($cek_data['tanggal_reservasi'])); ?></div>
            <div>🕐 <?php echo $cek_data['jam_reservasi']; ?> WIB</div>
            <div>👥 <?php echo $cek_data['jumlah_tamu']; ?> orang</div>
        </div>
    </div>
    <?php elseif (isset($_GET['kode']) && $_GET['kode']): ?>
    <div class="alert alert-error" style="margin-top:12px;">Kode reservasi tidak ditemukan.</div>
    <?php endif; ?>
</div>

</div><!-- end grid -->
</div><!-- end section -->
</main>

<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header"><h3>🛒 Keranjang</h3><button class="cart-close" id="cartClose">×</button></div>
    <div class="cart-items" id="cartItems"><div class="empty-state"><span class="icon">🛒</span><p>Kosong</p></div></div>
    <div class="cart-footer"><div class="cart-total"><span>Total</span><span id="cartTotal">Rp 0</span></div><a href="pembayaran.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:12px;">Checkout →</a></div>
</div>

<?php include 'partials/footer.php'; ?>
<script src="../assets/js/customer.js"></script>
<script>
// Scroll ke form jika baru berhasil
<?php if ($success): ?>window.scrollTo({top:0,behavior:'smooth'});<?php endif; ?>
// Tampilkan panel cek status untuk non-reservasi
<?php if (!$res_data): ?>
document.querySelector('[style*="display:none"]') && (document.querySelector('[style*="display:none"]').style.display='block');
<?php endif; ?>
</script>
</body>
</html>
