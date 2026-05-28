<?php
// Hitung cart
$cart_count = 0;
if (isset($_SESSION['cart'])) foreach ($_SESSION['cart'] as $i) $cart_count += $i['jumlah'];

// Ambil kode reservasi dari session jika ada
$res_session = $_SESSION['kode_reservasi'] ?? null;
$res_data    = null;
if ($res_session) {
    $kode_esc = db_escape($conn, $res_session);
    $res_q    = db_query($conn, "SELECT * FROM reservasi WHERE kode_reservasi='$kode_esc' LIMIT 1");
    if ($res_q && mysqli_num_rows($res_q) > 0) $res_data = mysqli_fetch_assoc($res_q);
}
?>
<nav class="navbar" id="mainNav">
    <div class="logo"><em>Cafe</em> <span>Lumiere</span></div>
    <ul class="nav-links">
        <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF'])=='index.php'?'class="active"':''; ?>>Beranda</a></li>
        <li><a href="reservasi.php" <?php echo basename($_SERVER['PHP_SELF'])=='reservasi.php'?'class="active"':''; ?>>Reservasi</a></li>
        <li><a href="menu.php" <?php echo basename($_SERVER['PHP_SELF'])=='menu.php'?'class="active"':''; ?>>Menu</a></li>
        <li><a href="pembayaran.php" <?php echo basename($_SERVER['PHP_SELF'])=='pembayaran.php'?'class="active"':''; ?>>Pembayaran</a></li>
        <li><a href="lokasi.php" <?php echo basename($_SERVER['PHP_SELF'])=='lokasi.php'?'class="active"':''; ?>>Lokasi</a></li>
        <li>
            <a href="#" class="cart-btn" id="cartBtn">
                🛒 Keranjang
                <span class="cart-badge" <?php echo $cart_count==0?'style="display:none"':''; ?>><?php echo $cart_count; ?></span>
            </a>
        </li>
    </ul>
</nav>

<?php if ($res_data): ?>
<!-- BANNER KODE RESERVASI — tampil terus selama session aktif -->
<div class="reservasi-banner">
    <div class="reservasi-banner-info">
        <div>
            <div class="label">Kode Reservasi Anda</div>
            <div class="kode"><?php echo htmlspecialchars($res_data['kode_reservasi']); ?></div>
        </div>
        <span class="status-pill <?php echo $res_data['status']; ?>">
            <?php echo strtoupper($res_data['status']); ?>
        </span>
    </div>
    <div class="reservasi-banner-detail">
        <span>📅 <strong><?php echo date('d M Y', strtotime($res_data['tanggal_reservasi'])); ?></strong></span>
        <span>🕐 <strong><?php echo $res_data['jam_reservasi']; ?> WIB</strong></span>
        <span>👥 <strong><?php echo $res_data['jumlah_tamu']; ?> orang</strong></span>
        <a href="reservasi.php" style="font-size:.75rem;color:var(--gold);text-decoration:underline;">Lihat Detail</a>
        <a href="proses/hapus_reservasi_session.php"
           style="font-size:.72rem;color:rgba(255,255,255,.35);"
           onclick="return confirm('Hapus kode reservasi dari tampilan?')">✕ Tutup</a>
    </div>
</div>
<?php endif; ?>
