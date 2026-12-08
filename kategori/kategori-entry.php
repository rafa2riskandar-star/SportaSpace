<?php
$root = '../';
require_once $root . 'includes/cek-login.php';
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8"/>
 <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
 <title>Tambah Kategori — SportaSpace Admin</title>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
 <link href="../styles.css" rel="stylesheet"/>
 <link href="../admin.css" rel="stylesheet"/>
 <script src="../admin.js" defer></script>
</head>
<body class="admin-body">
 <aside class="admin-sidebar">
  <a class="brand admin-brand" href="../index.php"><span class="brand-mark">S</span><span>Sporta<span class="brand-light">Space</span></span></a>
  <p class="sidebar-label">MENU UTAMA</p>
  <a class="side-link" href="../admin.php"><span>▦</span>Dashboard</a>
  <a class="side-link active" href="kategori.php"><span>◈</span>Kategori Olahraga</a>
  <a class="side-link" href="../transaksi/transaksi.php"><span>▤</span>Transaksi</a>
  <div class="sidebar-bottom"><div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div><a class="back-site" href="../index.php">&larr; Kembali ke Website</a><form action="../logout.php" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"><button class="back-site logout-link" type="submit">Keluar</button></form></div>
 </aside>
 <div class="admin-shell">
  <header class="admin-topbar"><div class="admin-crumb"><a href="../admin.php">Dashboard</a><span>/</span><a href="kategori.php">Kategori Olahraga</a><span>/</span><strong>Tambah</strong></div><div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span></div></header>
  <main class="admin-main">
   <?php if ($flash): ?><div class="alert alert-error" role="alert"><?= e($flash['pesan'] ?? '') ?></div><?php endif; ?>
   <div class="page-heading"><div><span class="eyebrow">DATA MASTER · CREATE</span><h1>Tambah Kategori Olahraga</h1><p>Masukkan data kategori baru untuk disimpan ke database.</p></div></div>
   <section class="admin-card form-preview">
    <div class="card-heading"><div><h2>Form Kategori</h2><p>Data akan disimpan pada tabel <code>categories</code>.</p></div></div>
    <form action="kategori-proses.php" method="post">
     <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"/>
     <input type="hidden" name="aksi" value="simpan"/>
     <div class="dialog-form-grid">
      <label class="form-label">Nama Kategori<input class="control" name="nama" maxlength="60" placeholder="Contoh: Futsal" required type="text"/></label>
      <label class="form-label">Ikon / Emoji<input class="control" name="ikon" maxlength="20" placeholder="⚽" type="text" value="🏅"/></label>
      <label class="form-label form-label-full">Deskripsi<input class="control" name="deskripsi" maxlength="255" placeholder="Deskripsi singkat kategori" required type="text"/></label>
      <label class="form-label form-label-full">Status<select class="control" name="status"><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option></select></label>
     </div>
     <div class="dialog-actions"><a class="btn btn-cancel" href="kategori.php">Batal</a><button class="btn btn-primary" type="submit">Simpan Kategori</button></div>
    </form>
   </section>
  </main>
 </div>
</body>
</html>
