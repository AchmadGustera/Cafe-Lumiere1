<?php
session_start();
require_once '../config/database.php';
require_once '_auth.php';

$success = $error = '';
if (isset($_SESSION['flash_success'])) { $success = $_SESSION['flash_success']; unset($_SESSION['flash_success']); }
if (isset($_SESSION['flash_error']))   { $error   = $_SESSION['flash_error'];   unset($_SESSION['flash_error']);   }

$menus = db_query($conn, "SELECT m.*, k.nama_kategori FROM menu m JOIN kategori_menu k ON m.id_kategori=k.id ORDER BY k.id, m.nama_menu");
$emojis = [1=>'☕',2=>'🧊',3=>'🍽',4=>'🥐',5=>'🍮'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Menu - Admin Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.thumb-wrap {
    width: 56px; height: 56px; border-radius: 8px; overflow: hidden;
    background: var(--bg); display: flex; align-items: center;
    justify-content: center; font-size: 1.6rem; flex-shrink: 0;
    border: 1px solid var(--border);
}
.thumb-wrap img { width: 100%; height: 100%; object-fit: cover; }
/* Preview di modal */
#imgPreviewBox {
    display: none;
    width: 100%; height: 160px; border-radius: 10px; overflow: hidden;
    background: var(--bg); margin-top: 8px; border: 1.5px dashed var(--border);
    position: relative;
}
#imgPreviewBox img { width: 100%; height: 100%; object-fit: cover; }
#imgPreviewBox .no-img {
    width: 100%; height: 100%; display: flex; align-items: center;
    justify-content: center; flex-direction: column; gap: 8px;
    color: var(--text-2); font-size: 0.85rem;
}
#imgPreviewBox .no-img span { font-size: 2.5rem; }
.upload-zone {
    border: 2px dashed var(--border); border-radius: 10px;
    padding: 24px; text-align: center; cursor: pointer;
    transition: all 0.2s; background: var(--bg);
    position: relative;
}
.upload-zone:hover, .upload-zone.dragover {
    border-color: var(--gold); background: rgba(201,168,76,0.05);
}
.upload-zone input[type=file] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.upload-zone .upload-icon { font-size: 2rem; display: block; margin-bottom: 6px; }
.upload-zone p { font-size: 0.82rem; color: var(--text-2); margin: 0; }
.upload-zone strong { color: var(--gold); }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo"><h2>☕ Cafe Lumiere</h2><span>Admin Panel</span></div>
    <ul class="sidebar-menu">
        <li><a href="index.php"><span class="icon">📊</span> Dashboard</a></li>
        <li><a href="reservasi.php"><span class="icon">📅</span> Reservasi</a></li>
        <li><a href="menu.php" class="active"><span class="icon">🍽</span> Kelola Menu</a></li>
        <li><a href="pembayaran.php"><span class="icon">💳</span> Pembayaran</a></li>
        <li><a href="laporan.php"><span class="icon">📈</span> Laporan</a></li>
        <li><a href="lokasi.php"><span class="icon">📍</span> Lokasi</a></li>
        <li><a href="../customer/index.php" target="_blank"><span class="icon">🌐</span> Lihat Website</a></li>
    </ul>
    <div class="sidebar-footer"><a href="proses/logout.php">🚪 Logout (<?php echo htmlspecialchars($_SESSION['admin_user']); ?>)</a></div>
