<?php
/** Memproses registrasi dan menyimpan akun menggunakan MySQLi. */
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('daftar.php');
}

if (sudahLogin()) {
    redirect(penggunaAdmin() ? 'admin.php' : 'index.php');
}

$errors = [];
$nama = bersihkanNama((string) ($_POST['nama'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$telpAsli = trim((string) ($_POST['telp'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$konfirmasi = (string) ($_POST['konfirmasi'] ?? '');
$telp = bersihkanTelp($telpAsli);

if (!csrfValid()) {
    $errors['database'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.';
}
if ($nama === '') {
    $errors['nama'] = 'Nama lengkap wajib diisi.';
} elseif (mb_strlen($nama) < 3) {
    $errors['nama'] = 'Nama minimal 3 karakter.';
} elseif (!preg_match("/^[\\p{L}\\s.'-]+$/u", $nama)) {
    $errors['nama'] = 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.';
}
if ($email === '') {
    $errors['email'] = 'Email wajib diisi.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
} elseif (strlen($email) > 100) {
    $errors['email'] = 'Email maksimal 100 karakter.';
}
if ($password === '') {
    $errors['password'] = 'Kata sandi wajib diisi.';
} elseif (strlen($password) < 8) {
    $errors['password'] = 'Kata sandi minimal 8 karakter.';
}
if ($konfirmasi === '') {
    $errors['konfirmasi'] = 'Konfirmasi kata sandi wajib diisi.';
} elseif ($konfirmasi !== $password) {
    $errors['konfirmasi'] = 'Konfirmasi kata sandi tidak sama.';
}
if ($telpAsli === '') {
    $errors['telp'] = 'Nomor telepon / WA wajib diisi.';
} elseif (!telpValid($telp)) {
    $errors['telp'] = 'Nomor tidak valid. Contoh: 081234567890.';
}

if (!$errors) {
    try {
        $emailSimpan = strtolower($email);
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';

        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO users (nama, email, password, telp, role) VALUES (?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'sssss', $nama, $emailSimpan, $passwordHash, $telp, $role);
        mysqli_stmt_execute($stmt);
        $id = (int) mysqli_insert_id($koneksi);
        mysqli_stmt_close($stmt);

        loginPengguna($id, $nama, $emailSimpan, $telp, 'user', 'daftar');
        setFlash('Pendaftaran berhasil. Akun Anda sudah tersimpan di database. Selamat datang!');
        redirect('index.php');
    } catch (mysqli_sql_exception $e) {
        error_log('Registrasi SportaSpace gagal: ' . $e->getMessage());
        if ((int) $e->getCode() === 1062) {
            $errors['email'] = 'Email atau nomor telepon sudah terdaftar. Gunakan data lain atau masuk.';
        } else {
            $errors['database'] = 'Tidak dapat menyimpan akun. Periksa koneksi MySQL dan tabel users.';
        }
    } catch (Throwable $e) {
        error_log('Registrasi SportaSpace gagal: ' . $e->getMessage());
        $errors['database'] = 'Database belum dapat diakses. Periksa koneksi.php dan database db_sportaspace.';
    }
}

$_SESSION['form_errors']['register'] = $errors;
$_SESSION['form_old']['register'] = [
    'nama' => $nama,
    'email' => $email,
    'telp' => $telpAsli,
];
redirect('daftar.php');
