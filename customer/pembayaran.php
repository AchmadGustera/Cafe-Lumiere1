<?php
session_start();
require_once '../config/database.php';

$cart_items = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cart_items as $item) $subtotal += $item['harga'] * $item['jumlah'];
$pajak  = round($subtotal * 0.11);
$total  = $subtotal + $pajak;

$success = '';
if (isset($_SESSION['flash_success'])) { $success = $_SESSION['flash_success']; unset($_SESSION['flash_success']); }
$error = '';
if (isset($_SESSION['flash_error'])) { $error = $_SESSION['flash_error']; unset($_SESSION['flash_error']); }

// Ambil kode pesanan terakhir dari session
$last_order = null;
if (!empty($_SESSION['last_order_kode'])) {
    $lk = db_escape($conn, $_SESSION['last_order_kode']);
    $lo = db_query($conn, "SELECT p.*, GROUP_CONCAT(dp.nama_menu,' x',dp.jumlah SEPARATOR ', ') as items
                           FROM pesanan p LEFT JOIN detail_pesanan dp ON dp.id_pesanan=p.id
                           WHERE p.kode_pesanan='$lk' GROUP BY p.id LIMIT 1");
    if ($lo && mysqli_num_rows($lo)) $last_order = mysqli_fetch_assoc($lo);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Pembayaran - Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="main-content">

<div class="page-header">
    <div class="breadcrumb">Beranda / Pembayaran</div>
    <h1>Checkout & Pembayaran</h1>
    <p>Selesaikan pesanan Anda dengan aman</p>
</div>

<div class="section" style="max-width:960px;">

<?php if ($success && $last_order): ?>
<!-- SUKSES ORDER -->
<div style="background:linear-gradient(135deg,#0d1a0f,#1a3320);border-radius:var(--radius-lg);padding:32px;margin-bottom:28px;border:1px solid rgba(45,138,78,.35);">
    <div style="text-align:center;margin-bottom:20px;">
        <div style="font-size:3rem;margin-bottom:8px;">✅</div>
        <h2 style="color:#5cb85c;font-size:1.4rem;">Pesanan Berhasil Dibuat!</h2>
        <p style="color:rgba(255,255,255,.55);margin-top:6px;font-size:.88rem;">Kode pesanan Anda:</p>
        <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--gold);font-weight:700;margin-top:4px;">
            <?php echo htmlspecialchars($last_order['kode_pesanan']); ?>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;background:rgba(255,255,255,.05);border-radius:10px;padding:18px;">
        <div style="text-align:center;">
            <div style="font-size:.68rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px;">Total</div>
            <div style="font-size:1.1rem;font-weight:700;color:#C9A84C;"><?php echo format_rupiah($last_order['total_harga']); ?></div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:.68rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px;">Metode</div>
            <div style="font-size:.9rem;font-weight:600;color:#fff;"><?php echo strtoupper($last_order['metode_pembayaran']); ?></div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:.68rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px;">Status</div>
            <span class="badge badge-menunggu"><?php echo $last_order['status_pembayaran']; ?></span>
        </div>
    </div>
    <?php if ($last_order['metode_pembayaran'] === 'transfer' || $last_order['metode_pembayaran'] === 'qris'): ?>
    <div style="margin-top:16px;padding:14px 18px;background:rgba(214,137,16,.12);border-radius:8px;border:1px solid rgba(214,137,16,.25);">
        <div style="font-size:.82rem;color:rgba(255,255,255,.7);line-height:1.6;">
            ⚠️ Silakan lakukan pembayaran sesuai metode yang dipilih di bawah. Pesanan akan otomatis <strong style="color:#f0b429;">expired dalam 24 jam</strong> jika belum dikonfirmasi.
        </div>
    </div>
    <?php endif; ?>
</div>
<?php elseif ($success): ?>
<div class="alert alert-success">✅ <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (empty($cart_items)): ?>
<div class="form-card" style="text-align:center;padding:60px;">
    <div style="font-size:4rem;margin-bottom:20px;">🛒</div>
    <h2 style="margin-bottom:12px;">Keranjang Kosong</h2>
    <p style="color:var(--text2);margin-bottom:24px;">Silakan pilih menu terlebih dahulu.</p>
    <a href="menu.php" class="btn btn-gold">🍽 Pilih Menu</a>
</div>
<?php else: ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:28px;align-items:start;">

<!-- FORM CHECKOUT -->
<div class="form-card fade-in">
    <h2 style="margin-bottom:4px;font-size:1.3rem;">Data Pemesan</h2>
    <p style="color:var(--text2);font-size:.83rem;margin-bottom:24px;">Lengkapi data Anda untuk melanjutkan pembayaran</p>

    <form action="proses/checkout.php" method="POST" id="checkoutForm">
        <div class="form-group">
            <label>Nama Lengkap *</label>
            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Anda" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
            </div>
            <div class="form-group">
                <label>Telepon</label>
                <input type="tel" name="no_telepon" class="form-control" placeholder="08xx-xxxx-xxxx">
            </div>
        </div>
        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan untuk pesanan..."></textarea>
        </div>

        <!-- METODE PEMBAYARAN -->
        <div style="margin-top:4px;">
            <label style="display:block;font-size:.78rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text2);margin-bottom:12px;">Metode Pembayaran *</label>
            <div class="payment-methods">
                <div class="pay-method selected" data-value="cash" onclick="selectPayment(this)">
                    <span class="pay-icon">💵</span>
                    <div class="pay-name">Cash</div>
                    <div class="pay-desc">Bayar di kasir</div>
                </div>
                <div class="pay-method" data-value="transfer" onclick="selectPayment(this)">
                    <span class="pay-icon">🏦</span>
                    <div class="pay-name">Transfer Bank</div>
                    <div class="pay-desc">BCA, Mandiri, BRI</div>
                </div>
                <div class="pay-method" data-value="qris" onclick="selectPayment(this)">
                    <span class="pay-icon">📱</span>
                    <div class="pay-name">QRIS</div>
                    <div class="pay-desc">Scan & bayar</div>
                </div>
            </div>
            <input type="hidden" name="metode_pembayaran" id="metode_pembayaran" value="cash">
        </div>

        <!-- INFO BOX TRANSFER -->
        <div class="payment-info-box transfer" id="infoTransfer">
            <h4 style="color:#1a5276;">🏦 Informasi Transfer Bank</h4>
            <p style="font-size:.78rem;color:var(--text2);margin-bottom:12px;">Transfer ke salah satu rekening berikut, lalu konfirmasi ke admin.</p>
            <div class="bank-item">
                <div class="bank-logo" style="background:#006B54;">BCA</div>
                <div class="bank-detail">
                    <div class="bank-name">BCA — Bank Central Asia</div>
                    <div class="bank-no" id="bca-no">1234567890</div>
                    <div class="bank-holder">a.n. PT Cafe Lumiere Indonesia</div>
                </div>
                <button type="button" class="copy-btn" onclick="copyNorek('1234567890',this)">Salin</button>
            </div>
            <div class="bank-item">
                <div class="bank-logo" style="background:#003087;">Mandiri</div>
                <div class="bank-detail">
                    <div class="bank-name">Mandiri — Bank Mandiri</div>
                    <div class="bank-no">1100098765432</div>
                    <div class="bank-holder">a.n. PT Cafe Lumiere Indonesia</div>
                </div>
                <button type="button" class="copy-btn" onclick="copyNorek('1100098765432',this)">Salin</button>
            </div>
            <div class="bank-item">
                <div class="bank-logo" style="background:#00529C;">BRI</div>
                <div class="bank-detail">
                    <div class="bank-name">BRI — Bank Rakyat Indonesia</div>
                    <div class="bank-no">009801234567890</div>
                    <div class="bank-holder">a.n. PT Cafe Lumiere Indonesia</div>
                </div>
                <button type="button" class="copy-btn" onclick="copyNorek('009801234567890',this)">Salin</button>
            </div>
            <div style="margin-top:12px;padding:10px 14px;background:rgba(26,82,118,.08);border-radius:8px;font-size:.78rem;color:var(--info);">
                💡 Wajib transfer tepat sesuai jumlah total termasuk 3 digit terakhir sebagai kode unik. Konfirmasi via WhatsApp: <strong>0812-3456-7890</strong>
            </div>
        </div>

        <!-- INFO BOX QRIS -->
        <div class="payment-info-box qris" id="infoQris">
            <h4 style="color:#1e8449;">📱 Scan QRIS</h4>
            <p style="font-size:.78rem;color:var(--text2);margin-bottom:16px;">Scan QR Code di bawah menggunakan aplikasi e-wallet atau m-banking apapun.</p>
            <div class="qris-box">
                <div class="qris-img">
                    <!-- QR Code SVG representasi -->
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <rect width="200" height="200" fill="white"/>
                        <!-- QRIS label -->
                        <text x="100" y="22" text-anchor="middle" font-size="10" font-weight="bold" fill="#333" font-family="Arial">QRIS</text>
                        <!-- Top-left finder pattern -->
                        <rect x="10" y="28" width="52" height="52" rx="3" fill="none" stroke="#000" stroke-width="4"/>
                        <rect x="18" y="36" width="36" height="36" rx="1" fill="#000"/>
                        <rect x="26" y="44" width="20" height="20" rx="1" fill="white"/>
                        <rect x="30" y="48" width="12" height="12" fill="#000"/>
                        <!-- Top-right finder pattern -->
                        <rect x="138" y="28" width="52" height="52" rx="3" fill="none" stroke="#000" stroke-width="4"/>
                        <rect x="146" y="36" width="36" height="36" rx="1" fill="#000"/>
                        <rect x="154" y="44" width="20" height="20" rx="1" fill="white"/>
                        <rect x="158" y="48" width="12" height="12" fill="#000"/>
                        <!-- Bottom-left finder pattern -->
                        <rect x="10" y="120" width="52" height="52" rx="3" fill="none" stroke="#000" stroke-width="4"/>
                        <rect x="18" y="128" width="36" height="36" rx="1" fill="#000"/>
                        <rect x="26" y="136" width="20" height="20" rx="1" fill="white"/>
                        <rect x="30" y="140" width="12" height="12" fill="#000"/>
                        <!-- Data modules (simplified pattern) -->
                        <?php
                        $modules = [[70,28],[78,28],[90,28],[98,28],[106,28],[70,36],[90,36],[106,36],[70,44],[82,44],[90,44],[98,44],[78,52],[90,52],[98,52],[106,52],[70,60],[78,60],[98,60],[70,68],[82,68],[90,68],[106,68],[70,76],[78,76],[98,76],[106,76],[70,84],[86,84],[94,84],[70,92],[82,92],[90,92],[98,92],[106,92],[70,100],[78,100],[94,100],[106,100],[70,108],[82,108],[106,108],[78,116],[90,116],[98,116],[106,116],[70,120],[78,120],[86,120],[94,120],[78,128],[90,128],[98,128],[106,128],[70,136],[82,136],[90,136],[106,136],[70,144],[86,144],[94,144],[78,152],[86,152],[106,152],[70,160],[82,160],[90,160],[98,160],[106,160],[138,84],[146,84],[154,84],[162,84],[170,84],[138,92],[162,92],[138,100],[146,100],[154,100],[162,100],[138,108],[154,108],[170,108],[138,116],[146,116],[162,116],[170,116],[138,124],[154,124],[138,132],[146,132],[154,132],[170,132],[138,140],[162,140],[170,140],[138,148],[146,148],[154,148],[162,148],[138,156],[154,156],[170,156],[138,164],[146,164],[162,164],[170,164]];
                        foreach ($modules as $m) {
                            echo "<rect x='{$m[0]}' y='{$m[1]}' width='6' height='6' fill='#000'/>";
                        }
                        ?>
                        <!-- Center logo area -->
                        <rect x="88" y="88" width="24" height="24" rx="4" fill="white" stroke="#ddd" stroke-width="1"/>
                        <text x="100" y="104" text-anchor="middle" font-size="12" fill="#C9A84C" font-weight="bold" font-family="Arial">☕</text>
                        <!-- Bottom text -->
                        <text x="100" y="192" text-anchor="middle" font-size="7" fill="#666" font-family="Arial">Cafe Lumiere · NMID: ID102410XXXXXXX</text>
                    </svg>
                </div>
                <div style="font-size:.78rem;color:var(--text2);margin-bottom:8px;">
                    Berlaku untuk: GoPay · OVO · Dana · ShopeePay · LinkAja · Semua M-Banking
                </div>
                <div class="timer-box" id="qrisTimer" style="display:none;">
                    <div class="timer-label">Bayar sebelum waktu habis</div>
                    <div class="timer-count" id="timerDisplay">15:00</div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;font-size:.92rem;padding:14px;margin-top:20px;" id="btnCheckout">
            ✅ Konfirmasi Pesanan
        </button>
    </form>
</div>

<!-- RINGKASAN PESANAN -->
<div class="fade-in">
    <div class="form-card" style="position:sticky;top:90px;">
        <h3 style="margin-bottom:18px;font-size:1.05rem;">📋 Ringkasan Pesanan</h3>
        <div class="order-summary">
            <?php foreach ($cart_items as $item): ?>
            <div class="order-row">
                <span><?php echo htmlspecialchars($item['nama_menu']); ?> ×<?php echo $item['jumlah']; ?></span>
                <span><?php echo format_rupiah($item['harga'] * $item['jumlah']); ?></span>
            </div>
            <?php endforeach; ?>
            <div class="order-row">
                <span>Subtotal</span>
                <span><?php echo format_rupiah($subtotal); ?></span>
            </div>
            <div class="order-row">
                <span>Pajak (11%)</span>
                <span><?php echo format_rupiah($pajak); ?></span>
            </div>
            <div class="order-row">
                <span>Total Bayar</span>
                <span><?php echo format_rupiah($total); ?></span>
            </div>
        </div>
        <a href="menu.php" style="display:block;text-align:center;margin-top:14px;color:var(--text2);font-size:.82rem;">← Tambah Menu</a>
    </div>
</div>

</div><!-- end grid -->
<?php endif; ?>
</div>
</main>

<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header"><h3>🛒 Keranjang</h3><button class="cart-close" id="cartClose">×</button></div>
    <div class="cart-items" id="cartItems"><div class="empty-state"><span class="icon">🛒</span><p>Kosong</p></div></div>
    <div class="cart-footer"><div class="cart-total"><span>Total</span><span id="cartTotal">Rp 0</span></div></div>
</div>

<?php include 'partials/footer.php'; ?>
<script src="../assets/js/customer.js"></script>
<script>
function selectPayment(el) {
    document.querySelectorAll('.pay-method').forEach(m => m.classList.remove('selected'));
    el.classList.add('selected');
    const val = el.dataset.value;
    document.getElementById('metode_pembayaran').value = val;
    document.getElementById('infoTransfer').classList.toggle('show', val === 'transfer');
    document.getElementById('infoQris').classList.toggle('show', val === 'qris');
    if (val === 'qris') startQrisTimer();
    else clearQrisTimer();
}

function copyNorek(no, btn) {
    navigator.clipboard.writeText(no).then(() => {
        btn.textContent = '✓ Disalin!';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = 'Salin'; btn.classList.remove('copied'); }, 2500);
    }).catch(() => {
        const ta = document.createElement('textarea');
        ta.value = no; document.body.appendChild(ta); ta.select(); document.execCommand('copy');
        document.body.removeChild(ta);
        btn.textContent = '✓ Disalin!';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = 'Salin'; btn.classList.remove('copied'); }, 2500);
    });
}

let qrisInterval = null;
let qrisSeconds = 900; // 15 menit
function startQrisTimer() {
    document.getElementById('qrisTimer').style.display = 'block';
    clearInterval(qrisInterval);
    qrisSeconds = 900;
    qrisInterval = setInterval(() => {
        qrisSeconds--;
        const m = Math.floor(qrisSeconds / 60);
        const s = qrisSeconds % 60;
        document.getElementById('timerDisplay').textContent =
            String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        if (qrisSeconds <= 0) {
            clearInterval(qrisInterval);
            document.getElementById('timerDisplay').textContent = 'EXPIRED';
        }
    }, 1000);
}
function clearQrisTimer() {
    clearInterval(qrisInterval);
    document.getElementById('qrisTimer').style.display = 'none';
}
</script>
</body>
</html>
