<?php
require __DIR__ . '/includes/init.php';
wajibAdmin();

try {
    $resultKategori = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM categories');
    $totalKategori = (int) mysqli_fetch_assoc($resultKategori)['total'];

    $resultAkun = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
    $totalAkun = (int) mysqli_fetch_assoc($resultAkun)['total'];

    $resultAktif = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM categories WHERE status = 'Aktif'");
    $kategoriAktif = (int) mysqli_fetch_assoc($resultAktif)['total'];

    $resultTransaksi = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM transactions');
    $totalTransaksi = (int) mysqli_fetch_assoc($resultTransaksi)['total'];

    $resultMenunggu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transactions WHERE status = 'Menunggu Pembayaran'");
    $transaksiMenunggu = (int) mysqli_fetch_assoc($resultMenunggu)['total'];

    $resultTerbaru = mysqli_query(
        $koneksi,
        'SELECT id, nama, ikon, deskripsi, status, created_at FROM categories ORDER BY created_at DESC, id DESC LIMIT 5'
    );
    $kategoriTerbaru = mysqli_fetch_all($resultTerbaru, MYSQLI_ASSOC);
    $dbError = '';
} catch (Throwable $e) {
    error_log('Dashboard SportaSpace gagal mengambil data: ' . $e->getMessage());
    $totalKategori = $totalAkun = $kategoriAktif = $totalTransaksi = $transaksiMenunggu = 0;
    $kategoriTerbaru = [];
    $dbError = 'Database belum dapat diakses. Untuk database baru impor database/db_sportaspace.sql; untuk database Bab 7 yang sudah ada, impor database/bab8_transaksi.sql.';
}
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8"/>
 <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
 <title>Dashboard Admin — SportaSpace</title>
 <link href="https://fonts.googleapis.com" rel="preconnect"/>
 <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
 <link href="styles.css" rel="stylesheet"/>
 <link href="admin.css" rel="stylesheet"/>
 <script src="admin.js" defer></script>
