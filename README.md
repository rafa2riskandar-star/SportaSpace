# SportaSpace — Tugas Praktikum Bab 7

Project ini merupakan pengembangan dari project Bab 5. Integrasi database mengikuti alur praktikum Bab 6: menjalankan MySQL melalui Laragon, membuka phpMyAdmin, membuat database dan tabel menggunakan perintah SQL, lalu mengelola isi tabel melalui query SQL.

## Fitur Bab 7 yang sudah dibuat

1. **Registrasi** — data nama, email, password, dan nomor telepon disimpan ke tabel `users`. Password disimpan sebagai hash menggunakan `password_hash()`.
2. **Login** — pengguna dapat masuk menggunakan email atau nomor telepon. Password diverifikasi menggunakan `password_verify()`.
3. **Role akun** — akun pendaftaran otomatis menjadi `user`. Halaman admin hanya bisa dibuka oleh akun dengan role `admin`.
4. **CRUD Kategori Olahraga** — pada folder `kategori/` (halaman `kategori.php` dan file proses terpisah), administrator dapat menambah, melihat, mengubah, mencari, dan menghapus kategori. Seluruh proses tersambung ke tabel `categories`.
5. **Keamanan dasar** — query database memakai MySQLi prepared statement; output HTML di-escape; form POST memakai token CSRF; session ID diregenerasi setelah login.

## A. Menjalankan database melalui Laragon dan phpMyAdmin

1. Salin folder project ini ke `C:\laragon\www\SportaSpace_Bab7`.
2. Buka Laragon, kemudian tekan **Start** untuk menjalankan Apache dan MySQL.
3. Tekan tombol **Database** pada Laragon. Browser akan membuka phpMyAdmin (biasanya `http://localhost/phpmyadmin`).
4. Login phpMyAdmin dengan username `root`. Pada instalasi Laragon standar, password MySQL biasanya kosong. Sesuaikan jika konfigurasi komputer berbeda.
5. Buka menu **Import**, pilih file `database/db_sportaspace.sql` dari folder project, kemudian klik **Import/Go**.
6. File SQL tersebut membuat database `db_sportaspace`, tabel `users`, tabel `categories`, satu akun admin awal, dan empat data kategori awal.
7. Buka `http://localhost/SportaSpace_Bab7/`.

> Alternatif sesuai materi Bab 6: buka tab **SQL** di phpMyAdmin dan jalankan isi file `database/db_sportaspace.sql`.

## B. Akun administrator awal

- Email: `admin@sportaspace.local`
- Password: `Admin123!`

Gunakan akun tersebut untuk membuka **Dashboard Admin**. Akun admin awal dibuat oleh SQL. Ubah password setelah penggunaan awal pada pengembangan lanjutan atau melalui pengelolaan akun yang sesuai.

Pengguna biasa dapat membuat akun lewat halaman **Daftar / Masuk**. Setelah berhasil daftar, pengguna otomatis masuk ke website sebagai role `user` dan tidak mendapat akses dashboard admin.

## C. Struktur database

### Tabel `users`

| Field | Tipe | Keterangan |
|---|---|---|
| id | INT(11) | Primary key, auto increment |
| nama | VARCHAR(60) | Nama pengguna |
| email | VARCHAR(100) | Email, unique |
| password | VARCHAR(255) | Password hash |
| telp | VARCHAR(20) | Nomor telepon, unique |
| role | ENUM('user','admin') | Hak akses akun |
| remember_token_hash | CHAR(64) | Hash token untuk opsi Ingat Saya |
| created_at | TIMESTAMP | Waktu akun dibuat |

### Tabel `categories`

| Field | Tipe | Keterangan |
|---|---|---|
| id | INT(11) | Primary key, auto increment |
| nama | VARCHAR(60) | Nama kategori, unique |
| ikon | VARCHAR(20) | Emoji/ikon kategori |
| deskripsi | VARCHAR(255) | Deskripsi kategori |
| status | ENUM('Aktif','Nonaktif') | Status kategori |
| created_at | TIMESTAMP | Waktu data dibuat |
| updated_at | TIMESTAMP | Waktu data diperbarui otomatis |

## D. Operasi SQL yang diterapkan

