-- ============================================
-- DATABASE: Transaksi Pelanggan
-- ============================================

CREATE DATABASE IF NOT EXISTS transaksi_pelanggan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE transaksi_pelanggan;

-- Tabel Users (Login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    role ENUM('admin','kasir') DEFAULT 'kasir',
    aktif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pelanggan VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(100),
    telepon VARCHAR(20),
    alamat TEXT,
    kota VARCHAR(80),
    jenis ENUM('reguler','premium','vip') DEFAULT 'reguler',
    total_belanja DECIMAL(15,2) DEFAULT 0,
    poin INT DEFAULT 0,
    aktif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Produk
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) UNIQUE NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT DEFAULT 0,
    satuan VARCHAR(20) DEFAULT 'pcs',
    diskon_persen DECIMAL(5,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Transaksi Pelanggan
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_faktur VARCHAR(30) UNIQUE NOT NULL,
    pelanggan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    subtotal DECIMAL(15,2) DEFAULT 0,
    diskon_amount DECIMAL(15,2) DEFAULT 0,
    pajak_amount DECIMAL(15,2) DEFAULT 0,
    total_bayar DECIMAL(15,2) DEFAULT 0,
    metode_bayar ENUM('tunai','transfer','kartu_kredit','dompet_digital') DEFAULT 'tunai',
    catatan TEXT,
    status ENUM('draft','lunas','piutang','batal') DEFAULT 'lunas',
    poin_didapat INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE RESTRICT
);

-- Tabel Detail Transaksi
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    harga_satuan DECIMAL(15,2) NOT NULL,
    diskon_persen DECIMAL(5,2) DEFAULT 0,
    subtotal DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE RESTRICT
);

-- ============================================
-- SEED DATA
-- ============================================

-- User default: username "admin" password "admin123"
-- User default: username "kasir" password "kasir123"
INSERT INTO users (username, password, nama, role) VALUES
('admin', '$2y$10$GqASrNpG0J2Thv7kc0.yeewzVf6ranz1LfwtMHOBsOOo3gTtBdsKO', 'Administrator', 'admin'),
('kasir', '$2y$10$v2WRDkpKGZ72sErqrXlqq.d9ct67ggXMN9GyC3mLHIvUawWXNllgy', 'Kasir Toko', 'kasir');

INSERT INTO pelanggan (kode_pelanggan, nama, email, telepon, alamat, kota, jenis, total_belanja, poin) VALUES
('PLG001', 'Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 1', 'Jakarta', 'vip', 15000000, 1500),
('PLG002', 'Siti Rahayu', 'siti@email.com', '082345678901', 'Jl. Sudirman No. 5', 'Bandung', 'premium', 8500000, 850),
('PLG003', 'Ahmad Fauzi', 'ahmad@email.com', '083456789012', 'Jl. Gatot Subroto No. 10', 'Surabaya', 'reguler', 3200000, 320),
('PLG004', 'Dewi Lestari', 'dewi@email.com', '084567890123', 'Jl. Diponegoro No. 15', 'Yogyakarta', 'premium', 6750000, 675),
('PLG005', 'Rudi Hartono', 'rudi@email.com', '085678901234', 'Jl. Ahmad Yani No. 20', 'Semarang', 'reguler', 1800000, 180),
('PLG006', 'Maya Indah', 'maya@email.com', '086789012345', 'Jl. Imam Bonjol No. 3', 'Medan', 'reguler', 950000, 95),
('PLG007', 'Eko Prasetyo', 'eko@email.com', '087890123456', 'Jl. Pahlawan No. 8', 'Makassar', 'premium', 5200000, 520);

INSERT INTO produk (kode_produk, nama_produk, harga, stok, satuan, diskon_persen) VALUES
('PRD001', 'Laptop Gaming ROG', 15000000, 5, 'unit', 5),
('PRD002', 'Smartphone Samsung A54', 4500000, 20, 'unit', 0),
('PRD003', 'Headphone Sony WH-1000XM5', 4200000, 15, 'unit', 10),
('PRD004', 'Mouse Gaming Razer', 850000, 30, 'unit', 0),
('PRD005', 'Keyboard Mechanical Corsair', 1200000, 25, 'unit', 0),
('PRD006', 'Monitor LG 27 inch', 3500000, 10, 'unit', 5),
('PRD007', 'SSD 1TB Samsung', 1100000, 40, 'unit', 0),
('PRD008', 'Webcam Logitech C920', 750000, 20, 'unit', 0),
('PRD009', 'Printer Canon PIXMA', 1350000, 12, 'unit', 0),
('PRD010', 'Speaker Bluetooth JBL', 950000, 35, 'unit', 0);

INSERT INTO transaksi (nomor_faktur, pelanggan_id, tanggal, subtotal, diskon_amount, pajak_amount, total_bayar, metode_bayar, status, poin_didapat) VALUES
('INV-20240101-001', 1, '2024-01-01', 19200000, 960000, 1881600, 20121600, 'transfer', 'lunas', 201),
('INV-20240102-001', 2, '2024-01-02', 4500000, 0, 495000, 4995000, 'kartu_kredit', 'lunas', 49),
('INV-20240103-001', 3, '2024-01-03', 5300000, 0, 583000, 5883000, 'tunai', 'lunas', 58),
('INV-20240104-001', 4, '2024-01-04', 3500000, 175000, 357500, 3682500, 'dompet_digital', 'lunas', 36),
('INV-20240105-001', 5, '2024-01-05', 1700000, 0, 187000, 1887000, 'tunai', 'piutang', 0);

INSERT INTO detail_transaksi (transaksi_id, produk_id, jumlah, harga_satuan, diskon_persen, subtotal) VALUES
(1, 1, 1, 15000000, 5, 14250000),
(1, 4, 1, 850000, 0, 850000),
(1, 5, 1, 1200000, 0, 1200000),
(1, 8, 1, 750000, 0, 750000),
(2, 2, 1, 4500000, 0, 4500000),
(3, 3, 1, 4200000, 10, 3780000),
(3, 7, 1, 1100000, 0, 1100000),
(4, 6, 1, 3500000, 5, 3325000),
(5, 9, 1, 1350000, 0, 1350000),
(5, 10, 1, 950000, 0, 950000);
