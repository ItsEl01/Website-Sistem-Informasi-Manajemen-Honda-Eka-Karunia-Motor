USE db_sparepart;

CREATE TABLE IF NOT EXISTS order_items (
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

INSERT INTO order_items (order_id, nama_sparepart, no_part, jumlah, harga_satuan, subtotal, created_at)
SELECT id, sparepart, '', 1, harga_total, harga_total, NOW()
FROM orders
WHERE id NOT IN (SELECT DISTINCT order_id FROM order_items);

UPDATE orders SET status_barang = 'tiba' WHERE status_barang = 'datang';
UPDATE orders SET status_barang = 'selesai' WHERE status_barang = 'diambil';
