<?php
require __DIR__ . '/includes/init.php';

// Sudah login? Tidak perlu membuka halaman masuk lagi.
if (sudahLogin()) {
    redirect('index.php');
}

$errors    = [];
$identitas = '';
$ingat     = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identitas = trim($_POST['identitas'] ?? '');
    $password  = $_POST['password'] ?? '';
    $ingat     = isset($_POST['ingat']);

    // --- validasi dengan if / else ---
    if ($identitas === '') {
        $errors['identitas'] = 'Email atau nomor telepon wajib diisi.';
    } elseif (!filter_var($identitas, FILTER_VALIDATE_EMAIL) && !telpValid(bersihkanTelp($identitas))) {
        $errors['identitas'] = 'Isi dengan email yang valid atau nomor HP (contoh: 081234567890).';
    }

    if ($password === '') {
        $errors['password'] = 'Kata sandi wajib diisi.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Kata sandi minimal 8 karakter.';
    }

    // --- lolos validasi: simpan nama ke SESSION ---
    if (!$errors) {
        $nama = namaDariIdentitas($identitas);
        $isEmail = filter_var($identitas, FILTER_VALIDATE_EMAIL) !== false;
        loginPengguna($nama, $isEmail ? $identitas : '', $isEmail ? '' : bersihkanTelp($identitas));

        // "Ingat Saya" → simpan NAMA saja di COOKIE selama 7 hari (password tidak pernah disimpan).
        if ($ingat) {
            setcookie(COOKIE_NAMA, $nama, [
                'expires'  => time() + 7 * 24 * 3600,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        setFlash("Berhasil masuk. Selamat datang, {$nama}!");
        redirect('index.php');
    }
}

$pageTitle = 'Masuk — SportaSpace';
$pageDesc  = 'Formulir masuk akun SportaSpace.';
$activeNav = '';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="auth-view" id="view-login">
    <div class="container auth-layout">
     <div class="auth-copy">
      <span class="eyebrow eyebrow-light">
       SPORTASPACE
      </span>
      <h1>
       Booking lapangan,
       <br/>
       <span>
        lebih mudah.
       </span>
      </h1>
      <p>
       Selamat datang kembali di SportaSpace! Nikmati kemudahan akses dan kelola pesanan lapangan Anda.
      </p>
      <div class="auth-illustration">
       <span>
        🏸
       </span>
       <span>
        ⚽
       </span>
       <span>
        🏀
       </span>
      </div>
      <div class="auth-security">
       🔒 Prototype tanpa database: kata sandi hanya diperiksa formatnya dan tidak disimpan.
      </div>
     </div>
     <div class="auth-card">
      <span class="eyebrow">
       SELAMAT DATANG KEMBALI
      </span>
      <h2>
       Masuk Akun Anda
      </h2>
      <p>
       Gunakan kredensial terdaftar untuk melanjutkan
      </p>
      <form action="masuk.php" method="post" novalidate>
       <label class="form-label">
        Email / Nomor Telepon
        <input class="control<?= isset($errors['identitas']) ? ' is-invalid' : '' ?>" name="identitas" placeholder="contoh@email.com atau 0812..." type="text" value="<?= e($identitas) ?>" autocomplete="username"/>
        <?php if (isset($errors['identitas'])): ?><span class="field-error" role="alert"><?= e($errors['identitas']) ?></span><?php endif; ?>
       </label>
       <label class="form-label">
        Kata Sandi
        <input class="control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" name="password" placeholder="Masukkan kata sandi Anda" type="password" autocomplete="current-password"/>
        <?php if (isset($errors['password'])): ?><span class="field-error" role="alert"><?= e($errors['password']) ?></span><?php endif; ?>
       </label>
       <div class="auth-options">
        <label>
         <input name="ingat" type="checkbox"<?= $ingat ? ' checked' : '' ?>/>
         Ingat Saya
        </label>
        <a href="masuk.php">
         Lupa Kata Sandi?
        </a>
       </div>
       <button class="btn btn-primary btn-block" type="submit">
        Masuk Akun
       </button>
      </form>
      <div class="auth-divider">
       <span>
        Atau masuk dengan
       </span>
      </div>
      <a class="btn btn-social btn-block" href="masuk.php">
       ◎ Lanjutkan dengan Google
      </a>
      <p class="auth-switch">
       Belum punya akun?
       <a href="daftar.php">
        Daftar
       </a>
      </p>
      <p class="admin-shortcut">
       Untuk melihat rancangan admin:
       <a href="admin.php">
        Buka Dashboard Admin &nearrow;
       </a>
      </p>
      <p class="filter-note" id="login-help">Nama Anda disimpan di <strong>session</strong> (dan <strong>cookie</strong> bila &ldquo;Ingat Saya&rdquo; dicentang), lalu ditampilkan di semua halaman.</p>
     </div>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
