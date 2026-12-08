<?php
require __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

if (sudahLogin()) {
    redirect(penggunaAdmin() ? 'admin.php' : 'index.php');
}

$errors = [];
$identitas = (string) ($_COOKIE[COOKIE_EMAIL] ?? '');
$ingat = $identitas !== '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identitas = trim((string) ($_POST['identitas'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $ingat = isset($_POST['ingat']);

    if (!csrfValid($_POST['csrf_token'] ?? null)) {
        $errors['umum'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    if ($identitas === '') {
        $errors['identitas'] = 'Email atau nomor telepon wajib diisi.';
    } elseif (!filter_var($identitas, FILTER_VALIDATE_EMAIL) && !telpValid(bersihkanTelp($identitas))) {
        $errors['identitas'] = 'Isi email atau nomor HP yang valid.';
    }
    if ($password === '') {
        $errors['password'] = 'Kata sandi wajib diisi.';
    }

    if (!$errors) {
        try {
            $pdo = db();
            $map = userColumnMap($pdo);
            $identityColumn = filter_var($identitas, FILTER_VALIDATE_EMAIL) ? $map['email'] : $map['phone'];
            if (!$identityColumn) {
                $errors['identitas'] = 'Login menggunakan nomor telepon belum tersedia pada struktur tabel users. Gunakan email.';
            } else {
                $statement = $pdo->prepare('SELECT * FROM users WHERE ' . dbIdentifier($identityColumn) . ' = :identity LIMIT 1');
                $lookup = filter_var($identitas, FILTER_VALIDATE_EMAIL) ? strtolower($identitas) : bersihkanTelp($identitas);
                $statement->execute(['identity' => $lookup]);
                $user = $statement->fetch();

                if (!$user || !password_verify($password, (string) ($user[$map['password']] ?? ''))) {
                    $errors['umum'] = 'Email/nomor telepon atau kata sandi salah.';
                } else {
                    $userName = (string) ($user[$map['name']] ?? 'Pengguna');
                    $userEmail = (string) ($user[$map['email']] ?? '');
                    $userPhone = $map['phone'] ? (string) ($user[$map['phone']] ?? '') : '';
                    $userId = $map['id'] ? (int) ($user[$map['id']] ?? 0) : null;
                    $role = userRoleFromRow($user, $map['role']);
                    loginPengguna($userName, $userEmail, $userPhone, 'login', $userId, $role);

                    if ($ingat && $userEmail !== '') {
                        setcookie(COOKIE_EMAIL, $userEmail, [
                            'expires' => time() + 7 * 24 * 60 * 60,
                            'path' => '/',
                            'httponly' => true,
                            'samesite' => 'Lax',
                        ]);
                    } else {
                        setcookie(COOKIE_EMAIL, '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
                    }

                    setFlash('Berhasil masuk. Selamat datang, ' . $userName . '!');
                    redirect($role === 'admin' ? 'admin.php' : 'index.php');
                }
            }
        } catch (Throwable $error) {
            $errors['umum'] = 'Login belum dapat diproses. Periksa koneksi database dan struktur tabel users. Detail: ' . $error->getMessage();
        }
    }
}

$pageTitle = 'Masuk — SportaSpace';
$pageDesc = 'Formulir masuk akun SportaSpace.';
$activeNav = '';
require __DIR__ . '/includes/header.php';
?>
<main>
 <section class="auth-view" id="view-login">
  <div class="container auth-layout">
   <div class="auth-copy">
    <span class="eyebrow eyebrow-light">SPORTASPACE</span>
    <h1>Booking lapangan,<br/><span>lebih mudah.</span></h1>
    <p>Selamat datang kembali di SportaSpace! Masuk untuk melanjutkan aktivitas Anda.</p>
    <div class="auth-illustration"><span>🏸</span><span>⚽</span><span>🏀</span></div>
    <div class="auth-security">🔒 Kata sandi disimpan dalam bentuk hash pada database.</div>
   </div>
   <div class="auth-card">
    <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
    <h2>Masuk Akun Anda</h2>
    <p>Gunakan email atau nomor telepon dan kata sandi akun Anda.</p>
    <?php if (isset($errors['umum'])): ?><p class="field-error" role="alert"><?= e($errors['umum']) ?></p><?php endif; ?>
    <form action="masuk.php" method="post" novalidate>
     <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/>
     <label class="form-label">Email / Nomor Telepon
      <input class="control<?= isset($errors['identitas']) ? ' is-invalid' : '' ?>" name="identitas" placeholder="contoh@email.com atau 0812..." type="text" value="<?= e($identitas) ?>" autocomplete="username" required/>
      <?php if (isset($errors['identitas'])): ?><span class="field-error" role="alert"><?= e($errors['identitas']) ?></span><?php endif; ?>
     </label>
     <label class="form-label">Kata Sandi
      <input class="control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" name="password" placeholder="Masukkan kata sandi Anda" type="password" autocomplete="current-password" required/>
      <?php if (isset($errors['password'])): ?><span class="field-error" role="alert"><?= e($errors['password']) ?></span><?php endif; ?>
     </label>
     <div class="auth-options">
      <label><input name="ingat" type="checkbox"<?= $ingat ? ' checked' : '' ?>/> Ingat Email Saya</label>
     </div>
     <button class="btn btn-primary btn-block" type="submit">Masuk Akun</button>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="daftar.php">Daftar</a></p>
    <p class="admin-shortcut">Akun dengan peran admin akan diarahkan ke <a href="admin.php">Dashboard Admin</a>.</p>
   </div>
  </div>
 </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
