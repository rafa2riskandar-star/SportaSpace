-- Database Tugas Praktikum Bab 7 dan Bab 8 - SportaSpace
-- Jalankan/import file ini melalui phpMyAdmin (Laragon).
CREATE DATABASE IF NOT EXISTS db_sportaspace
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_sportaspace;

-- Tabel akun untuk proses registrasi dan login.
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  nama VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  telp VARCHAR(20) NOT NULL,
  role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  remember_token_hash CHAR(64) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_telp (telp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel data master yang dikelola melalui menu Kategori Olahraga.
CREATE TABLE IF NOT EXISTS categories (
  id INT(11) NOT NULL AUTO_INCREMENT,
  nama VARCHAR(60) NOT NULL,
  ikon VARCHAR(20) NOT NULL DEFAULT '🏅',
  deskripsi VARCHAR(255) NOT NULL,
  status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun admin awal untuk membuka dashboard.
-- Email: admin@sportaspace.local | Password: Admin123!
INSERT IGNORE INTO users (nama, email, password, telp, role) VALUES
('Admin SportaSpace', 'admin@sportaspace.local', '$2y$12$68Dj.SH3zM4uy4hsz5mXQuUGXnsOoTlPa.3v91EopCHEK4TgOXmcO', '081234567890', 'admin');

-- Data awal kategori. Bisa ditambah, diedit, dan dihapus dari dashboard.
INSERT IGNORE INTO categories (nama, ikon, deskripsi, status) VALUES
('Futsal', '⚽', 'Lapangan sepak bola mini untuk permainan tim.', 'Aktif'),
('Badminton', '🏸', 'Lapangan bulutangkis untuk permainan tunggal dan ganda.', 'Aktif'),
('Basket', '🏀', 'Lapangan basket indoor maupun outdoor.', 'Aktif'),
('Tenis Lapangan', '🎾', 'Lapangan tenis untuk latihan dan pertandingan.', 'Nonaktif');

-- Tabel transaksi pemesanan untuk Tugas Bab 8 (CRUD II dan Report).
CREATE TABLE IF NOT EXISTS transactions (
  id INT(11) NOT NULL AUTO_INCREMENT,
  nama_pelanggan VARCHAR(100) NOT NULL,
  nomorhp VARCHAR(20) NOT NULL,
  nama_lapangan VARCHAR(100) NOT NULL,
  kategori VARCHAR(60) NOT NULL,
  lokasi VARCHAR(150) NOT NULL,
  tanggal DATE NOT NULL,
  waktu VARCHAR(30) NOT NULL,
  harga INT(11) NOT NULL DEFAULT 0,
  metode_pembayaran VARCHAR(50) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Menunggu Pembayaran',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
