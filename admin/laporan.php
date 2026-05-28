<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$success = $error = '';
if (isset($_SESSION['flash_success'])) { $success = $_SESSION['flash_success']; unset($_SESSION['flash_success']); }
if (isset($_SESSION['flash_error']))   { $error   = $_SESSION['flash_error'];   unset($_SESSION['flash_error']); }

// Filter tanggal
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$bulan = max(1, min(12, $bulan));
$tahun = max(2020, min(2030, $tahun));

$tgl_awal = "$tahun-" . str_pad($bulan,2,'0',STR_PAD_LEFT) . "-01";
$tgl_akhir = date('Y-m-t', strtotime($tgl_awal));

// === PEMASUKAN dari pesanan lunas ===
$q_pesanan = db_query($conn,
    "SELECT kode_pesanan, nama_pelanggan, total_harga, metode_pembayaran, updated_at as tanggal
     FROM pesanan
     WHERE status_pembayaran='lunas'
     AND DATE(updated_at) BETWEEN '$tgl_awal' AND '$tgl_akhir'
     ORDER BY updated_at DESC");

// === MANUAL ENTRIES (pemasukan + pengeluaran) ===
$q_manual = db_query($conn,
    "SELECT * FROM laporan_keuangan
     WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
     ORDER BY tanggal DESC, id DESC");

// === REKAP TOTAL ===
$r_masuk = mysqli_fetch_row(db_query($conn,
    "SELECT COALESCE(SUM(total_harga),0) FROM pesanan
     WHERE status_pembayaran='lunas' AND DATE(updated_at) BETWEEN '$tgl_awal' AND '$tgl_akhir'"))[0];

$r_manual_masuk = mysqli_fetch_row(db_query($conn,
    "SELECT COALESCE(SUM(jumlah),0) FROM laporan_keuangan
     WHERE jenis='pemasukan' AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'"))[0];

$r_keluar = mysqli_fetch_row(db_query($conn,
    "SELECT COALESCE(SUM(jumlah),0) FROM laporan_keuangan
     WHERE jenis='pengeluaran' AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'"))[0];

$total_masuk  = $r_masuk + $r_manual_masuk;
$total_keluar = $r_keluar;
$total_net    = $total_masuk - $total_keluar;

$nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Laporan Keuangan - Admin Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.chart-bar-wrap { display:flex; align-items:flex-end; gap:6px; height:80px; margin-top:8px; }
.chart-bar { flex:1; border-radius:4px 4px 0 0; min-height:4px; transition:height .4s; position:relative; cursor:pointer; }
.chart-bar:hover { opacity:.85; }
.chart-bar span { position:absolute; bottom:-18px; left:50%; transform:translateX(-50%); font-size:9px; color:var(--text2); white-space:nowrap; }
.tab-btn { padding:8px 18px; border:1.5px solid var(--border); border-radius:6px; background:var(--bg); cursor:pointer; font-size:.8rem; font-weight:600; color:var(--text2); transition:all .2s; }
.tab-btn.active { background:var(--primary); color:var(--gold); border-color:var(--primary); }
.tab-content { display:none; }
.tab-content.active { display:block; }
.print-only { display:none; }
@media print {
  .sidebar,.topbar,.search-bar,.tab-btn,.btn,.admin-footer,.no-print { display:none!important; }
  .main { margin-left:0!important; }
  .print-only { display:block!important; }
  body { background:white!important; }
  .table-card { border:1px solid #ccc!important; box-shadow:none!important; }
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="reservasi.php"><span class="icon">📅</span> Reservasi</a></li>
        <li><a href="menu.php"><span class="icon">🍽</span> Kelola Menu</a></li>
        <li><a href="pembayaran.php"><span class="icon">💳</span> Pembayaran</a></li>
        <li><a href="laporan.php" class="active"><span class="icon">📈</span> Laporan</a></li>
        <li><a href="lokasi.php"><span class="icon">📍</span> Lokasi</a></li>
        <li><a href="../customer/index.php" target="_blank"><span class="icon">🌐</span> Lihat Website</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout (<?php echo htmlspecialchars($_SESSION['admin_user']); ?>)</a></div>
</aside>

<div class="main">
<div class="topbar">
    <h1>Laporan Keuangan</h1>
    <div class="topbar-right">
        <!-- Export buttons -->
        <button onclick="exportExcel()" class="btn btn-success" title="Download Excel">📊 Excel</button>
        <button onclick="exportPDF()" class="btn btn-danger" title="Download PDF">📄 PDF</button>
        <div class="admin-badge">
            <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin_nama'],0,2)); ?></div>
            <span><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
        </div>
    </div>
</div>

<div class="page-content">

<?php if ($success): ?><div class="alert alert-success">✅ <?php echo $success; ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<!-- FILTER BULAN/TAHUN -->
<form method="GET" class="search-bar" id="filterForm">
    <select name="bulan" class="form-control" style="width:auto;" onchange="this.form.submit()">
        <?php for ($m=1;$m<=12;$m++): ?>
        <option value="<?php echo $m; ?>" <?php echo $m==$bulan?'selected':''; ?>><?php echo $nama_bulan[$m]; ?></option>
        <?php endfor; ?>
    </select>
    <select name="tahun" class="form-control" style="width:auto;" onchange="this.form.submit()">
        <?php for ($y=2024;$y<=2030;$y++): ?>
        <option value="<?php echo $y; ?>" <?php echo $y==$tahun?'selected':''; ?>><?php echo $y; ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit" class="btn btn-primary">Tampilkan</button>
</form>

<!-- RINGKASAN KEUANGAN -->
<div class="finance-summary" id="financeSummary">
    <div class="finance-card income">
        <div class="fc-label">💰 Total Pemasukan</div>
        <div class="fc-amount"><?php echo format_rupiah($total_masuk); ?></div>
        <div style="font-size:.72rem;color:var(--text2);margin-top:4px;"><?php echo $nama_bulan[$bulan].' '.$tahun; ?></div>
    </div>
    <div class="finance-card expense">
        <div class="fc-label">💸 Total Pengeluaran</div>
        <div class="fc-amount"><?php echo format_rupiah($total_keluar); ?></div>
        <div style="font-size:.72rem;color:var(--text2);margin-top:4px;"><?php echo $nama_bulan[$bulan].' '.$tahun; ?></div>
    </div>
    <div class="finance-card net">
        <div class="fc-label">📈 Laba Bersih</div>
        <div class="fc-amount" style="color:<?php echo $total_net>=0?'var(--success)':'var(--danger)'; ?>">
            <?php echo ($total_net<0?'- ':'').format_rupiah(abs($total_net)); ?>
        </div>
        <div style="font-size:.72rem;color:var(--text2);margin-top:4px;"><?php echo $nama_bulan[$bulan].' '.$tahun; ?></div>
    </div>
    <div class="finance-card" style="border-color:var(--border);">
        <div class="fc-label">📦 Total Transaksi</div>
        <div class="fc-amount" style="color:var(--primary);">
            <?php echo mysqli_num_rows($q_pesanan) + ($q_manual ? mysqli_num_rows($q_manual) : 0); ?>
        </div>
        <div style="font-size:.72rem;color:var(--text2);margin-top:4px;">entri bulan ini</div>
    </div>
</div>

<!-- TABS -->
<div style="display:flex;gap:8px;margin-bottom:20px;" class="no-print">
    <button class="tab-btn active" onclick="switchTab('pemasukan',this)">💰 Pemasukan</button>
    <button class="tab-btn" onclick="switchTab('pengeluaran',this)">💸 Pengeluaran</button>
    <button class="tab-btn" onclick="switchTab('semua',this)">📋 Semua Entri</button>
    <button class="tab-btn" onclick="switchTab('tambah',this)" style="margin-left:auto;">➕ Tambah Entri</button>
</div>

<!-- TAB: PEMASUKAN -->
<div class="tab-content active" id="tab-pemasukan">
<div class="table-card">
    <div class="table-card-header">
        <h3>💰 Pemasukan — <?php echo $nama_bulan[$bulan].' '.$tahun; ?></h3>
        <span style="font-size:.82rem;color:var(--text2);">Total: <strong><?php echo format_rupiah($total_masuk); ?></strong></span>
    </div>
    <div class="table-responsive">
        <table id="tbl-pemasukan">
            <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Metode</th><th>Jumlah</th></tr></thead>
            <tbody>
            <?php
            // Pesanan lunas
            if ($q_pesanan) mysqli_data_seek($q_pesanan, 0);
            $has_row = false;
            if ($q_pesanan && mysqli_num_rows($q_pesanan) > 0):
                while ($p = mysqli_fetch_assoc($q_pesanan)):
                $has_row = true;
            ?>
            <tr>
                <td><?php echo date('d M Y', strtotime($p['tanggal'])); ?></td>
                <td>Pesanan <strong><?php echo htmlspecialchars($p['kode_pesanan']); ?></strong><br>
                    <small style="color:var(--text2);"><?php echo htmlspecialchars($p['nama_pelanggan']); ?></small></td>
                <td><span class="badge badge-pemasukan">Penjualan</span></td>
                <td><?php echo strtoupper($p['metode_pembayaran']); ?></td>
                <td style="font-weight:700;color:var(--success);"><?php echo format_rupiah($p['total_harga']); ?></td>
            </tr>
            <?php endwhile; endif;
            // Manual pemasukan
            if ($q_manual) mysqli_data_seek($q_manual, 0);
            if ($q_manual && mysqli_num_rows($q_manual) > 0):
                while ($lk = mysqli_fetch_assoc($q_manual)):
                    if ($lk['jenis'] !== 'pemasukan') continue;
                    $has_row = true;
            ?>
            <tr>
                <td><?php echo date('d M Y', strtotime($lk['tanggal'])); ?></td>
                <td><?php echo htmlspecialchars($lk['keterangan']); ?>
                    <?php if ($lk['referensi']): ?><br><small style="color:var(--text2);">Ref: <?php echo htmlspecialchars($lk['referensi']); ?></small><?php endif; ?>
                </td>
                <td><span class="badge badge-pemasukan"><?php echo htmlspecialchars($lk['kategori']); ?></span></td>
                <td>Manual</td>
                <td style="font-weight:700;color:var(--success);"><?php echo format_rupiah($lk['jumlah']); ?></td>
            </tr>
            <?php endwhile; endif;
            if (!$has_row): ?>
            <tr><td colspan="5"><div class="empty-state"><span class="icon">💰</span><p>Belum ada pemasukan bulan ini.</p></div></td></tr>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr style="background:var(--bg);font-weight:700;">
                    <td colspan="4" style="padding:13px 18px;text-align:right;color:var(--text2);">Total Pemasukan</td>
                    <td style="padding:13px 18px;color:var(--success);font-size:1.02rem;"><?php echo format_rupiah($total_masuk); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</div>

<!-- TAB: PENGELUARAN -->
<div class="tab-content" id="tab-pengeluaran">
<div class="table-card">
    <div class="table-card-header">
        <h3>💸 Pengeluaran — <?php echo $nama_bulan[$bulan].' '.$tahun; ?></h3>
        <span style="font-size:.82rem;color:var(--text2);">Total: <strong><?php echo format_rupiah($total_keluar); ?></strong></span>
    </div>
    <div class="table-responsive">
        <table id="tbl-pengeluaran">
            <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Jumlah</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php
            if ($q_manual) mysqli_data_seek($q_manual, 0);
            $has_keluar = false;
            if ($q_manual && mysqli_num_rows($q_manual) > 0):
                while ($lk = mysqli_fetch_assoc($q_manual)):
                    if ($lk['jenis'] !== 'pengeluaran') continue;
                    $has_keluar = true;
            ?>
            <tr>
                <td><?php echo date('d M Y', strtotime($lk['tanggal'])); ?></td>
                <td><?php echo htmlspecialchars($lk['keterangan']); ?></td>
                <td><span class="badge badge-pengeluaran"><?php echo htmlspecialchars($lk['kategori']); ?></span></td>
                <td style="font-weight:700;color:var(--danger);"><?php echo format_rupiah($lk['jumlah']); ?></td>
                <td>
                    <a href="proses/hapus_laporan.php?id=<?php echo $lk['id']; ?>&bulan=<?php echo $bulan; ?>&tahun=<?php echo $tahun; ?>"
                       class="btn btn-danger btn-sm"
                       data-confirm="Hapus entri pengeluaran ini?">🗑</a>
                </td>
            </tr>
            <?php endwhile; endif;
            if (!$has_keluar): ?>
            <tr><td colspan="5"><div class="empty-state"><span class="icon">💸</span><p>Belum ada pengeluaran bulan ini.</p></div></td></tr>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr style="background:var(--bg);font-weight:700;">
                    <td colspan="3" style="padding:13px 18px;text-align:right;color:var(--text2);">Total Pengeluaran</td>
                    <td style="padding:13px 18px;color:var(--danger);font-size:1.02rem;"><?php echo format_rupiah($total_keluar); ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</div>

<!-- TAB: SEMUA -->
<div class="tab-content" id="tab-semua">
<div class="table-card">
    <div class="table-card-header">
        <h3>📋 Semua Entri — <?php echo $nama_bulan[$bulan].' '.$tahun; ?></h3>
    </div>
    <div class="table-responsive">
        <table id="tbl-semua">
            <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Kategori</th><th>Jumlah</th></tr></thead>
            <tbody>
            <?php
            // Gabungkan semua untuk tampilan
            $all_rows = [];
            if ($q_pesanan) { mysqli_data_seek($q_pesanan,0); while ($r = mysqli_fetch_assoc($q_pesanan)) { $all_rows[] = ['tgl'=>$r['tanggal'],'jenis'=>'pemasukan','ket'=>'Pesanan '.$r['kode_pesanan'].' - '.$r['nama_pelanggan'],'kat'=>'Penjualan','jml'=>$r['total_harga']]; } }
            if ($q_manual) { mysqli_data_seek($q_manual,0); while ($r = mysqli_fetch_assoc($q_manual)) { $all_rows[] = ['tgl'=>$r['tanggal'],'jenis'=>$r['jenis'],'ket'=>$r['keterangan'],'kat'=>$r['kategori'],'jml'=>$r['jumlah']]; } }
            usort($all_rows, fn($a,$b) => strcmp($b['tgl'],$a['tgl']));
            if ($all_rows): foreach ($all_rows as $row): ?>
            <tr>
                <td><?php echo date('d M Y', strtotime($row['tgl'])); ?></td>
                <td><span class="badge badge-<?php echo $row['jenis']; ?>"><?php echo $row['jenis']; ?></span></td>
                <td><?php echo htmlspecialchars($row['ket']); ?></td>
                <td><?php echo htmlspecialchars($row['kat']); ?></td>
                <td style="font-weight:700;color:<?php echo $row['jenis']==='pemasukan'?'var(--success)':'var(--danger)'; ?>;">
                    <?php echo ($row['jenis']==='pengeluaran'?'- ':'+ ').format_rupiah($row['jml']); ?>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5"><div class="empty-state"><span class="icon">📋</span><p>Belum ada data.</p></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- TAB: TAMBAH ENTRI -->
<div class="tab-content" id="tab-tambah">
<div class="table-card">
    <div class="table-card-header"><h3>➕ Tambah Entri Manual</h3></div>
    <div style="padding:24px;max-width:560px;">
        <form action="proses/tambah_laporan.php" method="POST">
            <input type="hidden" name="redirect_bulan" value="<?php echo $bulan; ?>">
            <input type="hidden" name="redirect_tahun" value="<?php echo $tahun; ?>">
            <div class="form-row">
                <div class="form-group">
                    <label>Jenis *</label>
                    <select name="jenis" class="form-control" required>
                        <option value="pemasukan">💰 Pemasukan</option>
                        <option value="pengeluaran">💸 Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="kategori" class="form-control" required>
                        <option value="Penjualan">Penjualan</option>
                        <option value="Bahan Baku">Bahan Baku</option>
                        <option value="Operasional">Operasional</option>
                        <option value="Gaji">Gaji</option>
                        <option value="Sewa">Sewa</option>
                        <option value="Peralatan">Peralatan</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Keterangan *</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Deskripsi transaksi" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah (Rp) *</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="150000" min="1" required>
                </div>
                <div class="form-group">
                    <label>Tanggal *</label>
                    <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>No. Referensi</label>
                <input type="text" name="referensi" class="form-control" placeholder="No. faktur, kode pesanan, dll.">
            </div>
            <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:11px;">💾 Simpan Entri</button>
        </form>
    </div>
</div>
</div>

</div><!-- page-content -->

<footer class="admin-footer">
    &copy; <?php echo date('Y'); ?> <strong>Cafe Lumiere</strong> — Admin Panel. Semua hak cipta dilindungi.
</footer>
</div><!-- main -->

<!-- Hidden table for Excel export -->
<div style="display:none;">
<table id="tbl-export-all">
    <thead>
        <tr><th colspan="5" style="font-size:14pt;font-weight:bold;">Laporan Keuangan Cafe Lumiere</th></tr>
        <tr><th colspan="5">Periode: <?php echo $nama_bulan[$bulan].' '.$tahun; ?></th></tr>
        <tr><th colspan="5"></th></tr>
        <tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Kategori</th><th>Jumlah (Rp)</th></tr>
    </thead>
    <tbody>
    <?php
    if ($all_rows ?? false): foreach ($all_rows as $row): ?>
    <tr>
        <td><?php echo date('d/m/Y', strtotime($row['tgl'])); ?></td>
        <td><?php echo strtoupper($row['jenis']); ?></td>
        <td><?php echo htmlspecialchars($row['ket']); ?></td>
        <td><?php echo htmlspecialchars($row['kat']); ?></td>
        <td><?php echo ($row['jenis']==='pengeluaran'?'-':'').number_format($row['jml'],0,',','.'); ?></td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="4"><strong>Total Pemasukan</strong></td><td><?php echo number_format($total_masuk,0,',','.'); ?></td></tr>
        <tr><td colspan="4"><strong>Total Pengeluaran</strong></td><td><?php echo number_format($total_keluar,0,',','.'); ?></td></tr>
        <tr><td colspan="4"><strong>Laba Bersih</strong></td><td><?php echo number_format($total_net,0,',','.'); ?></td></tr>
    </tfoot>
</table>
</div>

<script src="../assets/js/admin.js"></script>
<script>
// TAB SWITCHING
function switchTab(name, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

// KONFIRMASI HAPUS
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => { if (!confirm(el.dataset.confirm)) e.preventDefault(); });
});

// ===== EXPORT EXCEL =====
function exportExcel() {
    const tbl = document.getElementById('tbl-export-all');
    const wb  = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="utf-8"><style>th{background:#1A1208;color:#C9A84C;} .pemasukan{color:green;} .pengeluaran{color:red;}</style></head><body>' + tbl.outerHTML + '</body></html>';
    const blob = new Blob([wb], { type: 'application/vnd.ms-excel' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    const bulan = document.querySelector('select[name="bulan"]').value;
    const tahun = document.querySelector('select[name="tahun"]').value;
    a.href = url;
    a.download = 'laporan-keuangan-' + tahun + '-' + String(bulan).padStart(2,'0') + '.xls';
    a.click();
    URL.revokeObjectURL(url);
    showToast('📊 File Excel berhasil diunduh!');
}

// ===== EXPORT PDF =====
function exportPDF() {
    const bulan = document.querySelector('select[name="bulan"]').options[document.querySelector('select[name="bulan"]').selectedIndex].text;
    const tahun = document.querySelector('select[name="tahun"]').value;

    const printWin = window.open('', '_blank', 'width=900,height=700');
    printWin.document.write(`
    <!DOCTYPE html><html><head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - Cafe Lumiere</title>
    <style>
      *{margin:0;padding:0;box-sizing:border-box;}
      body{font-family:Arial,sans-serif;font-size:11pt;color:#222;padding:24px;}
      .header{text-align:center;margin-bottom:24px;border-bottom:2px solid #C9A84C;padding-bottom:16px;}
      .header h1{font-size:18pt;color:#1A1208;margin-bottom:4px;}
      .header h2{font-size:13pt;color:#C9A84C;font-weight:normal;}
      .header p{font-size:9pt;color:#666;margin-top:4px;}
      .summary{display:flex;gap:12px;margin-bottom:20px;}
      .sum-box{flex:1;padding:12px 16px;border-radius:8px;border:1px solid #ddd;}
      .sum-box .label{font-size:8pt;text-transform:uppercase;letter-spacing:.08em;color:#777;margin-bottom:4px;}
      .sum-box .val{font-size:14pt;font-weight:700;}
      .sum-box.in .val{color:#2d8a4e;}
      .sum-box.out .val{color:#c0392b;}
      .sum-box.net .val{color:#C9A84C;}
      table{width:100%;border-collapse:collapse;margin-bottom:20px;}
      thead th{background:#1A1208;color:#C9A84C;padding:9px 12px;text-align:left;font-size:9pt;}
      tbody td{padding:8px 12px;border-bottom:1px solid #eee;font-size:9.5pt;}
      tbody tr:nth-child(even){background:#f9f6f0;}
      tfoot td{padding:9px 12px;font-weight:700;border-top:2px solid #1A1208;}
      .badge-p{background:#edfbf0;color:#2d8a4e;padding:2px 8px;border-radius:12px;font-size:8pt;}
      .badge-e{background:#fdecea;color:#c0392b;padding:2px 8px;border-radius:12px;font-size:8pt;}
      .section-title{font-size:11pt;font-weight:700;margin:16px 0 8px;color:#1A1208;border-left:3px solid #C9A84C;padding-left:8px;}
      .footer{text-align:center;margin-top:32px;font-size:8pt;color:#999;border-top:1px solid #eee;padding-top:12px;}
      @media print{body{padding:0 16px;}}
    </style>
    </head><body>
    <div class="header">
      <h1>☕ Cafe Lumiere</h1>
      <h2>Laporan Keuangan</h2>
      <p>Periode: ${bulan} ${tahun} &nbsp;|&nbsp; Dicetak: ${new Date().toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'})}</p>
    </div>
    <div class="summary">
      <div class="sum-box in"><div class="label">Total Pemasukan</div><div class="val"><?php echo format_rupiah($total_masuk); ?></div></div>
      <div class="sum-box out"><div class="label">Total Pengeluaran</div><div class="val"><?php echo format_rupiah($total_keluar); ?></div></div>
      <div class="sum-box net"><div class="label">Laba Bersih</div><div class="val"><?php echo ($total_net<0?'- ':'').format_rupiah(abs($total_net)); ?></div></div>
    </div>
    <div class="section-title">Rincian Transaksi</div>
    <table>
      <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Kategori</th><th style="text-align:right;">Jumlah</th></tr></thead>
      <tbody>
        <?php
        if (!empty($all_rows)): foreach ($all_rows as $row):
            $badge = $row['jenis']==='pemasukan' ? 'badge-p' : 'badge-e';
            $sign  = $row['jenis']==='pengeluaran' ? '- ' : '';
            echo "<tr><td>".date('d/m/Y',strtotime($row['tgl']))."</td>";
            echo "<td><span class='$badge'>".strtoupper($row['jenis'])."</span></td>";
            echo "<td>".htmlspecialchars($row['ket'])."</td>";
            echo "<td>".htmlspecialchars($row['kat'])."</td>";
            echo "<td style='text-align:right;font-weight:600;'>$sign".format_rupiah($row['jml'])."</td></tr>";
        endforeach; endif;
        ?>
      </tbody>
      <tfoot>
        <tr><td colspan="4" style="text-align:right;">Total Pemasukan</td><td style="text-align:right;color:#2d8a4e;"><?php echo format_rupiah($total_masuk); ?></td></tr>
        <tr><td colspan="4" style="text-align:right;">Total Pengeluaran</td><td style="text-align:right;color:#c0392b;"><?php echo format_rupiah($total_keluar); ?></td></tr>
        <tr style="background:#fef9e7;"><td colspan="4" style="text-align:right;">Laba Bersih</td><td style="text-align:right;color:#C9A84C;"><?php echo ($total_net<0?'- ':'').format_rupiah(abs($total_net)); ?></td></tr>
      </tfoot>
    </table>
    <div class="footer">&copy; ${new Date().getFullYear()} Cafe Lumiere. Laporan ini digenerate secara otomatis.</div>
    </body></html>`);
    printWin.document.close();
    setTimeout(() => { printWin.focus(); printWin.print(); }, 800);
}

function showToast(msg) {
    let t = document.getElementById('toast');
    if (!t) { t = document.createElement('div'); t.id='toast'; t.className='toast'; document.body.appendChild(t); }
    t.textContent = msg; t.style.cssText='position:fixed;bottom:28px;right:28px;background:#1A1208;color:#C9A84C;padding:12px 22px;border-radius:8px;font-size:.875rem;box-shadow:0 8px 24px rgba(0,0,0,.25);z-index:9999;border-left:3px solid #C9A84C;';
    t.style.opacity='1';
    setTimeout(() => { t.style.opacity='0'; }, 3500);
}
</script>
</body>
</html>
