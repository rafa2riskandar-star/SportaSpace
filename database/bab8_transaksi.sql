-- Migrasi Tugas Bab 8 - SportaSpace
-- Jalankan melalui phpMyAdmin setelah database db_sportaspace Bab 7 tersedia.
USE db_sportaspace;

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
