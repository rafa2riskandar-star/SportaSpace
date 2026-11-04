<?php
require __DIR__ . '/includes/init.php';

if (sudahLogin()) {
    redirect('index.php');
}

$errors = [];
$old    = ['nama' => '', 'email' => '', 'telp' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama']  = bersihkanNama($_POST['nama'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['telp']  = trim($_POST['telp'] ?? '');
    $password     = $_POST['password'] ?? '';
    $konfirmasi   = $_POST['konfirmasi'] ?? '';
    $telp         = bersihkanTelp($old['telp']);

    // --- validasi dengan if / else ---
    if ($old['nama'] === '') {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($old['nama']) < 3) {
        $errors['nama'] = 'Nama minimal 3 karakter.';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $old['nama'])) {
        $errors['nama'] = 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.';
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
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

    if ($old['telp'] === '') {
        $errors['telp'] = 'Nomor telepon / WA wajib diisi.';
    } elseif (!telpValid($telp)) {
        $errors['telp'] = 'Nomor tidak valid. Contoh: 081234567890.';
    }

    // --- lolos validasi: nama + profil disimpan di SESSION (password TIDAK disimpan) ---
    if (!$errors) {
        loginPengguna($old['nama'], $old['email'], $telp, 'daftar');
        setFlash("Pendaftaran berhasil. Selamat datang, {$old['nama']}!");
        redirect('index.php');
    }
}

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
       Bergabung bersama 23.3K+ komunitas pecinta olahraga.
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
      <form action="daftar.php" method="post" novalidate>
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