</aside>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <h1>Kelola Menu</h1>
        <div class="topbar-right">
            <button class="btn btn-gold" id="btnTambah">+ Tambah Menu</button>
            <div class="admin-badge">
                <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['admin_nama'], 0, 2)); ?></div>
                <span><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
            </div>
        </div>
    </div>

    <div class="page-content">
        <?php if ($success): ?><div class="alert alert-success">✅ <?php echo $success; ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 Cari nama menu...">
            <select onchange="filterKategori(this.value)">
                <option value="">Semua Kategori</option>
                <?php
                $kat_list = db_query($conn, "SELECT * FROM kategori_menu ORDER BY id");
                while ($kat = mysqli_fetch_assoc($kat_list)):
                ?>
                <option value="kat-<?php echo $kat['id']; ?>"><?php echo htmlspecialchars($kat['nama_kategori']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="table-card">
            <div class="table-card-header">
                <h3>Daftar Menu</h3>
                <span style="font-size:0.82rem;color:var(--text-2);">
                    Total: <?php echo $menus ? mysqli_num_rows($menus) : 0; ?> item
                </span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="60">Foto</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($menus && mysqli_num_rows($menus) > 0):
                        while ($m = mysqli_fetch_assoc($menus)):
                        $img_path = __DIR__ . '/../assets/img/menu/' . $m['gambar'];
                        $has_img  = !empty($m['gambar']) && $m['gambar'] !== 'default.jpg' && file_exists($img_path);
                    ?>
                    <tr data-status="kat-<?php echo $m['id_kategori']; ?>">
                        <!-- THUMBNAIL -->
                        <td>
                            <div class="thumb-wrap">
                                <?php if ($has_img): ?>
                                    <img src="../assets/img/menu/<?php echo htmlspecialchars($m['gambar']); ?>"
                                         alt="<?php echo htmlspecialchars($m['nama_menu']); ?>"
                                         onerror="this.parentElement.innerHTML='<?php echo $emojis[$m['id_kategori']] ?? '🍽'; ?>'">
                                <?php else: ?>
                                    <?php echo $emojis[$m['id_kategori']] ?? '🍽'; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($m['nama_menu']); ?></strong><br>
                            <small style="color:var(--text-2);"><?php echo htmlspecialchars(mb_substr($m['deskripsi'], 0, 55)); ?>...</small>
                        </td>
                        <td><?php echo htmlspecialchars($m['nama_kategori']); ?></td>
                        <td><strong><?php echo format_rupiah($m['harga']); ?></strong></td>
                        <td>
                            <span class="badge <?php echo $m['tersedia'] ? 'badge-active' : 'badge-inactive'; ?>">
                                <?php echo $m['tersedia'] ? 'Tersedia' : 'Habis'; ?>
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button class="btn btn-outline btn-sm btn-edit"
                                    data-id="<?php echo $m['id']; ?>"
                                    data-nama="<?php echo htmlspecialchars($m['nama_menu'], ENT_QUOTES); ?>"
                                    data-harga="<?php echo $m['harga']; ?>"
                                    data-deskripsi="<?php echo htmlspecialchars($m['deskripsi'], ENT_QUOTES); ?>"
                                    data-kategori="<?php echo $m['id_kategori']; ?>"
                                    data-tersedia="<?php echo $m['tersedia']; ?>"
                                    data-gambar="<?php echo $has_img ? htmlspecialchars($m['gambar']) : ''; ?>">
                                    ✏ Edit
                                </button>
                                <a href="proses/hapus_menu.php?id=<?php echo $m['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   data-confirm="Hapus menu '<?php echo htmlspecialchars($m['nama_menu'], ENT_QUOTES); ?>'?">
                                   🗑 Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="6">
                        <div class="empty-state"><span class="icon">🍽</span><p>Belum ada menu. Tambahkan menu baru.</p></div>
                    </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL TAMBAH / EDIT MENU ===== -->
<div class="modal-overlay" id="menuModal">
    <div class="modal" style="max-width:600px;max-height:90vh;overflow-y:auto;">
        <div class="modal-header">
            <h3 id="modalTitle">Tambah Menu Baru</h3>
            <button class="modal-close" id="closeModal">×</button>
        </div>

        <form action="proses/tambah_menu.php" method="POST" enctype="multipart/form-data" id="menuForm">
            <input type="hidden" name="action" id="formAction" value="tambah">
            <input type="hidden" name="id" id="modal_id" value="">

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Menu *</label>
                    <input type="text" name="nama_menu" id="modal_nama" class="form-control" placeholder="Contoh: Cappuccino" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp) *</label>
                    <input type="number" name="harga" id="modal_harga" class="form-control" placeholder="45000" min="1000" step="500" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="id_kategori" id="modal_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kat_modal = db_query($conn, "SELECT * FROM kategori_menu ORDER BY id");
                        while ($k = mysqli_fetch_assoc($kat_modal)):
                        ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="tersedia" id="modal_tersedia" class="form-control">
                        <option value="1">✅ Tersedia</option>
                        <option value="0">❌ Habis / Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" id="modal_deskripsi" class="form-control" rows="3"
                    placeholder="Deskripsi singkat menu, bahan-bahan, atau keunikannya..."></textarea>
            </div>

            <!-- UPLOAD ZONA -->
            <div class="form-group">
                <label>Foto Menu</label>

                <!-- Preview gambar yang sudah ada / baru dipilih -->
                <div id="imgPreviewBox">
                    <img id="imgPreviewTag" src="" alt="Preview">
                    <div class="no-img" id="noImgPlaceholder">
                        <span>🖼</span>
                        <p>Belum ada gambar dipilih</p>
                    </div>
                </div>

                <!-- Zona drag & drop upload -->
                <div class="upload-zone" id="uploadZone">
                    <input type="file" name="gambar" id="modal_gambar" accept="image/jpeg,image/png,image/webp,image/gif">
                    <span class="upload-icon">📷</span>
                    <p><strong>Klik untuk pilih gambar</strong> atau drag & drop ke sini</p>
                    <p style="margin-top:4px;font-size:0.75rem;">Format: JPG, PNG, WEBP · Maks. 2MB</p>
                </div>

                <div id="selectedFileName" style="font-size:0.8rem;color:var(--gold);margin-top:6px;display:none;">
                    📎 <span id="fileNameText"></span>
                    <button type="button" id="clearFile" style="background:none;border:none;color:#c0392b;cursor:pointer;margin-left:6px;">✕ Hapus</button>
                </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;padding-top:16px;border-top:1px solid var(--border);">
                <button type="button" class="btn btn-outline" onclick="closeMenuModal()">Batal</button>
                <button type="submit" class="btn btn-gold" id="btnSimpan">💾 Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<footer class="admin-footer">
    &copy; <?php echo date('Y'); ?> <strong>Cafe Lumiere</strong> — Admin Panel. Semua hak cipta dilindungi.