</head>
<body class="admin-body">
 <aside class="admin-sidebar">
  <a class="brand admin-brand" href="index.php"><span class="brand-mark">S</span><span>Sporta<span class="brand-light">Space</span></span></a>
  <p class="sidebar-label">MENU UTAMA</p>
  <a class="side-link active" href="admin.php"><span>▦</span>Dashboard</a>
  <a class="side-link" href="kategori/kategori.php"><span>◈</span>Kategori Olahraga<b><?= $totalKategori ?></b></a>
  <a class="side-link" href="transaksi/transaksi.php"><span>▤</span>Transaksi<b><?= $totalTransaksi ?></b></a>
  <div class="sidebar-bottom">
   <div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div>
   <a class="back-site" href="index.php">&larr; Kembali ke Website</a>
   <form action="logout.php" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"><button class="back-site logout-link" type="submit">Keluar</button></form>
  </div>
 </aside>
 <div class="admin-shell">
  <header class="admin-topbar">
   <div class="admin-crumb"><strong>Dashboard</strong><span>/</span><strong>Ringkasan</strong></div>
   <div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span><div class="avatar">AD</div></div>
  </header>
  <main class="admin-main">
   <?php if ($dbError): ?><div class="alert alert-error" role="alert"><?= e($dbError) ?></div><?php endif; ?>
   <?php if ($flash): ?><div class="alert <?= $flash['tipe'] === 'error' ? 'alert-error' : 'alert-success' ?>" role="status"><?= e($flash['pesan']) ?></div><?php endif; ?>
   <div class="page-heading">
    <div><span class="eyebrow">RINGKASAN SISTEM</span><h1>Dashboard</h1><p>Selamat datang, <?= e(namaPengguna()) ?>. Berikut ringkasan data SportaSpace.</p></div>
    <span class="date-chip"><?= date('d-m-Y') ?></span>
   </div>
   <div class="stats-grid">
    <article class="stat-card"><div class="stat-top"><span>Total Kategori</span><span class="stat-icon green">◈</span></div><strong><?= $totalKategori ?></strong><small><i class="tiny-status green-dot"></i>Data dari tabel categories</small></article>
    <article class="stat-card"><div class="stat-top"><span>Total Pengguna</span><span class="stat-icon blue">♙</span></div><strong><?= $totalAkun ?></strong><small><i class="tiny-status blue-dot"></i>Akun pelanggan terdaftar</small></article>
    <article class="stat-card"><div class="stat-top"><span>Total Transaksi</span><span class="stat-icon orange">▤</span></div><strong><?= $totalTransaksi ?></strong><small><i class="tiny-status orange-dot"></i>Jumlah data pada tabel transactions</small></article>
    <article class="stat-card"><div class="stat-top"><span>Menunggu Pembayaran</span><span class="stat-icon purple">◷</span></div><strong><?= $transaksiMenunggu ?></strong><small><i class="tiny-status purple-dot"></i>Transaksi yang perlu diproses</small></article>
   </div>
   <div class="admin-content-grid">
    <section class="admin-card">
     <div class="card-heading"><div><h2>Kategori Terbaru</h2><p>Data kategori yang tersimpan pada database MySQL.</p></div><a class="text-link" href="kategori/kategori.php">Kelola Kategori &rarr;</a></div>
     <div class="table-wrap"><table><thead><tr><th>KATEGORI</th><th>DESKRIPSI</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
      <?php if (!$kategoriTerbaru): ?><tr><td class="empty-table" colspan="4">Belum ada kategori pada database.</td></tr><?php endif; ?>
      <?php foreach ($kategoriTerbaru as $kategori): ?><tr>
       <td><span class="category-icon-cell"><?= e($kategori['ikon']) ?></span><span class="table-main"><?= e($kategori['nama']) ?></span></td>
       <td><?= e($kategori['deskripsi']) ?></td>
       <td><span class="status-badge <?= $kategori['status'] === 'Aktif' ? 'status-lunas' : 'status-pending' ?>"><?= e($kategori['status']) ?></span></td>
       <td><a class="action-btn" href="kategori/kategori-edit.php?id=<?= (int) $kategori['id'] ?>" aria-label="Edit kategori">✎</a></td>
      </tr><?php endforeach; ?>
     </tbody></table></div>
    </section>
    <section class="admin-card quick-card">
     <div class="card-heading"><div><h2>Akses Cepat</h2><p>Buka bagian pengelolaan website.</p></div></div>
     <a class="quick-action" href="kategori/kategori.php"><span class="quick-icon green">◈</span><span><strong>Kategori Olahraga</strong><small>Tambah, edit, dan hapus data kategori</small></span><b>&rarr;</b></a>
     <a class="quick-action" href="transaksi/transaksi.php"><span class="quick-icon blue">▤</span><span><strong>Kelola Transaksi</strong><small>Tambah, tampilkan, ubah, dan hapus data pemesanan</small></span><b>&rarr;</b></a>
     <a class="quick-action" href="transaksi/transaksi-cetak.php" target="_blank"><span class="quick-icon purple">PDF</span><span><strong>Cetak Laporan</strong><small>Cetak seluruh data transaksi ke PDF</small></span><b>&rarr;</b></a>
     <a class="quick-action" href="index.php"><span class="quick-icon green">↗</span><span><strong>Lihat Website</strong><small>Buka halaman pengguna SportaSpace</small></span><b>&rarr;</b></a>
     <div class="notice-box"><strong>Informasi database</strong><p>Login dan registrasi tersimpan pada tabel users. CRUD kategori menggunakan tabel categories, sedangkan CRUD Bab 8 mengelola tabel transactions. Widget menghitung jumlah data dari database.</p></div>
    </section>
   </div>
  </main>
 </div>
</body>
</html>
