<?php
require __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';

if (sudahLogin()) {
    redirect(penggunaAdmin() ? 'admin.php' : 'index.php');
}

$errors = [];
$old = ['nama' => '', 'email' => '', 'telp' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama'] = bersihkanNama((string) ($_POST['nama'] ?? ''));
    $old['email'] = strtolower(trim((string) ($_POST['email'] ?? '')));
    $old['telp'] = trim((string) ($_POST['telp'] ?? ''));
    $telp = bersihkanTelp($old['telp']);
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    if (!csrfValid($_POST['csrf_token'] ?? null)) {
        $errors['umum'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    if ($old['nama'] === '') {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($old['nama']) < 3) {
        $errors['nama'] = 'Nama minimal 3 karakter.';
    } elseif (!preg_match("/^[\\p{L}\\s.'-]+$/u", $old['nama'])) {
        $errors['nama'] = 'Nama hanya boleh berisi huruf dan tanda baca sederhana.';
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
    if ($konfirmasi !== $password) {
        $errors['konfirmasi'] = 'Konfirmasi kata sandi tidak sama.';
    }
    if ($old['telp'] === '') {
        $errors['telp'] = 'Nomor telepon / WA wajib diisi.';
    } elseif (!telpValid($telp)) {
        $errors['telp'] = 'Nomor tidak valid. Contoh: 081234567890.';
    }

    if (!$errors) {
        try {
            $pdo = db();
            $map = userColumnMap($pdo);

            $check = $pdo->prepare('SELECT 1 FROM users WHERE ' . dbIdentifier($map['email']) . ' = :email LIMIT 1');
            $check->execute(['email' => $old['email']]);
            if ($check->fetchColumn()) {
                $errors['email'] = 'Email sudah terdaftar. Gunakan email lain atau masuk ke akun Anda.';
            } else {
                $values = [
                    $map['name'] => $old['nama'],
                    $map['email'] => $old['email'],
                    $map['password'] => password_hash($password, PASSWORD_DEFAULT),
                ];
                if ($map['phone']) {
                    $values[$map['phone']] = $telp;
                }
                if ($map['role']) {
                    $values[$map['role']] = 'user';
                }
                if ($map['created']) {
                    $values[$map['created']] = date('Y-m-d H:i:s');
                }

                $columnSql = [];
                $placeholderSql = [];
                $params = [];
                $index = 0;
                foreach ($values as $column => $value) {
                    $placeholder = 'v' . $index++;
                    $columnSql[] = dbIdentifier($column);
                    $placeholderSql[] = ':' . $placeholder;
                    $params[$placeholder] = $value;
                }
                $statement = $pdo->prepare('INSERT INTO users (' . implode(', ', $columnSql) . ') VALUES (' . implode(', ', $placeholderSql) . ')');
                $statement->execute($params);

                $newId = $map['id'] ? (int) $pdo->lastInsertId() : null;
                loginPengguna($old['nama'], $old['email'], $telp, 'daftar', $newId, 'user');
                setFlash('Pendaftaran berhasil. Akun Anda sudah tersimpan. Selamat datang!');
                redirect('index.php');
            }
        } catch (Throwable $error) {
            $errors['umum'] = 'Registrasi belum dapat diproses. Periksa koneksi database dan struktur tabel users. Detail: ' . $error->getMessage();
        }
    }
}

$pageTitle = 'Daftar Akun — SportaSpace';
$pageDesc = 'Formulir pendaftaran akun SportaSpace.';
$activeNav = '';
require __DIR__ . '/includes/header.php';
?>
<main>
 <section class="auth-view" id="view-register">
  <div class="container auth-layout">
   <div class="auth-copy">
    <span class="eyebrow eyebrow-light">GABUNG KOMUNITAS</span>
    <h1>Mulai main,<br/><span>tanpa ribet.</span></h1>
    <p>Temukan lapangan, atur jadwal, dan ajak teman bermain dari satu tempat.</p>
    <div class="auth-illustration"><span>🏸</span><span>⚽</span><span>🏀</span></div>
    <div class="auth-security">Bergabung bersama komunitas pecinta olahraga SportaSpace.</div>
   </div>
   <div class="auth-card">
    <span class="eyebrow">BUAT AKUN</span>
    <h2>Daftar Akun Baru</h2>
    <p>Lengkapi formulir di bawah untuk membuat akun.</p>
    <?php if (isset($errors['umum'])): ?><p class="field-error" role="alert"><?= e($errors['umum']) ?></p><?php endif; ?>
    <form action="daftar.php" method="post" novalidate>
     <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/>
     <label class="form-label">Nama Lengkap
      <input class="control<?= isset($errors['nama']) ? ' is-invalid' : '' ?>" name="nama" placeholder="Masukkan nama lengkap Anda" type="text" value="<?= e($old['nama']) ?>" autocomplete="name" required/>
      <?php if (isset($errors['nama'])): ?><span class="field-error" role="alert"><?= e($errors['nama']) ?></span><?php endif; ?>
     </label>
     <label class="form-label">Email
      <input class="control<?= isset($errors['email']) ? ' is-invalid' : '' ?>" name="email" placeholder="contoh@email.com" type="email" value="<?= e($old['email']) ?>" autocomplete="email" required/>
      <?php if (isset($errors['email'])): ?><span class="field-error" role="alert"><?= e($errors['email']) ?></span><?php endif; ?>
     </label>
     <label class="form-label">Kata Sandi
      <input class="control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" name="password" placeholder="Minimal 8 karakter" type="password" autocomplete="new-password" required/>
      <?php if (isset($errors['password'])): ?><span class="field-error" role="alert"><?= e($errors['password']) ?></span><?php endif; ?>
     </label>
     <label class="form-label">Konfirmasi Kata Sandi
      <input class="control<?= isset($errors['konfirmasi']) ? ' is-invalid' : '' ?>" name="konfirmasi" placeholder="Ketik ulang kata sandi" type="password" autocomplete="new-password" required/>
      <?php if (isset($errors['konfirmasi'])): ?><span class="field-error" role="alert"><?= e($errors['konfirmasi']) ?></span><?php endif; ?>
     </label>
     <label class="form-label">Nomor Telepon / WA
      <input class="control<?= isset($errors['telp']) ? ' is-invalid' : '' ?>" name="telp" placeholder="Contoh: 081234567890" type="tel" value="<?= e($old['telp']) ?>" autocomplete="tel" required/>
      <?php if (isset($errors['telp'])): ?><span class="field-error" role="alert"><?= e($errors['telp']) ?></span><?php endif; ?>
     </label>
     <button class="btn btn-primary btn-block" type="submit">Daftar Sekarang</button>
    </form>
    <p class="auth-switch">Sudah punya akun? <a href="masuk.php">Masuk</a></p>
   </div>
  </div>
 </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
