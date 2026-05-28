# ☕ Cafe Lumiere — Web Management System

Sistem web manajemen kafe dengan dua sisi: **Customer** dan **Admin**, dibangun dengan PHP, HTML, CSS, dan JavaScript.

---

## 📁 Struktur Folder Lengkap

```
cafe-lumiere/
├── index.php                      ← Redirect ke customer/index.php
├── README.md                      ← Panduan ini
│
├── config/
│   └── database.php               ← Konfigurasi koneksi MySQL
│
├── database/
│   └── cafe_lumiere.sql           ← File SQL (import ke phpMyAdmin)
│
├── customer/                      ← Halaman untuk Pelanggan
│   ├── index.php                  ← Beranda
│   ├── reservasi.php              ← Form reservasi + cek status
│   ├── menu.php                   ← Buku menu + filter kategori
│   ├── pembayaran.php             ← Keranjang + checkout
│   ├── lokasi.php                 ← Peta & info lokasi
│   └── proses/
│       ├── simpan_reservasi.php   ← Proses simpan reservasi
│       ├── tambah_keranjang.php   ← AJAX: tambah item ke cart
│       ├── update_keranjang.php   ← AJAX: +/- qty, hapus item
│       ├── hapus_keranjang.php    ← Hapus item dari cart
│       └── checkout.php          ← Proses checkout & simpan pesanan
│
├── admin/                         ← Panel untuk Admin
│   ├── login.php                  ← Login admin
│   ├── _auth.php                  ← Helper cek sesi login
│   ├── index.php                  ← Dashboard statistik
│   ├── reservasi.php              ← Kelola reservasi
│   ├── menu.php                   ← Kelola menu (CRUD)
│   ├── pembayaran.php             ← Rekap pembayaran
│   ├── lokasi.php                 ← Info lokasi
│   ├── detail_pesanan.php         ← Detail per pesanan
│   └── proses/
│       ├── logout.php             ← Logout admin
│       ├── hapus_reservasi.php    ← Hapus reservasi
│       ├── batal_reservasi.php    ← Konfirmasi / batalkan reservasi
│       ├── tambah_menu.php        ← Tambah & edit menu
│       ├── hapus_menu.php         ← Hapus menu
│       └── update_status_bayar.php← Update status pembayaran
│
└── assets/
    ├── css/
    │   ├── customer.css           ← Styling halaman customer
    │   └── admin.css              ← Styling panel admin
    ├── js/
    │   ├── customer.js            ← Script interaktif customer
    │   └── admin.js               ← Script panel admin
    └── img/
        └── menu/                  ← Upload foto menu di sini
```

---

## 🚀 Cara Instalasi

### Prasyarat
- XAMPP / WAMP / Laragon (PHP 7.4+ dan MySQL 5.7+)
- Browser modern

### Langkah-langkah

**1. Letakkan folder proyek**
```
Salin folder cafe-lumiere ke:
C:/xampp/htdocs/cafe-lumiere   (Windows)
/var/www/html/cafe-lumiere     (Linux)
```

**2. Import Database**
- Buka phpMyAdmin: http://localhost/phpmyadmin
- Klik **New** → buat database bernama `cafe_lumiere`
- Klik tab **Import** → pilih file `database/cafe_lumiere.sql`
- Klik **Go**

