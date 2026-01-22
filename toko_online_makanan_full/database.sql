-- Buat database (samakan dengan yang ada di config.php)
CREATE DATABASE IF NOT EXISTS toko_online_makanan_full;
USE toko_online_makanan_full;

-- =========================
-- TABEL USERS (LOGIN & ROLE)
-- =========================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) DEFAULT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

-- Contoh data user (password plain text agar cocok dengan model User.php sekarang)
INSERT INTO users (username, password, role) VALUES
('admin', '123456', 'admin'),
('user1', '123456', 'user');

-- =========================
-- TABEL PRODUK
-- =========================
DROP TABLE IF EXISTS produk;
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

-- Contoh data awal produk
INSERT INTO produk (nama_produk, harga, stok) VALUES
('Nasi Goreng', 15000, 20),
('Mie Ayam',    12000, 30),
('Bakso',       13000, 25),
('Sate Ayam',   18000, 15),
('Ayam Geprek', 16000, 18),
('Es Teh Manis', 5000, 40),
('Jus Alpukat', 12000, 22),
('Es Jeruk',     7000, 35);

-- =========================
-- (OPSIONAL) TABEL TRANSAKSI
-- =========================
DROP TABLE IF EXISTS transaksi;
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    qty INT NOT NULL,
    total INT NOT NULL,
    status ENUM('diproses','dikirim','selesai') NOT NULL DEFAULT 'diproses',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transaksi_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_transaksi_produk FOREIGN KEY (produk_id) REFERENCES produk(id)
);
