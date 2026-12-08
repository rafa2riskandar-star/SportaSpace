<?php
$root = '../';
require_once $root . 'includes/cek-login.php';

$q = trim((string) ($_GET['q'] ?? ''));
$categories = [];
$totalCategories = 0;

if ($q !== '') {
    $kataKunci = '%' . $q . '%';
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT id, nama, ikon, deskripsi, status, created_at FROM categories WHERE nama LIKE ? OR deskripsi LIKE ? ORDER BY id DESC'
    );
    mysqli_stmt_bind_param($stmt, 'ss', $kataKunci, $kataKunci);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    $result = mysqli_query($koneksi, 'SELECT id, nama, ikon, deskripsi, status, created_at FROM categories ORDER BY id DESC');
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

$resultTotal = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM categories');
$totalCategories = (int) (mysqli_fetch_assoc($resultTotal)['total'] ?? 0);
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8"/>
 <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
 <title>Kategori Olahraga — SportaSpace Admin</title>
 <link href="https://fonts.googleapis.com" rel="preconnect"/>
 <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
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
  <a class="side-link active" href="kategori.php"><span>◈</span>Kategori Olahraga<b><?= $totalCategories ?></b></a>
  <a class="side-link" href="../transaksi/transaksi.php"><span>▤</span>Transaksi</a>
  <div class="sidebar-bottom">
   <div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div>
   <a class="back-site" href="../index.php">&larr; Kembali ke Website</a>
   <form action="../logout.php" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"><button class="back-site logout-link" type="submit">Keluar</button></form>
  </div>
 </aside>
 <div class="admin-shell">
  <header class="admin-topbar">
   <div class="admin-crumb"><a href="../admin.php">Dashboard</a><span>/</span><strong>Kategori Olahraga</strong></div>
   <div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span><div class="avatar">AD</div></div>
  </header>
  <main class="admin-main">
   <?php if ($flash): ?><div class="alert <?= ($flash['tipe'] ?? '') === 'error' ? 'alert-error' : 'alert-success' ?>" role="status"><?= e($flash['pesan'] ?? '') ?></div><?php endif; ?>
   <div class="page-heading">
    <div><span class="eyebrow">DATA MASTER · CRUD DATABASE</span><h1>Kategori Olahraga</h1><p>Kelola kategori olahraga yang tersimpan di tabel <code>categories</code>.</p></div>
    <a class="btn btn-primary" href="kategori-entry.php">＋ Tambah Kategori</a>
   </div>
   <section class="admin-card">
    <div class="table-toolbar">
     <form class="search-box" action="kategori.php" method="get"><span>⌕</span><input aria-label="Cari kategori" name="q" placeholder="Cari kategori..." type="search" value="<?= e($q) ?>"/><button class="btn btn-primary" type="submit">Cari</button></form>
     <span class="table-count">Menampilkan <?= count($categories) ?> dari <?= $totalCategories ?> kategori</span>
    </div>
    <div class="table-wrap">
     <table>
      <thead><tr><th>KATEGORI</th><th>DESKRIPSI</th><th>STATUS</th><th>AKSI</th></tr></thead>
      <tbody>
       <?php if (!$categories): ?><tr><td class="empty-table" colspan="4">Belum ada kategori atau data tidak ditemukan.</td></tr><?php endif; ?>
       <?php foreach ($categories as $category): ?>
       <tr>
        <td><span class="category-icon-cell"><?= e($category['ikon']) ?></span><span class="table-main"><?= e($category['nama']) ?></span></td>
        <td><?= e($category['deskripsi']) ?></td>
        <td><span class="status-badge <?= $category['status'] === 'Aktif' ? 'status-lunas' : 'status-pending' ?>"><?= e($category['status']) ?></span></td>
        <td><div class="row-actions">
         <a aria-label="Edit <?= e($category['nama']) ?>" class="action-btn" href="kategori-edit.php?id=<?= (int) $category['id'] ?>">✎</a>
         <a aria-label="Hapus <?= e($category['nama']) ?>" class="action-btn delete" href="kategori-hapus.php?id=<?= (int) $category['id'] ?>">⌫</a>
        </div></td>
       </tr>
       <?php endforeach; ?>
      </tbody>
     </table>
    </div>
   </section>
  </main>
 </div>
</body>
</html>
