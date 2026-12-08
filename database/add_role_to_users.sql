-- Jalankan HANYA jika tabel users belum memiliki kolom role/level/user_role.
ALTER TABLE users
ADD COLUMN role ENUM('user', 'admin') NOT NULL DEFAULT 'user';

-- Setelah akun dibuat melalui halaman Daftar, jadikan akun tersebut admin:
-- UPDATE users SET role = 'admin' WHERE email = 'email-admin@contoh.com';
