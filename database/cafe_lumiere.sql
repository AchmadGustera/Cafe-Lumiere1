-- ============================================
-- DATABASE: cafe_lumiere
-- Cafe Lumiere Web Management System v2.0
-- ============================================

CREATE DATABASE IF NOT EXISTS cafe_lumiere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafe_lumiere;

-- -----------------------------------------------
-- TABLE: admin
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Password: CafeLumiere1
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$8K1p/a0dclxG4L4dH1Yp8.QIk6LJcCXyRzxBkQJvXhVrXGq7QYIeS', 'Admin Cafe Lumiere')
ON DUPLICATE KEY UPDATE password='$2y$10$8K1p/a0dclxG4L4dH1Yp8.QIk6LJcCXyRzxBkQJvXhVrXGq7QYIeS';

-- -----------------------------------------------
-- TABLE: kategori_menu
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS kategori_menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO kategori_menu (id, nama_kategori) VALUES
(1,'Minuman Panas'),(2,'Minuman Dingin'),(3,'Makanan Berat'),(4,'Cemilan'),(5,'Dessert');

-- -----------------------------------------------
-- TABLE: menu
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_menu VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    tersedia TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori_menu(id) ON DELETE CASCADE
);

INSERT IGNORE INTO menu (id, id_kategori, nama_menu, deskripsi, harga) VALUES
(1,1,'Cafe Lumiere Signature Coffee','Espresso premium dengan sentuhan karamel dan susu oat',45000),
(2,1,'Matcha Latte','Matcha Jepang grade A dengan susu segar pilihan',42000),
(3,1,'Americano','Double shot espresso dengan air panas',35000),
(4,2,'Iced Brown Sugar Latte','Espresso, gula aren, susu segar, dan es batu',48000),
(5,2,'Teh Lemon Sparkling','Teh hitam premium dengan lemon segar dan soda',38000),
(6,2,'Mango Smoothie','Mangga segar diblender dengan yogurt dan madu',40000),
(7,3,'Nasi Goreng Truffle','Nasi goreng premium dengan minyak truffle dan telur mata sapi',65000),
(8,3,'Pasta Aglio e Olio','Pasta linguine dengan bawang putih, cabai, dan parsley',58000),
(9,3,'Club Sandwich','Sandwich berlapis dengan ayam panggang, bacon, dan sayuran segar',55000),
(10,4,'Croissant Butter','Croissant renyah dengan mentega premium Prancis',28000),
(11,4,'French Fries Truffle','Kentang goreng dengan saus truffle aioli',35000),
(12,5,'Tiramisu','Dessert Italia klasik dengan mascarpone dan kopi espresso',48000),
(13,5,'Crepe Suzette','Crepe tipis dengan saus jeruk dan mentega karamel',42000);

-- -----------------------------------------------
-- TABLE: reservasi
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_reservasi VARCHAR(20) NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    no_telepon VARCHAR(20) NOT NULL,
    tanggal_reservasi DATE NOT NULL,
    jam_reservasi TIME NOT NULL,
    jumlah_tamu INT NOT NULL,
    catatan TEXT,
    status ENUM('pending','dikonfirmasi','dibatalkan') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- TABLE: pesanan
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pesanan VARCHAR(20) NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    no_telepon VARCHAR(20),
    total_harga DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) DEFAULT 0,
    pajak DECIMAL(12,2) DEFAULT 0,
    metode_pembayaran ENUM('cash','transfer','qris') DEFAULT 'cash',
    status_pembayaran ENUM('menunggu','lunas','gagal','expired') DEFAULT 'menunggu',
    payment_token VARCHAR(255) DEFAULT NULL,
    payment_url VARCHAR(500) DEFAULT NULL,
    payment_expired DATETIME DEFAULT NULL,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- TABLE: detail_pesanan
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_menu INT,
    nama_menu VARCHAR(150) NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    jumlah INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE
);

-- -----------------------------------------------
-- TABLE: payment_log (log semua aktivitas pembayaran)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS payment_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    kode_pesanan VARCHAR(20) NOT NULL,
    metode VARCHAR(50) NOT NULL,
    status_lama VARCHAR(50),
    status_baru VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE
);

-- -----------------------------------------------
-- TABLE: laporan_keuangan (manual entry pengeluaran)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS laporan_keuangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('pemasukan','pengeluaran') NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    keterangan TEXT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal DATE NOT NULL,
    referensi VARCHAR(50) DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data pengeluaran awal
INSERT IGNORE INTO laporan_keuangan (id, jenis, kategori, keterangan, jumlah, tanggal) VALUES
(1,'pengeluaran','Bahan Baku','Pembelian biji kopi Aceh 5kg',450000,'2024-01-01'),
(2,'pengeluaran','Operasional','Tagihan listrik bulan Januari',350000,'2024-01-02'),
(3,'pengeluaran','Gaji','Gaji barista bulan Januari',2500000,'2024-01-31');
