# SportaSpace — Bab PHP

Jalankan lewat Laragon: taruh folder ini di `C:\laragon\www\SportaSpace_PHP`, lalu buka
`http://localhost/SportaSpace_PHP/index.php`. (Atau: `php -S localhost:8000` di folder ini.)

## 1. Penerapan PHP
- Semua `.html` → `.php`.
- `includes/header.php` & `footer.php` dipakai bersama (tidak ada lagi header/footer yang disalin-tempel).
- `includes/data.php` — data lapangan berupa array; kartu di `index.php` & `katalog.php` dirender dengan `foreach`.
- `detail.php` membaca `data/jadwal.json` dengan `json_decode`; harga memakai `rupiah()`.

## 2. Session & Cookie
- `daftar.php` / `masuk.php`: validasi if-else, lalu nama disimpan di `$_SESSION['user']`.
- Nama tampil di header semua halaman ("Halo, …"), banner beranda, dan catatan di pembayaran.
- Centang **Ingat Saya** → nama disimpan di cookie `sportaspace_nama` selama 7 hari.
- Tombol **Keluar** (header & sidebar admin) → `logout.php` menghapus session + cookie.
- Kata sandi tidak pernah disimpan. Belum ada database, jadi login hanya memeriksa format.

## 3. Form Pemesanan (`pemesanan.php`)
- Semua field wajib diisi; jumlah (jam) dan harga tidak boleh negatif atau nol (if / elseif).
- `hitungTotal($harga, $jumlah)` di `includes/functions.php`: diskon 10% jika subtotal > Rp 100.000.
- Hasil tampil dalam tabel.
