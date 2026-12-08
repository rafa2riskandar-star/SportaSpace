<?php
require_once __DIR__ . '/../includes/cek-login.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$transaksi = $id ? ambilTransaksi($koneksi, (int) $id) : null;
if (!$transaksi) {
    setFlash('Data transaksi tidak ditemukan.', 'error');
    redirect('transaksi.php');
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/><title>Hapus Transaksi — SportaSpace</title><link href="../styles.css" rel="stylesheet"/><link href="../admin.css" rel="stylesheet"/> <script src="../admin.js" defer></script>
</head>
<body class="admin-body">
 <aside class="admin-sidebar"><a class="brand admin-brand" href="../index.php"><span class="brand-mark">S</span><span>Sporta<span class="brand-light">Space</span></span></a><p class="sidebar-label">MENU UTAMA</p><a class="side-link" href="../admin.php"><span>▦</span>Dashboard</a><a class="side-link" href="../kategori/kategori.php"><span>◈</span>Kategori Olahraga</a><a class="side-link active" href="transaksi.php"><span>▤</span>Transaksi</a><div class="sidebar-bottom"><div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div><a class="back-site" href="../index.php">&larr; Kembali ke Website</a></div></aside>
 <div class="admin-shell"><header class="admin-topbar"><div class="admin-crumb"><a href="../admin.php">Dashboard</a><span>/</span><a href="transaksi.php">Transaksi</a><span>/</span><strong>Hapus Data</strong></div><div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span></div></header>
 <main class="admin-main"><div class="page-heading"><div><span class="eyebrow">DELETE · HAPUS</span><h1>Hapus Transaksi</h1><p>Pastikan data yang dipilih sudah benar.</p></div></div>
  <section class="admin-card form-preview"><h2>Yakin ingin menghapus transaksi SS-<?= str_pad((string) $transaksi['id'], 4, '0', STR_PAD_LEFT) ?>?</h2><p>Data pemesanan milik <strong><?= e($transaksi['nama_pelanggan']) ?></strong> untuk <?= e($transaksi['nama_lapangan']) ?> akan dihapus dari database.</p>
   <form action="transaksi-proses.php" method="post" data-confirm="Hapus transaksi ini secara permanen?"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"/><input type="hidden" name="id" value="<?= (int) $transaksi['id'] ?>"/><div class="dialog-actions"><a class="btn btn-cancel" href="transaksi.php">Batal</a><button class="btn btn-primary btn-delete" type="submit" name="hapus">Ya, Hapus Data</button></div></form>
  </section>
 </main></div>
</body></html>
