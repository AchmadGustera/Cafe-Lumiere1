// ============================================
// assets/js/admin.js
// Cafe Lumiere - Admin Panel JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ===== KONFIRMASI HAPUS / BATALKAN =====
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            const msg = this.dataset.confirm || 'Apakah Anda yakin?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ===== MODAL TAMBAH/EDIT MENU =====
    const modalOverlay = document.getElementById('menuModal');
    const openModalBtns = document.querySelectorAll('[data-modal="open"]');
    const closeModalBtn = document.getElementById('closeModal');

    if (modalOverlay) {
        openModalBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                // Isi form jika edit
                if (this.dataset.action === 'edit') {
                    document.getElementById('modal_id').value = this.dataset.id || '';
                    document.getElementById('modal_nama').value = this.dataset.nama || '';
                    document.getElementById('modal_harga').value = this.dataset.harga || '';
                    document.getElementById('modal_deskripsi').value = this.dataset.deskripsi || '';
                    document.getElementById('modal_kategori').value = this.dataset.kategori || '';
                    document.getElementById('modal_tersedia').value = this.dataset.tersedia || '1';
                    document.getElementById('modalTitle').textContent = 'Edit Menu';
                    document.getElementById('formAction').value = 'edit';
                } else {
                    // Reset form untuk tambah
                    document.getElementById('menuForm').reset();
                    document.getElementById('modal_id').value = '';
                    document.getElementById('modalTitle').textContent = 'Tambah Menu Baru';
                    document.getElementById('formAction').value = 'tambah';
                }
                modalOverlay.classList.add('active');
            });
        });

        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', () => modalOverlay.classList.remove('active'));
        }
        modalOverlay.addEventListener('click', function (e) {
            if (e.target === this) this.classList.remove('active');
        });
    }

    // ===== PREVIEW GAMBAR MENU =====
    const imgInput = document.getElementById('modal_gambar');
    if (imgInput) {
        imgInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    let preview = document.getElementById('imgPreview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.id = 'imgPreview';
                        preview.style.cssText = 'width:100%;height:120px;object-fit:cover;border-radius:8px;margin-top:8px;';
                        imgInput.parentNode.appendChild(preview);
                    }
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // ===== SEARCH FILTER TABLE =====
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // ===== FILTER STATUS =====
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function () {
            const status = this.value;
            document.querySelectorAll('tbody tr').forEach(row => {
                if (!status || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // ===== AUTO DISMISS ALERT =====
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ===== AKTIF SIDEBAR LINK =====
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        if (currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // ===== TOGGLE SIDEBAR MOBILE =====
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    // ===== VALIDASI FORM MENU =====
    const menuForm = document.getElementById('menuForm');
    if (menuForm) {
        menuForm.addEventListener('submit', function (e) {
            const harga = parseFloat(document.getElementById('modal_harga').value);
            if (harga <= 0 || isNaN(harga)) {
                e.preventDefault();
                alert('Harga menu harus lebih dari 0');
                return;
            }
            const nama = document.getElementById('modal_nama').value.trim();
            if (nama.length < 3) {
                e.preventDefault();
                alert('Nama menu minimal 3 karakter');
                return;
            }
        });
    }

    // ===== FORMAT ANGKA KE RUPIAH (LIVE) =====
    document.querySelectorAll('.rupiah-format').forEach(el => {
        el.addEventListener('blur', function () {
            const val = parseFloat(this.value.replace(/\D/g, ''));
            if (!isNaN(val)) this.value = val;
        });
    });
});