</footer>
<script src="../assets/js/admin.js"></script>
<script>
// ===== MODAL LOGIC =====
const modal       = document.getElementById('menuModal');
const modalTitle  = document.getElementById('modalTitle');
const formAction  = document.getElementById('formAction');
const modal_id    = document.getElementById('modal_id');
const modal_nama  = document.getElementById('modal_nama');
const modal_harga = document.getElementById('modal_harga');
const modal_kat   = document.getElementById('modal_kategori');
const modal_desc  = document.getElementById('modal_deskripsi');
const modal_ters  = document.getElementById('modal_tersedia');
const previewBox  = document.getElementById('imgPreviewBox');
const previewTag  = document.getElementById('imgPreviewTag');
const noImgPH     = document.getElementById('noImgPlaceholder');
const fileInput   = document.getElementById('modal_gambar');
const fileNameBox = document.getElementById('selectedFileName');
const fileNameTxt = document.getElementById('fileNameText');

function openMenuModal(data = {}) {
    document.getElementById('menuForm').reset();
    resetImgPreview();

    if (data.id) {
        modalTitle.textContent  = 'Edit Menu';
        formAction.value        = 'edit';
        modal_id.value          = data.id;
        modal_nama.value        = data.nama;
        modal_harga.value       = data.harga;
        modal_kat.value         = data.kategori;
        modal_desc.value        = data.deskripsi;
        modal_ters.value        = data.tersedia;

        // Tampilkan gambar yang sudah ada
        if (data.gambar) {
            showPreview('../assets/img/menu/' + data.gambar);
        }
    } else {
        modalTitle.textContent = 'Tambah Menu Baru';
        formAction.value       = 'tambah';
        modal_id.value         = '';
    }
    modal.classList.add('active');
}

function closeMenuModal() {
    modal.classList.remove('active');
    document.getElementById('menuForm').reset();
    resetImgPreview();
}

function showPreview(src) {
    previewBox.style.display = 'block';
    previewTag.src  = src;
    previewTag.style.display = 'block';
    noImgPH.style.display = 'none';
}

function resetImgPreview() {
    previewBox.style.display = 'none';
    previewTag.src = '';
    previewTag.style.display = 'none';
    noImgPH.style.display = 'flex';
    fileNameBox.style.display = 'none';
    fileNameTxt.textContent = '';
}

// Tombol Tambah
document.getElementById('btnTambah').addEventListener('click', () => openMenuModal());

// Tombol Edit
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function() {
        openMenuModal({
            id:        this.dataset.id,
            nama:      this.dataset.nama,
            harga:     this.dataset.harga,
            kategori:  this.dataset.kategori,
            deskripsi: this.dataset.deskripsi,
            tersedia:  this.dataset.tersedia,
            gambar:    this.dataset.gambar
        });
    });
});

// Tombol close modal
document.getElementById('closeModal').addEventListener('click', closeMenuModal);
modal.addEventListener('click', e => { if (e.target === modal) closeMenuModal(); });

// ===== UPLOAD PREVIEW =====
fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) { resetImgPreview(); return; }

    // Validasi ukuran di sisi client
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran gambar terlalu besar! Maksimal 2MB.');
        this.value = '';
        resetImgPreview();
        return;
    }

    const reader = new FileReader();
    reader.onload = e => {
        showPreview(e.target.result);
        fileNameTxt.textContent = file.name;
        fileNameBox.style.display = 'block';
    };
    reader.readAsDataURL(file);
});

// Hapus file yang dipilih
document.getElementById('clearFile').addEventListener('click', function() {
    fileInput.value = '';
    resetImgPreview();
    // Jika mode edit, kembalikan gambar lama dari data attribute
    const editBtn = document.querySelector('.btn-edit[data-id="' + modal_id.value + '"]');
    if (editBtn && editBtn.dataset.gambar) {
        showPreview('../assets/img/menu/' + editBtn.dataset.gambar);
    }
});

// Drag & Drop
const uploadZone = document.getElementById('uploadZone');
['dragenter','dragover'].forEach(ev => {
    uploadZone.addEventListener(ev, e => { e.preventDefault(); uploadZone.classList.add('dragover'); });
});
['dragleave','drop'].forEach(ev => {
    uploadZone.addEventListener(ev, e => { e.preventDefault(); uploadZone.classList.remove('dragover'); });
});
uploadZone.addEventListener('drop', function(e) {
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
        fileInput.dispatchEvent(new Event('change'));
    }
});

// Filter kategori di tabel
function filterKategori(val) {
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = (!val || row.dataset.status === val) ? '' : 'none';
    });
}

// Konfirmasi hapus
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
});

// Search realtime
document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
</body>
</html>
