<?php
require_once __DIR__ . '/../includes/cek-login.php';
$flash = ambilFlash();
$kategoriResult = mysqli_query($koneksi, 'SELECT nama FROM categories WHERE status = "Aktif" ORDER BY nama');
$kategoriList = mysqli_fetch_all($kategoriResult, MYSQLI_ASSOC);
$metodeList = ['Transfer Bank / Virtual Account', 'E-Wallet', 'Kartu Kredit / Debit Online', 'Tunai'];
$statusList = ['Menunggu Pembayaran', 'Lunas', 'Dibatalkan'];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/><title>Tambah Transaksi — SportaSpace</title><link href="../styles.css" rel="stylesheet"/><link href="../admin.css" rel="stylesheet"/> <script src="../admin.js" defer></script>
</head>
<body class="admin-body">
 <aside class="admin-sidebar"><a class="brand admin-brand" href="../index.php"><span class="brand-mark">S</span><span>Sporta<span class="brand-light">Space</span></span></a><p class="sidebar-label">MENU UTAMA</p><a class="side-link" href="../admin.php"><span>▦</span>Dashboard</a><a class="side-link" href="../kategori/kategori.php"><span>◈</span>Kategori Olahraga</a><a class="side-link active" href="transaksi.php"><span>▤</span>Transaksi</a><div class="sidebar-bottom"><div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div><a class="back-site" href="../index.php">&larr; Kembali ke Website</a></div></aside>
 <div class="admin-shell"><header class="admin-topbar"><div class="admin-crumb"><a href="../admin.php">Dashboard</a><span>/</span><a href="transaksi.php">Transaksi</a><span>/</span><strong>Tambah Data</strong></div><div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span></div></header>
 <main class="admin-main"><?php if ($flash): ?><div class="alert alert-error" role="alert"><?= e($flash['pesan']) ?></div><?php endif; ?>
  <div class="page-heading"><div><span class="eyebrow">CREATE · INSERT</span><h1>Tambah Transaksi</h1><p>Masukkan informasi pemesanan lapangan.</p></div><a class="btn btn-cancel" href="transaksi.php">Kembali</a></div>
  <section class="admin-card form-preview"><form action="transaksi-proses.php" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"/>
   <div class="dialog-form-grid">
    <label class="form-label">Nama Pelanggan<input class="control" name="nama_pelanggan" maxlength="100" required placeholder="Nama pelanggan"/></label>
    <label class="form-label">Nomor HP<input class="control" name="nomorhp" maxlength="20" required placeholder="08xxxxxxxxxx"/></label>
    <label class="form-label">Nama Lapangan<input class="control" name="nama_lapangan" maxlength="100" required placeholder="Contoh: Sporta Futsal Arena"/></label>
    <label class="form-label">Kategori Olahraga<select class="control" name="kategori" required><option value="">Pilih kategori</option><?php foreach ($kategoriList as $kategori): ?><option value="<?= e($kategori['nama']) ?>"><?= e($kategori['nama']) ?></option><?php endforeach; ?><?php if (!$kategoriList): ?><option value="Futsal">Futsal</option><option value="Badminton">Badminton</option><option value="Basket">Basket</option><?php endif; ?></select></label>
    <label class="form-label form-label-full">Lokasi Lapangan<input class="control" name="lokasi" maxlength="150" required placeholder="Kota / alamat lapangan"/></label>
    <label class="form-label">Tanggal Booking<input class="control" name="tanggal" type="date" required value="<?= date('Y-m-d') ?>"/></label>
    <label class="form-label">Waktu Booking<input class="control" name="waktu" maxlength="30" required placeholder="16:00 - 17:00"/></label>
    <label class="form-label">Total Pembayaran (Rp)<input class="control" name="harga" type="number" min="0" step="1000" required placeholder="150000"/></label>
    <label class="form-label">Metode Pembayaran<select class="control" name="metode_pembayaran" required><option value="">Pilih metode</option><?php foreach ($metodeList as $metode): ?><option value="<?= e($metode) ?>"><?= e($metode) ?></option><?php endforeach; ?></select></label>
    <label class="form-label form-label-full">Status Transaksi<select class="control" name="status" required><?php foreach ($statusList as $status): ?><option value="<?= e($status) ?>" <?= $status === 'Menunggu Pembayaran' ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select></label>
   </div><div class="dialog-actions"><a class="btn btn-cancel" href="transaksi.php">Batal</a><button class="btn btn-primary" type="submit" name="simpan">Simpan Transaksi</button></div>
  </form></section>
 </main></div>
</body></html>
