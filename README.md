# SportaSpace — PHP + MySQL

## Fitur yang sudah diaktifkan

1. **Registrasi akun** — memvalidasi nama, email, nomor telepon, dan kata sandi. Email tidak boleh duplikat. Kata sandi disimpan menggunakan `password_hash()`.
2. **Login akun** — memeriksa email/nomor telepon dan kata sandi menggunakan `password_verify()`. Data pengguna disimpan ke session.
3. **CRUD Kategori Olahraga** — halaman `categories.php` mengambil data dari tabel `sports` dan mendukung tambah, tampil, edit, dan hapus.
4. **Proteksi admin** — `admin.php`, `categories.php`, dan `transactions.php` hanya dapat dibuka oleh akun dengan role `admin`.

## A. Menjalankan project di Laragon

1. Ekstrak folder project ke `C:\laragon\www\SportaSpace_PHP`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Buka phpMyAdmin dan pilih database SportaSpace yang sudah berisi tabel-tabel project.
4. Buka `config/database.php`, lalu sesuaikan `dbname`, `username`, dan `password` dengan pengaturan MySQL milikmu. Nilai awal yang dipakai adalah `sportaspace`, `root`, dan password kosong.
5. Jika tabel `users` atau `sports` belum ada, jalankan `database/create_missing_tables.sql` pada database yang dipilih.
6. Jika tabel `users` belum memiliki kolom `role` (atau `level`/`user_role`), jalankan `database/add_role_to_users.sql`. Jalankan bagian `ALTER TABLE` hanya bila kolom role memang belum ada.
7. Buka `http://localhost/SportaSpace_PHP/daftar.php` untuk membuat akun.

## B. Menjadikan akun sebagai admin

Secara default, akun yang baru mendaftar memiliki role `user`. Setelah membuat akun, jalankan query berikut di phpMyAdmin (ganti email dengan email akunmu):

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'email-kamu@contoh.com';
```

Keluar dari akun, lalu login lagi. Akun dengan role `admin` akan diarahkan ke `admin.php`.

## C. Struktur kolom yang digunakan

Kode membaca variasi nama kolom yang umum untuk tabel `users`, seperti:

- ID: `id`, `user_id`, atau `id_user`
- Nama: `name`, `nama`, `full_name`, `nama_lengkap`, atau `username`
- Email: `email`, `user_email`, atau `email_user`
- Kata sandi: `password`, `password_hash`, atau `kata_sandi`
- Telepon: `phone`, `telp`, `no_telp`, `no_hp`, dan variasinya
- Role: `role`, `user_role`, `level`, `tipe_user`, atau `akses`

Untuk tabel `sports`, kode mencari kolom ID (`id`/`sport_id`), nama (`name`/`sport_name`/`nama`/`nama_olahraga`), serta kolom deskripsi, ikon, dan status yang bersifat opsional.

**Penting:** gambar database yang dikirim hanya memperlihatkan nama tabel dan jumlah baris, bukan struktur kolom. Karena itu, pemetaan kolom di atas memakai beberapa variasi nama yang lazim. Apabila nama kolom pada phpMyAdmin berbeda dari daftar tersebut, sesuaikan daftar kandidat di `includes/db.php` dengan nama kolom yang sebenarnya. Kolom `role` harus dapat menyimpan nilai `user` dan `admin`.

## D. Catatan

- Checkbox **Ingat Email Saya** hanya menyimpan email untuk mengisi form login, bukan membuat login otomatis.
- CRUD yang sudah aktif adalah tabel `sports` (kategori olahraga). Data pemesanan/transaksi masih berupa tampilan contoh seperti pada versi project awal.
- Halaman katalog publik masih menggunakan data contoh dari `includes/data.php`; CRUD kategori saat ini ditampilkan dan dikelola melalui dashboard admin.
