<?php
session_start();
require_once '../config/database.php';
$emojis = [1=>'☕',2=>'🧊',3=>'🍽',4=>'🥐',5=>'🍮'];
$filter_kat = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$where = $filter_kat ? "WHERE m.tersedia=1 AND m.id_kategori=$filter_kat" : "WHERE m.tersedia=1";
$menus = db_query($conn, "SELECT m.*, k.nama_kategori FROM menu m JOIN kategori_menu k ON m.id_kategori=k.id $where ORDER BY m.id_kategori, m.nama_menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Buku Menu - Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/customer.css">
<style>
.menu-card-thumb{width:100%;height:210px;object-fit:cover;display:block}
.menu-card-emoji{width:100%;height:210px;background:linear-gradient(135deg,var(--cream2),var(--cream3));display:flex;align-items:center;justify-content:center;font-size:3.8rem}
</style>
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="main-content">
<div class="page-header">
    <div class="breadcrumb">Beranda / Menu</div>
    <h1>Buku Menu</h1>
    <p>Temukan pilihan hidangan dan minuman terbaik kami</p>
</div>
<div class="section">
    <div class="menu-filter">
        <a href="menu.php" class="filter-btn <?php echo !$filter_kat?'active':''; ?>">Semua</a>
        <?php $kat_q = db_query($conn,"SELECT * FROM kategori_menu ORDER BY id"); while ($k=mysqli_fetch_assoc($kat_q)): ?>
        <a href="menu.php?kategori=<?php echo $k['id']; ?>" class="filter-btn <?php echo $filter_kat==$k['id']?'active':''; ?>">
            <?php echo ($emojis[$k['id']]??'').' '.htmlspecialchars($k['nama_kategori']); ?>
        </a>
        <?php endwhile; ?>
    </div>
    <div class="menu-grid">
        <?php if ($menus && mysqli_num_rows($menus)>0):
            while ($m=mysqli_fetch_assoc($menus)):
            $img_path = __DIR__.'/../assets/img/menu/'.$m['gambar'];
            $has_img  = !empty($m['gambar']) && $m['gambar']!=='default.jpg' && file_exists($img_path);
        ?>
        <div class="menu-card fade-in" data-category="<?php echo $m['id_kategori']; ?>">
            <?php if ($has_img): ?>
            <img src="../assets/img/menu/<?php echo htmlspecialchars($m['gambar']); ?>" alt="<?php echo htmlspecialchars($m['nama_menu']); ?>"
                 class="menu-card-thumb" loading="lazy"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="menu-card-emoji" style="display:none"><?php echo $emojis[$m['id_kategori']]??'🍽'; ?></div>
            <?php else: ?>
            <div class="menu-card-emoji"><?php echo $emojis[$m['id_kategori']]??'🍽'; ?></div>
            <?php endif; ?>
            <div class="menu-card-body">
                <div class="menu-card-kategori"><?php echo htmlspecialchars($m['nama_kategori']); ?></div>
                <h3><?php echo htmlspecialchars($m['nama_menu']); ?></h3>
                <p><?php echo htmlspecialchars($m['deskripsi']); ?></p>
                <div class="menu-card-footer">
                    <span class="menu-price"><?php echo format_rupiah($m['harga']); ?></span>
                    <button class="add-to-cart" data-id="<?php echo $m['id']; ?>" data-name="<?php echo htmlspecialchars($m['nama_menu']); ?>">+</button>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="empty-state" style="grid-column:1/-1"><span class="icon">🍽</span><p>Menu tidak tersedia.</p></div>
        <?php endif; ?>
    </div>
</div>
</main>
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header"><h3>🛒 Keranjang Belanja</h3><button class="cart-close" id="cartClose">×</button></div>
    <div class="cart-items" id="cartItems"><div class="empty-state"><span class="icon">🛒</span><p>Kosong</p></div></div>
    <div class="cart-footer"><div class="cart-total"><span>Total</span><span id="cartTotal">Rp 0</span></div><a href="pembayaran.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:12px;">Checkout →</a></div>
</div>
<?php include 'partials/footer.php'; ?>
<script src="../assets/js/customer.js"></script>
</body>
</html>
