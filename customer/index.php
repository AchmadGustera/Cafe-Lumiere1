<?php
session_start();
require_once '../config/database.php';
$sql_unggulan = "SELECT m.*, k.nama_kategori FROM menu m JOIN kategori_menu k ON m.id_kategori=k.id WHERE m.tersedia=1 LIMIT 6";
$menu_unggulan = db_query($conn, $sql_unggulan);
$emojis = [1=>'☕',2=>'🧊',3=>'🍽',4=>'🥐',5=>'🍮'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Cafe Lumiere - Beranda</title>
<link rel="stylesheet" href="../assets/css/customer.css">
<style>
.menu-card-thumb{width:100%;height:210px;object-fit:cover;display:block}
.menu-card-emoji{width:100%;height:210px;background:linear-gradient(135deg,var(--cream2),var(--cream3));display:flex;align-items:center;justify-content:center;font-size:3.8rem}
.feature-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:28px}
.feature-item{text-align:center;padding:32px 20px}
.feature-icon{width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,var(--dark),var(--dark2));display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 16px}
</style>
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="main-content">

<!-- HERO -->
<section class="hero">
    <div class="hero-dots"></div>
    <div class="hero-content">
        <div class="hero-tag">✦ Buka Setiap Hari 08.00 – 22.00 ✦</div>
        <h1>Selamat Datang di<br><em>Cafe Lumiere</em></h1>
        <p>Nikmati pengalaman kafe yang elegan dengan perpaduan cita rasa premium dan suasana yang hangat. Tempat terbaik untuk bersantai, bekerja, dan berkumpul.</p>
        <div class="hero-btns">
            <a href="menu.php" class="btn btn-gold">🍽 Lihat Menu</a>
            <a href="reservasi.php" class="btn btn-outline">📅 Buat Reservasi</a>
        </div>
    </div>
</section>

<!-- FITUR -->
<section style="background:var(--white);padding:80px 0;">
<div class="section">
    <div class="section-header">
        <div class="section-tag">Mengapa Kami</div>
        <h2>Pengalaman Terbaik untuk Anda</h2>
        <p>Setiap detail kami rancang untuk kenyamanan dan kepuasan Anda.</p>
    </div>
    <div class="feature-grid">
        <div class="feature-item">
            <div class="feature-icon">☕</div>
            <h3 style="margin-bottom:10px;">Kopi Premium</h3>
            <p style="color:var(--text2);font-size:.875rem;line-height:1.7;">Biji kopi pilihan dari Aceh, Toraja, dan Flores dengan teknik roasting sempurna.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🍽</div>
            <h3 style="margin-bottom:10px;">Hidangan Segar</h3>
            <p style="color:var(--text2);font-size:.875rem;line-height:1.7;">Setiap hidangan dibuat dengan bahan-bahan segar berkualitas tinggi setiap hari.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🌿</div>
            <h3 style="margin-bottom:10px;">Suasana Nyaman</h3>
            <p style="color:var(--text2);font-size:.875rem;line-height:1.7;">Desain interior hangat dan estetik, cocok untuk meeting, belajar, atau bersantai.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">📱</div>
            <h3 style="margin-bottom:10px;">Order Mudah</h3>
            <p style="color:var(--text2);font-size:.875rem;line-height:1.7;">Pesan menu dan buat reservasi langsung dari website, cepat dan mudah.</p>
        </div>
    </div>
</div>
</section>

<!-- MENU UNGGULAN -->
<section style="padding:80px 0;">
<div class="section">
    <div class="section-header">
        <div class="section-tag">Menu Unggulan</div>
        <h2>Favorit Para Pelanggan</h2>
        <p>Temukan hidangan dan minuman terbaik yang menjadi andalan Cafe Lumiere.</p>
    </div>
    <div class="menu-grid">
        <?php if ($menu_unggulan && mysqli_num_rows($menu_unggulan) > 0):
            while ($m = mysqli_fetch_assoc($menu_unggulan)):
            $img_path = __DIR__ . '/../assets/img/menu/' . $m['gambar'];
            $has_img  = !empty($m['gambar']) && $m['gambar'] !== 'default.jpg' && file_exists($img_path);
        ?>
        <div class="menu-card fade-in">
            <?php if ($has_img): ?>
            <img src="../assets/img/menu/<?php echo htmlspecialchars($m['gambar']); ?>"
                 alt="<?php echo htmlspecialchars($m['nama_menu']); ?>" class="menu-card-thumb" loading="lazy"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="menu-card-emoji" style="display:none"><?php echo $emojis[$m['id_kategori']]??'🍽'; ?></div>
            <?php else: ?>
            <div class="menu-card-emoji"><?php echo $emojis[$m['id_kategori']]??'🍽'; ?></div>
            <?php endif; ?>
            <div class="menu-card-body">
                <div class="menu-card-kategori"><?php echo htmlspecialchars($m['nama_kategori']); ?></div>
                <h3><?php echo htmlspecialchars($m['nama_menu']); ?></h3>
                <p><?php echo htmlspecialchars(mb_substr($m['deskripsi'],0,75)); ?>...</p>
                <div class="menu-card-footer">
                    <span class="menu-price"><?php echo format_rupiah($m['harga']); ?></span>
                    <button class="add-to-cart" data-id="<?php echo $m['id']; ?>" data-name="<?php echo htmlspecialchars($m['nama_menu']); ?>">+</button>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <p style="grid-column:1/-1;text-align:center;color:var(--text2);">Menu belum tersedia.</p>
        <?php endif; ?>
    </div>
    <div style="text-align:center;margin-top:44px;">
        <a href="menu.php" class="btn btn-dark" style="padding:14px 36px;">Lihat Semua Menu →</a>
    </div>
</div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,var(--dark),var(--dark2));padding:88px 48px;text-align:center;">
    <div class="section-tag">Reservasi Meja</div>
    <h2 style="color:var(--white);font-size:2.4rem;margin:18px 0 14px;">Pesan Meja Anda Sekarang</h2>
    <p style="color:rgba(255,255,255,.55);margin-bottom:36px;max-width:480px;margin-left:auto;margin-right:auto;line-height:1.7;">Pastikan tempat duduk Anda tersedia untuk momen spesial bersama keluarga dan sahabat.</p>
    <a href="reservasi.php" class="btn btn-gold" style="padding:15px 40px;font-size:.9rem;">📅 Buat Reservasi Sekarang</a>
</section>

</main>

<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header"><h3>🛒 Keranjang Belanja</h3><button class="cart-close" id="cartClose">×</button></div>
    <div class="cart-items" id="cartItems"><div class="empty-state"><span class="icon">🛒</span><p>Keranjang masih kosong</p></div></div>
    <div class="cart-footer">
        <div class="cart-total"><span>Total</span><span id="cartTotal">Rp 0</span></div>
        <a href="pembayaran.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:12px;">Lanjut ke Pembayaran →</a>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
<script src="../assets/js/customer.js"></script>
</body>
</html>
