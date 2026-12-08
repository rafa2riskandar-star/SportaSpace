<?php
$root = '../';
require_once $root . 'includes/cek-login.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    setFlash('ID kategori tidak valid.', 'error');
    redirect('kategori.php');
}

$kategori = ambilKategori($koneksi, (int) $id);
if ($kategori === null) {
    setFlash('Kategori yang dipilih tidak ditemukan.', 'error');
    redirect('kategori.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8"/>
 <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
 <title>Hapus Kategori — SportaSpace Admin</title>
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
  <header class="admin-topbar"><div class="admin-crumb"><a href="../admin.php">Dashboard</a><span>/</span><a href="kategori.php">Kategori Olahraga</a><span>/</span><strong>Hapus</strong></div><div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span></div></header>
  <main class="admin-main">
   <div class="page-heading"><div><span class="eyebrow">DATA MASTER · DELETE</span><h1>Hapus Kategori Olahraga</h1><p>Periksa data sebelum menghapusnya secara permanen.</p></div></div>
   <section class="admin-card form-preview">
    <div class="card-heading"><div><h2>Konfirmasi Penghapusan</h2><p>Data kategori berikut akan dihapus dari database.</p></div></div>
    <div class="dialog-form-grid">
     <div class="form-label">Nama Kategori<strong class="table-main"><?= e($kategori['nama']) ?></strong></div>
     <div class="form-label">Ikon / Emoji<strong><?= e($kategori['ikon']) ?></strong></div>
     <div class="form-label form-label-full">Deskripsi<strong><?= e($kategori['deskripsi']) ?></strong></div>
     <div class="form-label form-label-full">Status<strong><?= e($kategori['status']) ?></strong></div>
    </div>
    <form action="kategori-proses.php" method="post" data-confirm="Hapus kategori ini secara permanen?">
     <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"/>
     <input type="hidden" name="aksi" value="hapus"/>
     <input type="hidden" name="id" value="<?= (int) $kategori['id'] ?>"/>
     <div class="dialog-actions"><a class="btn btn-cancel" href="kategori.php">Batal</a><button class="btn btn-primary" type="submit" style="background:#d94b4b">Ya, Hapus Kategori</button></div>
    </form>
   </section>
  </main>
 </div>
</body>
</html>
