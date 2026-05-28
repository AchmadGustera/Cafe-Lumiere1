// ============================================
// assets/js/customer.js
// Cafe Lumiere - Customer Side JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ===== CART SIDEBAR =====
    const cartBtn = document.getElementById('cartBtn');
    const cartOverlay = document.getElementById('cartOverlay');
    const cartSidebar = document.getElementById('cartSidebar');
    const cartClose = document.getElementById('cartClose');

    function openCart() {
        if (cartOverlay) cartOverlay.classList.add('active');
        if (cartSidebar) cartSidebar.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        if (cartOverlay) cartOverlay.classList.remove('active');
        if (cartSidebar) cartSidebar.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (cartBtn) cartBtn.addEventListener('click', openCart);
    if (cartClose) cartClose.addEventListener('click', closeCart);
    if (cartOverlay) cartOverlay.addEventListener('click', closeCart);

    // ===== TOAST NOTIFIKASI =====
    window.showToast = function (message, type = 'success') {
        let toast = document.getElementById('toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'toast';
            toast.className = 'toast';
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.className = 'toast show';
        if (type === 'error') toast.style.borderLeftColor = '#e74c3c';
        else toast.style.borderLeftColor = '#C9A84C';

        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    };

    // ===== TAMBAH KE KERANJANG (AJAX) =====
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const menuId = this.dataset.id;
            const menuName = this.dataset.name;

            fetch('../customer/proses/tambah_keranjang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_menu=${menuId}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateCartBadge(data.total_items);
                    showToast(`${menuName} ditambahkan ke keranjang ✓`);
                    refreshCartItems();
                } else {
                    showToast(data.message || 'Gagal menambahkan item', 'error');
                }
            })
            .catch(() => showToast('Terjadi kesalahan. Coba lagi.', 'error'));
        });
    });

    // ===== UPDATE BADGE CART =====
    function updateCartBadge(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    // ===== REFRESH ISI CART =====
    function refreshCartItems() {
        const cartItemsEl = document.getElementById('cartItems');
        const cartTotalEl = document.getElementById('cartTotal');
        if (!cartItemsEl) return;

        fetch('../customer/proses/update_keranjang.php?action=get')
        .then(res => res.json())
        .then(data => {
            if (data.items && data.items.length > 0) {
                let html = '';
                data.items.forEach(item => {
                    html += `
                    <div class="cart-item" data-id="${item.id_menu}">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.nama_menu}</div>
                            <div class="cart-item-price">Rp ${Number(item.harga).toLocaleString('id-ID')}</div>
                            <div class="qty-control">
                                <button class="qty-btn qty-minus" data-id="${item.id_menu}">−</button>
                                <span class="qty-num">${item.jumlah}</span>
                                <button class="qty-btn qty-plus" data-id="${item.id_menu}">+</button>
                            </div>
                        </div>
                        <button class="cart-del" data-id="${item.id_menu}" title="Hapus">🗑</button>
                    </div>`;
                });
                cartItemsEl.innerHTML = html;
                if (cartTotalEl) cartTotalEl.textContent = 'Rp ' + Number(data.total).toLocaleString('id-ID');
                updateCartBadge(data.total_items);

                // Re-bind qty buttons
                bindQtyButtons();
            } else {
                cartItemsEl.innerHTML = '<div class="empty-state"><span class="icon">🛒</span><p>Keranjang masih kosong</p></div>';
                if (cartTotalEl) cartTotalEl.textContent = 'Rp 0';
                updateCartBadge(0);
            }
        });
    }

    // ===== QTY PLUS/MINUS & DELETE =====
    function bindQtyButtons() {
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', function () {
                updateItem(this.dataset.id, 'plus');
            });
        });
        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', function () {
                updateItem(this.dataset.id, 'minus');
            });
        });
        document.querySelectorAll('.cart-del').forEach(btn => {
            btn.addEventListener('click', function () {
                updateItem(this.dataset.id, 'delete');
            });
        });
    }

    function updateItem(id, action) {
        fetch('../customer/proses/update_keranjang.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id_menu=${id}&action=${action}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                refreshCartItems();
            }
        });
    }

    // Initial bind
    bindQtyButtons();
    refreshCartItems();

    // ===== FILTER MENU (KATEGORI) =====
    const filterBtns = document.querySelectorAll('.filter-btn');
    const menuCards = document.querySelectorAll('.menu-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const category = this.dataset.category;
            menuCards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = '';
                    card.style.animation = 'fadeIn 0.3s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ===== PAYMENT METHOD SELECTION =====
    document.querySelectorAll('.pay-method').forEach(method => {
        method.addEventListener('click', function () {
            document.querySelectorAll('.pay-method').forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            const input = document.getElementById('metode_pembayaran');
            if (input) input.value = this.dataset.value;
        });
    });

    // ===== SMOOTH SCROLL NAVBAR =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== NAVBAR SCROLL EFFECT =====
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 24px rgba(0,0,0,0.3)';
            } else {
                navbar.style.boxShadow = 'none';
            }
        });
    }

    // ===== VALIDASI FORM RESERVASI =====
    const reservasiForm = document.getElementById('reservasiForm');
    if (reservasiForm) {
        reservasiForm.addEventListener('submit', function (e) {
            const tanggal = document.getElementById('tanggal_reservasi').value;
            const today = new Date().toISOString().split('T')[0];
            if (tanggal < today) {
                e.preventDefault();
                showToast('Tanggal reservasi tidak boleh di masa lalu!', 'error');
                return;
            }

            const tamu = parseInt(document.getElementById('jumlah_tamu').value);
            if (tamu < 1 || tamu > 20) {
                e.preventDefault();
                showToast('Jumlah tamu harus antara 1-20 orang', 'error');
                return;
            }
        });
    }

    // ===== AUTO DISMISS ALERT =====
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Inject CSS keyframe untuk animasi fade
    const style = document.createElement('style');
    style.textContent = '@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }';
    document.head.appendChild(style);
});