| Proses aplikasi | Query SQL | Implementasi |
|---|---|---|
| Membuat database dan tabel | `CREATE DATABASE`, `CREATE TABLE` | `database/db_sportaspace.sql` |
| Registrasi | `INSERT` | `register-proses.php` |
| Login dan menampilkan kategori | `SELECT` | `login-proses.php`, `kategori/kategori.php`, `admin.php` |
| Mengedit kategori | `UPDATE` | `kategori/kategori-proses.php` |
| Menghapus kategori | `DELETE` | `kategori/kategori-proses.php` |

## E. Pengujian tugas

1. Import SQL, lalu coba daftar menggunakan email dan nomor telepon yang belum pernah dipakai.
2. Buka phpMyAdmin → database `db_sportaspace` → tabel `users` → **Browse**. Pastikan data akun muncul dan kolom `password` berisi hash, bukan password asli.
3. Logout, lalu login menggunakan email dan password yang baru didaftarkan.
4. Coba login dengan password salah. Sistem harus menolak login.
5. Login sebagai admin menggunakan akun administrator awal.
6. Buka menu **Kategori Olahraga**. Tambahkan satu kategori baru.
7. Edit kategori tadi, ubah deskripsi/status, lalu simpan.
8. Hapus kategori uji coba. Pastikan perubahan dapat dilihat di tabel `categories` phpMyAdmin.
9. Coba akses `admin.php` saat belum login atau login sebagai user biasa. Sistem harus menolak akses dashboard.

## F. File penting

- `koneksi.php` — menghubungkan PHP dengan database MySQL menggunakan MySQLi dan menyediakan variabel `$koneksi`.
- `include/fungsi.php` — berisi fungsi umum yang dipakai project, seperti validasi, session, login, logout, CSRF, `pesanDanPindah()`, dan fungsi format tampilan.
- `includes/init.php` — memanggil koneksi database, fungsi umum, data lapangan, session, dan pemulihan token remember-me.
- `daftar.php` — menampilkan formulir registrasi.
- `register-proses.php` — memvalidasi dan menyimpan registrasi ke database menggunakan MySQLi.
- `masuk.php` — menampilkan formulir login.
- `login-proses.php` — memvalidasi akun dan memproses login dari database menggunakan MySQLi.
- `admin.php` — dashboard admin dengan ringkasan data dari database.
- `kategori/kategori.php` — menampilkan daftar kategori (SELECT).
- `kategori/kategori-entry.php` — formulir tambah kategori (CREATE).
- `kategori/kategori-edit.php` — formulir edit kategori (UPDATE).
- `kategori/kategori-hapus.php` — konfirmasi penghapusan kategori (DELETE).
- `kategori/kategori-proses.php` — menangani INSERT, UPDATE, dan DELETE menggunakan MySQLi prepared statement.
- `includes/cek-login.php` — memastikan hanya admin yang dapat membuka modul CRUD.
- `include/fungsi.php` — menyediakan `pesanDanPindah()` dan `ambilKategori()` untuk dipakai pada halaman kategori.
- `database/db_sportaspace.sql` — query untuk membuat database, tabel, dan data awal.

## Catatan konfigurasi

Pastikan ekstensi PHP `mysqli` aktif. Koneksi default mengikuti Laragon: host `localhost`, database `db_sportaspace`, user `root`, dan password kosong. Apabila konfigurasi MySQL berbeda, ubah nilai `$servername`, `$username`, `$password`, dan `$database` pada file `koneksi.php`.

Halaman transaksi dan proses pemesanan masih mengikuti ruang lingkup project Bab 5; pada tugas Bab 7 ini, CRUD yang dihubungkan ke database adalah **Kategori Olahraga**.


### Pola folder CRUD yang digunakan

Modul kategori dipisahkan seperti pola praktikum contoh: `kategori/kategori.php` menampilkan data, `kategori/kategori-entry.php` menambah data, `kategori/kategori-edit.php` mengubah data, `kategori/kategori-hapus.php` menampilkan konfirmasi hapus, dan `kategori/kategori-proses.php` menjalankan query. Project SportaSpace menyimpan ikon kategori sebagai emoji pada kolom `ikon`, bukan mengunggah foto seperti contoh NusaKirim, sehingga folder `img_jalur` tidak dibutuhkan untuk CRUD ini.
