<?php
require __DIR__ . '/includes/init.php';

// Pengguna yang sudah masuk diarahkan ke halaman sesuai perannya.
if (sudahLogin()) {
    redirect(penggunaAdmin() ? 'admin.php' : 'index.php');
}

// Pesan validasi dikirim kembali oleh login-proses.php melalui session.
$errors = $_SESSION['form_errors']['login'] ?? [];
$old = $_SESSION['form_old']['login'] ?? [];
unset($_SESSION['form_errors']['login'], $_SESSION['form_old']['login']);
$identitas = (string) ($old['identitas'] ?? '');
$ingat = !empty($old['ingat']);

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
       🔒 Kata sandi diverifikasi dari MySQL dan disimpan dalam bentuk hash.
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
       Gunakan email / nomor telepon dan kata sandi akun terdaftar.
      </p>
      <?php if (isset($errors['database'])): ?><div class="alert alert-error" role="alert"><?= e($errors['database']) ?></div><?php endif; ?>
      <form action="login-proses.php" method="post" novalidate>
       <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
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
      <p class="filter-note" id="login-help">Data akun dibaca dari MySQL. Opsi &ldquo;Ingat Saya&rdquo; menggunakan token acak yang disimpan sebagai hash.</p>
     </div>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
