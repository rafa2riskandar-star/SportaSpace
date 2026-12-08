<?php
/** Memproses login menggunakan MySQLi prepared statement. */
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('masuk.php');
}

if (sudahLogin()) {
    redirect(penggunaAdmin() ? 'admin.php' : 'index.php');
}

$errors = [];
$identitas = trim((string) ($_POST['identitas'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$ingat = isset($_POST['ingat']);

if (!csrfValid()) {
    $errors['database'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.';
}
if ($identitas === '') {
    $errors['identitas'] = 'Email atau nomor telepon wajib diisi.';
} elseif (!filter_var($identitas, FILTER_VALIDATE_EMAIL) && !telpValid(bersihkanTelp($identitas))) {
    $errors['identitas'] = 'Isi dengan email yang valid atau nomor HP (contoh: 081234567890).';
}
if ($password === '') {
    $errors['password'] = 'Kata sandi wajib diisi.';
}

if (!$errors) {
    try {
        $identitasCari = filter_var($identitas, FILTER_VALIDATE_EMAIL)
            ? strtolower($identitas)
            : bersihkanTelp($identitas);
        $kolom = filter_var($identitas, FILTER_VALIDATE_EMAIL) ? 'email' : 'telp';

        $sql = "SELECT id, nama, email, password, telp, role FROM users WHERE {$kolom} = ? LIMIT 1";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 's', $identitasCari);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $account = mysqli_fetch_assoc($result) ?: null;
        mysqli_stmt_close($stmt);

        if (!$account || !password_verify($password, (string) $account['password'])) {
            $errors['identitas'] = 'Email / nomor telepon atau kata sandi salah.';
        } else {
            $userId = (int) $account['id'];

            if ($ingat) {
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);
                $update = mysqli_prepare($koneksi, 'UPDATE users SET remember_token_hash = ? WHERE id = ?');
                mysqli_stmt_bind_param($update, 'si', $tokenHash, $userId);
                mysqli_stmt_execute($update);
                mysqli_stmt_close($update);
                setCookieRemember($userId, $token);
            } else {
                $update = mysqli_prepare($koneksi, 'UPDATE users SET remember_token_hash = NULL WHERE id = ?');
                mysqli_stmt_bind_param($update, 'i', $userId);
                mysqli_stmt_execute($update);
                mysqli_stmt_close($update);
                hapusCookieRemember();
            }

            loginPengguna(
                $userId,
                (string) $account['nama'],
                (string) $account['email'],
                (string) $account['telp'],
                (string) $account['role'],
                'form'
            );
            setFlash('Berhasil masuk. Selamat datang, ' . $account['nama'] . '!');
            redirect($account['role'] === 'admin' ? 'admin.php' : 'index.php');
        }
    } catch (Throwable $e) {
        error_log('Login SportaSpace gagal: ' . $e->getMessage());
        $errors['database'] = 'Database belum dapat diakses. Aktifkan MySQL Laragon dan periksa database db_sportaspace.';
    }
}

$_SESSION['form_errors']['login'] = $errors;
$_SESSION['form_old']['login'] = [
    'identitas' => $identitas,
    'ingat' => $ingat,
];
redirect('masuk.php');
