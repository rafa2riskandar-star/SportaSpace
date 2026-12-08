<?php
require __DIR__ . '/includes/init.php';

if (sudahLogin()) {
    redirect(penggunaAdmin() ? 'admin.php' : 'index.php');
}

// Pesan validasi dikirim kembali oleh register-proses.php melalui session.
$errors = $_SESSION['form_errors']['register'] ?? [];
$old = $_SESSION['form_old']['register'] ?? ['nama' => '', 'email' => '', 'telp' => ''];
unset($_SESSION['form_errors']['register'], $_SESSION['form_old']['register']);

$pageTitle = 'Daftar Akun — SportaSpace';
$pageDesc  = 'Formulir pendaftaran akun SportaSpace.';
$activeNav = '';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="auth-view" id="view-register">
    <div class="container auth-layout">
     <div class="auth-copy">
      <span class="eyebrow eyebrow-light">
       GABUNG KOMUNITAS
      </span>
      <h1>
       Mulai main,
       <br/>
       <span>
        tanpa ribet.
       </span>
      </h1>
      <p>
       Temukan lapangan, atur jadwal, dan ajak teman bermain dari satu tempat.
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
       Data akun tersimpan dengan aman menggunakan MySQL dan enkripsi password.
      </div>
     </div>
     <div class="auth-card">
      <span class="eyebrow">
       BUAT AKUN
      </span>
      <h2>
       Daftar Akun Baru
      </h2>
      <p>
       Lengkapi formulir di bawah untuk mendaftar.
      </p>
      <?php if (isset($errors['database'])): ?><div class="alert alert-error" role="alert"><?= e($errors['database']) ?></div><?php endif; ?>
      <form action="register-proses.php" method="post" novalidate>
       <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
       <label class="form-label">
        Nama Lengkap
        <input class="control<?= isset($errors['nama']) ? ' is-invalid' : '' ?>" name="nama" placeholder="Masukkan nama lengkap Anda" type="text" value="<?= e($old['nama']) ?>" autocomplete="name"/>
        <?php if (isset($errors['nama'])): ?><span class="field-error" role="alert"><?= e($errors['nama']) ?></span><?php endif; ?>
       </label>
       <label class="form-label">
        Email
        <input class="control<?= isset($errors['email']) ? ' is-invalid' : '' ?>" name="email" placeholder="contoh@email.com" type="email" value="<?= e($old['email']) ?>" autocomplete="email"/>
        <?php if (isset($errors['email'])): ?><span class="field-error" role="alert"><?= e($errors['email']) ?></span><?php endif; ?>
       </label>
       <label class="form-label">
        Kata Sandi
        <input class="control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" name="password" placeholder="Minimal 8 karakter" type="password" autocomplete="new-password"/>
        <?php if (isset($errors['password'])): ?><span class="field-error" role="alert"><?= e($errors['password']) ?></span><?php endif; ?>
       </label>
       <label class="form-label">
        Konfirmasi Kata Sandi
        <input class="control<?= isset($errors['konfirmasi']) ? ' is-invalid' : '' ?>" name="konfirmasi" placeholder="Ketik ulang kata sandi" type="password" autocomplete="new-password"/>
        <?php if (isset($errors['konfirmasi'])): ?><span class="field-error" role="alert"><?= e($errors['konfirmasi']) ?></span><?php endif; ?>
       </label>
       <label class="form-label">
        Nomor Telepon / WA
        <input class="control<?= isset($errors['telp']) ? ' is-invalid' : '' ?>" name="telp" placeholder="Contoh: 081234567890" type="tel" value="<?= e($old['telp']) ?>" autocomplete="tel"/>
        <?php if (isset($errors['telp'])): ?><span class="field-error" role="alert"><?= e($errors['telp']) ?></span><?php endif; ?>
       </label>
       <button class="btn btn-primary btn-block" type="submit">
        Daftar Sekarang
       </button>
      </form>
      <p class="auth-switch">
       Sudah punya akun?
       <a href="masuk.php">
        Masuk
       </a>
      </p>
     </div>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
