<?php
// migrate.php — Jalankan SEKALI untuk update database lama ke versi baru
// Akses: http://localhost/cafe-lumiere/migrate.php
// HAPUS file ini setelah berhasil dijalankan!

require_once 'config/database.php';

$log = [];
$ok  = 0;
$err = 0;

function run_sql($conn, $sql, $desc) {
    global $log, $ok, $err;
    if (mysqli_query($conn, $sql)) {
        $log[] = ['ok', $desc];
        $ok++;
    } else {
        $e = mysqli_error($conn);
        // Ignore "Duplicate column" errors — berarti sudah ada
        if (strpos($e, 'Duplicate column') !== false || strpos($e, 'already exists') !== false) {
            $log[] = ['skip', $desc . ' (sudah ada)'];
        } else {
            $log[] = ['err', $desc . ' → ' . $e];
            $err++;
        }
    }
}

// ── ALTER TABLE pesanan ──────────────────────────────────────
run_sql($conn, "ALTER TABLE pesanan ADD COLUMN subtotal DECIMAL(12,2) DEFAULT 0 AFTER total_harga",
    "pesanan: tambah kolom subtotal");
run_sql($conn, "ALTER TABLE pesanan ADD COLUMN pajak DECIMAL(12,2) DEFAULT 0 AFTER subtotal",
    "pesanan: tambah kolom pajak");
run_sql($conn, "ALTER TABLE pesanan ADD COLUMN payment_token VARCHAR(255) DEFAULT NULL",
    "pesanan: tambah kolom payment_token");
run_sql($conn, "ALTER TABLE pesanan ADD COLUMN payment_url VARCHAR(500) DEFAULT NULL",
    "pesanan: tambah kolom payment_url");
run_sql($conn, "ALTER TABLE pesanan ADD COLUMN payment_expired DATETIME DEFAULT NULL",
    "pesanan: tambah kolom payment_expired");
run_sql($conn, "ALTER TABLE pesanan ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP",
    "pesanan: tambah kolom updated_at");

// Ubah enum status agar include 'expired'
run_sql($conn, "ALTER TABLE pesanan MODIFY COLUMN status_pembayaran ENUM('menunggu','lunas','gagal','expired') DEFAULT 'menunggu'",
    "pesanan: update enum status_pembayaran tambah 'expired'");

// ── BUAT tabel payment_log ───────────────────────────────────
run_sql($conn, "CREATE TABLE IF NOT EXISTS payment_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    kode_pesanan VARCHAR(20) NOT NULL,
    metode VARCHAR(50) NOT NULL,
    status_lama VARCHAR(50),
    status_baru VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE
)",  "buat tabel payment_log");

// ── BUAT tabel laporan_keuangan ──────────────────────────────
run_sql($conn, "CREATE TABLE IF NOT EXISTS laporan_keuangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('pemasukan','pengeluaran') NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    keterangan TEXT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal DATE NOT NULL,
    referensi VARCHAR(50) DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)", "buat tabel laporan_keuangan");

// ── INSERT contoh pengeluaran jika tabel kosong ──────────────
$cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM laporan_keuangan"))[0];
if ($cnt == 0) {
    run_sql($conn, "INSERT INTO laporan_keuangan (jenis, kategori, keterangan, jumlah, tanggal) VALUES
        ('pengeluaran','Bahan Baku','Pembelian biji kopi Aceh 5kg',450000,CURDATE()),
        ('pengeluaran','Operasional','Tagihan listrik',350000,CURDATE())",
        "insert contoh data pengeluaran");
}

// ── TAMPILKAN HASIL ──────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Migrasi Database - Cafe Lumiere</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:Arial,sans-serif;background:#f5f0e8;padding:40px 20px;color:#2D1F0A}
  .card{background:#fff;max-width:640px;margin:0 auto;border-radius:14px;padding:36px;box-shadow:0 4px 24px rgba(0,0,0,.1)}
  h1{font-size:1.4rem;margin-bottom:6px;color:#1A1208}
  .sub{font-size:.85rem;color:#7A6040;margin-bottom:24px}
  .item{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid #f0e8d8;font-size:.875rem}
  .item:last-child{border-bottom:none}
  .dot{width:8px;height:8px;border-radius:50%;margin-top:5px;flex-shrink:0}
  .dot.ok{background:#2d8a4e}
  .dot.skip{background:#d68910}
  .dot.err{background:#c0392b}
  .summary{margin-top:20px;padding:16px;border-radius:8px;background:#edfbf0;border:1px solid #5cb85c;font-size:.9rem}
  .summary.has-err{background:#fdecea;border-color:#e74c3c}
  .btns{margin-top:22px;display:flex;gap:12px;flex-wrap:wrap}
  .btn{padding:10px 22px;border-radius:8px;text-decoration:none;font-weight:700;font-size:.85rem;border:none;cursor:pointer}
  .btn-dark{background:#1A1208;color:#C9A84C}
  .btn-red{background:#c0392b;color:#fff}
  .warn{background:#fef9e7;border:1px solid #d68910;border-radius:8px;padding:12px 16px;font-size:.82rem;color:#7d6608;margin-top:16px}
</style>
</head>
<body>
<div class="card">
  <h1>🔧 Migrasi Database Cafe Lumiere</h1>
  <div class="sub">Update database lama ke versi v2.0</div>

  <?php foreach ($log as $item): ?>
  <div class="item">
    <div class="dot <?php echo $item[0]; ?>"></div>
    <div><?php echo htmlspecialchars($item[1]); ?></div>
  </div>
  <?php endforeach; ?>

  <div class="summary <?php echo $err>0?'has-err':''; ?>">
    <?php if ($err === 0): ?>
    ✅ Migrasi selesai! <?php echo $ok; ?> berhasil, <?php echo count(array_filter($log, fn($x)=>$x[0]==='skip')); ?> dilewati.
    <?php else: ?>
    ⚠️ Ada <?php echo $err; ?> error. Periksa log di atas.
    <?php endif; ?>
  </div>

  <div class="warn">⚠️ <strong>Hapus file migrate.php</strong> setelah selesai! Jangan biarkan aktif.</div>

  <div class="btns">
    <a href="admin/index.php" class="btn btn-dark">→ Buka Admin Panel</a>
    <a href="customer/index.php" class="btn btn-dark">→ Buka Website</a>
    <a href="migrate.php?hapus=1" class="btn btn-red" onclick="return confirm('Hapus file migrate.php?')">🗑 Hapus File Ini</a>
  </div>
</div>
</body>
</html>
<?php
// Auto hapus jika diminta
if (isset($_GET['hapus'])) {
    @unlink(__FILE__);
    echo "<script>alert('File migrate.php berhasil dihapus!');location.href='admin/index.php';</script>";
}
