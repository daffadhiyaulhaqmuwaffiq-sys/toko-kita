-- Database TokoKita
-- Jalankan file ini melalui phpMyAdmin atau MySQL CLI sebelum menjalankan aplikasi.

CREATE DATABASE IF NOT EXISTS toko_ecommerce
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE toko_ecommerce;

CREATE TABLE IF NOT EXISTS transaksi (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(40) NOT NULL,
    nama_pembeli VARCHAR(120) NOT NULL,
    telepon VARCHAR(25) NOT NULL,
    alamat VARCHAR(1000) NOT NULL,
    total DECIMAL(15,2) NOT NULL DEFAULT 0,
    metode_bayar VARCHAR(20) DEFAULT NULL,
    status ENUM('menunggu','dikonfirmasi','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
    status_pembayaran ENUM('belum_bayar','lunas','cod') NOT NULL DEFAULT 'belum_bayar',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_transaksi_order_id (order_id),
    KEY idx_transaksi_status (status),
    KEY idx_transaksi_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS transaksi_item (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    transaksi_id BIGINT UNSIGNED NOT NULL,
    produk_id VARCHAR(50) NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    qty INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_item_transaksi_id (transaksi_id),
    CONSTRAINT fk_item_transaksi
      FOREIGN KEY (transaksi_id) REFERENCES transaksi(id)
      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