**3. Konfigurasi Database**
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // username MySQL Anda
define('DB_PASS', '');          // password MySQL Anda (kosong di XAMPP default)
define('DB_NAME', 'cafe_lumiere');
define('BASE_URL', 'http://localhost/cafe-lumiere/');
```

**4. Set Password Admin**
Jalankan script ini SATU KALI di browser atau CLI untuk set password:
```
http://localhost/cafe-lumiere/setup_password.php
```
ATAU jalankan query ini di phpMyAdmin:
```sql
UPDATE admin SET password = '$2y$10$...' WHERE username = 'admin';
-- Ganti '...' dengan hasil password_hash('admin123', PASSWORD_DEFAULT)
```

**5. Akses Website**
- Customer: http://localhost/cafe-lumiere/
- Admin: http://localhost/cafe-lumiere/admin/login.php

---

## 🔐 Login Default Admin

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `password` |

> ⚠️ **Segera ganti password setelah login pertama!**

---

## ✨ Fitur Lengkap

### Sisi Customer
| Fitur | Deskripsi |
|-------|-----------|
| Beranda | Hero section, menu unggulan, CTA reservasi |
| Buku Menu | Filter per kategori, tambah ke keranjang |
| Keranjang | Sidebar geser, +/- qty, hapus item (AJAX) |
| Pembayaran | Checkout form, pilih metode bayar, ringkasan pesanan |
| Reservasi | Form reservasi, cek status by kode |
| Lokasi | Google Maps embed, info jam & kontak |

### Sisi Admin
| Fitur | Deskripsi |
|-------|-----------|
| Dashboard | Statistik hari ini: menu, reservasi, pesanan, pendapatan |
| Kelola Reservasi | Konfirmasi, batalkan, hapus reservasi + filter status |
| Kelola Menu | Tambah, edit, hapus menu + upload foto |
| Pembayaran | Rekap semua pesanan, update status lunas/gagal |
| Detail Pesanan | Lihat item detail per pesanan |
| Lokasi | Info & peta lokasi cafe |

---

## 🗃️ Struktur Database

| Tabel | Deskripsi |
|-------|-----------|
| `admin` | Data akun admin |
| `kategori_menu` | Kategori menu (Minuman Panas, Dingin, dll) |
| `menu` | Data menu lengkap |
| `reservasi` | Data reservasi pelanggan |
| `pesanan` | Header pesanan (order) |
| `detail_pesanan` | Item detail per pesanan |

---

## 🛠️ Troubleshooting

**Error koneksi database:**
- Pastikan XAMPP MySQL service berjalan
- Cek username/password di `config/database.php`
- Pastikan database `cafe_lumiere` sudah diimport

**Password admin tidak bisa login:**
- Jalankan query: `UPDATE admin SET password='$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username='admin';`
- Password dari hash di atas adalah: `password`

**Cart tidak update:**
- Pastikan JavaScript aktif di browser
- Cek path URL di `customer.js` (baris fetch URL)

**Upload gambar gagal:**
- Pastikan folder `assets/img/menu/` ada dan writable (chmod 755)

---

## 📞 Info Cafe

- **Nama:** Cafe Lumiere
- **Alamat:** Jl. Lumiere No. 88, Jakarta Pusat
- **Telepon:** (021) 5555-8888
- **WhatsApp:** 0812-3456-7890
- **Email:** hello@cafelumiere.id
- **Jam Buka:** Senin–Jumat 08.00–22.00 | Sabtu–Minggu 08.00–23.00

---

## 📷 Panduan Upload Gambar Menu

### Cara Upload Gambar
1. Login ke **Panel Admin** → klik **Kelola Menu**
2. Klik tombol **+ Tambah Menu** atau **✏ Edit** pada menu yang ada
3. Di bagian **Foto Menu**, klik zona upload atau **drag & drop** gambar
4. Klik **Simpan Menu**

### Format yang Didukung
- JPG / JPEG
- PNG
- WEBP
- GIF
- Maksimal ukuran: **2MB**

### Jika Upload Gambar Gagal
Buka: `http://localhost/cafe-lumiere/admin/cek_upload.php`

Halaman ini akan mendiagnosis masalah dan memberi solusinya.

**Solusi umum (XAMPP Windows):**
```
1. Klik kanan folder cafe-lumiere/assets/img/menu/
2. Properties → Security → Edit
3. Pilih user IUSR atau Everyone → centang Full Control
4. Apply → OK
```

**Solusi (Linux/Mac):**
```bash
chmod 755 assets/img/menu/
# atau
chmod 777 assets/img/menu/  # jika 755 masih gagal
```

**Solusi jika php.ini perlu dikonfigurasi:**
Di XAMPP, buka `php.ini` dan pastikan:
```ini
file_uploads = On
upload_max_filesize = 10M
post_max_size = 12M
```
