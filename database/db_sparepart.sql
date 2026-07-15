CREATE DATABASE IF NOT EXISTS db_sparepart CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_sparepart;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_order VARCHAR(30) NOT NULL UNIQUE,
    nama_customer VARCHAR(120) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    jenis_sepeda VARCHAR(100) NOT NULL,
    sparepart VARCHAR(150) NOT NULL,
    tanggal_pesan DATE NOT NULL,
    tanggal_estimasi DATE NOT NULL,
    tanggal_barang_datang DATE NULL,
    tanggal_diambil DATE NULL,
    harga_total DECIMAL(12,2) DEFAULT 0,
    total_dibayar DECIMAL(12,2) DEFAULT 0,
    sisa_pembayaran DECIMAL(12,2) DEFAULT 0,
    status_barang VARCHAR(30) DEFAULT 'menunggu',
    status_pembayaran VARCHAR(30) DEFAULT 'belum_bayar',
    catatan TEXT NULL,
    created_by INT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT fk_orders_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    kode_payment VARCHAR(30) NOT NULL UNIQUE,
    tanggal_bayar DATETIME NOT NULL,
    jenis_pembayaran VARCHAR(30) NOT NULL,
    nominal DECIMAL(12,2) NOT NULL,
    metode_pembayaran VARCHAR(30) DEFAULT 'tunai',
    keterangan TEXT NULL,
    created_by INT NULL,
    created_at DATETIME NULL,
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    nama_sparepart VARCHAR(150) NOT NULL,
    no_part VARCHAR(80) NULL,
    jumlah INT NOT NULL DEFAULT 1,
    harga_satuan DECIMAL(12,2) NOT NULL DEFAULT 0,
    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at DATETIME NULL,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_perusahaan VARCHAR(150) NOT NULL,
    alamat TEXT NULL,
    no_hp_perusahaan VARCHAR(20) NULL,
    template_struk TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

INSERT INTO users (id, name, username, password_hash, role, created_at, updated_at) VALUES
(1, 'Administrator', 'admin', '$2y$10$dTvCrl13PmNwuNA4qJj7j.1/yPCgQsuAdiqgr0X8QqFxeNSLLcMSe', 'admin', NOW(), NOW());

INSERT INTO settings (id, nama_perusahaan, alamat, no_hp_perusahaan, created_at, updated_at) VALUES
(1, 'Honda Sparepart Center', 'Jl. Contoh Bengkel No. 10', '6281234567890', NOW(), NOW());

INSERT INTO orders (
    id, kode_order, nama_customer, no_hp, jenis_sepeda, sparepart, tanggal_pesan, tanggal_estimasi,
    tanggal_barang_datang, tanggal_diambil, harga_total, total_dibayar, sisa_pembayaran,
    status_barang, status_pembayaran, catatan, created_by, created_at, updated_at
) VALUES
(1, 'ORD-20260707-001', 'Andi Pratama', '6281234567890', 'Vario 125', 'Kampas Rem Depan', '2026-07-07', '2026-07-28', NULL, NULL, 500000, 150000, 350000, 'menunggu', 'dp', 'Customer minta dikabari jika barang datang lebih cepat.', 1, NOW(), NOW()),
(2, 'ORD-20260610-001', 'Siti Rahma', '6281333344445', 'Beat Street', 'Cover Body Kiri', '2026-06-10', '2026-07-01', NULL, NULL, 750000, 0, 750000, 'menunggu', 'belum_bayar', 'Contoh data terlambat untuk dashboard.', 1, NOW(), NOW()),
(3, 'ORD-20260701-001', 'Budi Santoso', '6281555566667', 'PCX 160', 'Filter Udara', '2026-07-01', '2026-07-22', '2026-07-06', NULL, 180000, 180000, 0, 'tiba', 'lunas', 'Barang sudah tersedia di bengkel.', 1, NOW(), NOW());

INSERT INTO order_items (order_id, nama_sparepart, no_part, jumlah, harga_satuan, subtotal, created_at) VALUES
(1, 'Kampas Rem Depan', 'KMP-RM-DP001', 1, 150000, 150000, NOW()),
(1, 'Oli Mesin', 'OLI-MSN-001', 2, 55000, 110000, NOW()),
(1, 'Filter Udara', 'FIT-UDR-001', 1, 35000, 35000, NOW()),
(1, 'Busi', 'BUSI-NGK-003', 1, 20000, 20000, NOW()),
(1, 'V-Belt', 'VBELT-001', 1, 185000, 185000, NOW()),
(2, 'Cover Body Kiri', 'CVR-BDY-L', 1, 750000, 750000, NOW()),
(3, 'Filter Udara', 'FIT-PCX-160', 1, 180000, 180000, NOW());

INSERT INTO payments (
    order_id, kode_payment, tanggal_bayar, jenis_pembayaran, nominal, metode_pembayaran, keterangan, created_by, created_at
) VALUES
(1, 'PAY-20260707-001', '2026-07-07 10:00:00', 'dp', 150000, 'tunai', 'DP awal', 1, NOW()),
(3, 'PAY-20260701-001', '2026-07-01 11:00:00', 'pelunasan', 180000, 'qris', 'Pembayaran lunas', 1, NOW());
