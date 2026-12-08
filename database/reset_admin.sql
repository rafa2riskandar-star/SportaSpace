-- Reset akun administrator SportaSpace
-- Jalankan file ini melalui phpMyAdmin > database db_sportaspace > tab SQL.
-- Setelah reset, login menggunakan:
-- Email    : admin@sportaspace.local
-- Password : Admin123!

USE db_sportaspace;

UPDATE users
SET nama = 'Admin SportaSpace',
    password = '$2y$12$68Dj.SH3zM4uy4hsz5mXQuUGXnsOoTlPa.3v91EopCHEK4TgOXmcO',
    role = 'admin'
WHERE email = 'admin@sportaspace.local';

-- Jika hasil UPDATE menunjukkan 0 baris berubah karena akun belum ada,
-- jalankan query INSERT berikut secara terpisah:
-- INSERT INTO users (nama, email, password, telp, role)
-- VALUES ('Admin SportaSpace', 'admin@sportaspace.local',
-- '$2y$12$68Dj.SH3zM4uy4hsz5mXQuUGXnsOoTlPa.3v91EopCHEK4TgOXmcO',
-- '081234567890', 'admin');
