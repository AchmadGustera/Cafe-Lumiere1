<?php session_start(); require_once '../config/database.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Lokasi - Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="main-content">
<div class="page-header">
    <div class="breadcrumb">Beranda / Lokasi</div>
    <h1>Temukan Kami</h1>
    <p>Kunjungi Cafe Lumiere di lokasi strategis kami</p>
</div>
<div class="section">
    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322335!2d106.8195613!3d-6.1944491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sJakarta%20Pusat!5e0!3m2!1sid!2sid!4v1699999999999!5m2!1sid!2sid"
            allowfullscreen loading="lazy"></iframe>
    </div>
    <div class="info-cards">
        <div class="info-card"><span class="icon">📍</span><h4>Alamat</h4><p>Jl. Lumiere No. 88<br>Jakarta Pusat, DKI Jakarta 10350</p></div>
        <div class="info-card"><span class="icon">🕐</span><h4>Jam Operasional</h4><p>Senin–Jumat: 08.00–22.00<br>Sabtu–Minggu: 08.00–23.00<br>Libur Nasional: Tetap Buka</p></div>
        <div class="info-card"><span class="icon">📞</span><h4>Kontak</h4><p>Telp: (021) 5555-8888<br>WA: 0812-3456-7890<br>Email: hello@cafelumiere.id</p></div>
        <div class="info-card"><span class="icon">🅿</span><h4>Parkir</h4><p>Tersedia 50 slot<br>Mobil & Motor<br>Rp 5.000/jam</p></div>
    </div>
</div>
</main>
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header"><h3>🛒 Keranjang</h3><button class="cart-close" id="cartClose">×</button></div>
    <div class="cart-items" id="cartItems"><div class="empty-state"><span class="icon">🛒</span><p>Kosong</p></div></div>
    <div class="cart-footer"><div class="cart-total"><span>Total</span><span id="cartTotal">Rp 0</span></div><a href="pembayaran.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:12px;">Checkout →</a></div>
</div>
<?php include 'partials/footer.php'; ?>
<script src="../assets/js/customer.js"></script>
</body>
</html>
