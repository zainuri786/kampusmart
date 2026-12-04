-- Membuat database jika belum tersedia dengan encoding utf8mb4
CREATE DATABASE IF NOT EXISTS db_kampusmart
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_kampusmart;

-- 1. Tabel users: menyimpan data akun admin dan pelanggan
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'pelanggan') NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB;

-- 2. Tabel categories: menyimpan kategori perlengkapan kuliah
CREATE TABLE IF NOT EXISTS categories (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 3. Tabel products: menyimpan data barang yang dijual
CREATE TABLE IF NOT EXISTS products (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12, 2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_products_kategori
        FOREIGN KEY (id_kategori) REFERENCES categories(id_kategori)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. Tabel orders: menyimpan data utama transaksi pesanan pelanggan
CREATE TABLE IF NOT EXISTS orders (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    tanggal_pesanan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    status VARCHAR(30) NOT NULL DEFAULT 'menunggu',
    CONSTRAINT fk_orders_user
        FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Tabel order_details: menyimpan rincian item produk pada setiap pesanan
CREATE TABLE IF NOT EXISTS order_details (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES orders(id_pesanan)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk
        FOREIGN KEY (id_produk) REFERENCES products(id_produk)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Data awal kategori contoh untuk mempermudah pengujian fitur
INSERT INTO categories (nama_kategori) VALUES
('Alat Tulis'),
('Buku dan Kertas'),
('Perlengkapan Presentasi');