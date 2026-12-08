<?php
require_once __DIR__ . '/../includes/cek-login.php';

$q = trim((string) ($_GET['q'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));
$statusValid = ['Menunggu Pembayaran', 'Lunas', 'Dibatalkan'];
if (!in_array($statusFilter, $statusValid, true)) {
    $statusFilter = '';
}

$kataKunci = '%' . $q . '%';
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM transactions
     WHERE (? = '' OR nama_pelanggan LIKE ? OR nama_lapangan LIKE ? OR kategori LIKE ? OR CAST(id AS CHAR) LIKE ?)
       AND (? = '' OR status = ?)
     ORDER BY created_at DESC, id DESC"
);
mysqli_stmt_bind_param($stmt, 'sssssss', $q, $kataKunci, $kataKunci, $kataKunci, $kataKunci, $statusFilter, $statusFilter);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$transactions = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

$resultTotal = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM transactions');
$totalTransactions = (int) (mysqli_fetch_assoc($resultTotal)['total'] ?? 0);
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8"/>
 <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
 <title>Transaksi Pemesanan — SportaSpace Admin</title>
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
  <a class="side-link" href="../kategori/kategori.php"><span>◈</span>Kategori Olahraga</a>
  <a class="side-link active" href="transaksi.php"><span>▤</span>Transaksi<b><?= $totalTransactions ?></b></a>
  <div class="sidebar-bottom">
   <div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div>
   <a class="back-site" href="../index.php">&larr; Kembali ke Website</a>
   <form action="../logout.php" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"><button class="back-site logout-link" type="submit">Keluar</button></form>
  </div>
 </aside>
 <div class="admin-shell">
  <header class="admin-topbar"><div class="admin-crumb"><a href="../admin.php">Dashboard</a><span>/</span><strong>Transaksi Pemesanan</strong></div><div class="topbar-right"><span class="live-dot"></span><span>Terhubung dengan MySQL</span><div class="avatar">AD</div></div></header>
  <main class="admin-main">
   <?php if ($flash): ?><div class="alert <?= ($flash['tipe'] ?? '') === 'error' ? 'alert-error' : 'alert-success' ?>" role="status"><?= e($flash['pesan'] ?? '') ?></div><?php endif; ?>
   <div class="page-heading">
    <div><span class="eyebrow">DATA TRANSAKSI · CRUD BAB 8</span><h1>Transaksi Pemesanan</h1><p>Kelola data pemesanan lapangan yang tersimpan pada tabel <code>transactions</code>.</p></div>
    <div class="heading-actions"><a class="btn btn-cancel" href="transaksi-cetak.php" target="_blank">Cetak PDF</a><a class="btn btn-primary" href="transaksi-entry.php">＋ Tambah Transaksi</a></div>
   </div>
   <section class="admin-card">
    <div class="table-toolbar">
     <form class="search-box" action="transaksi.php" method="get"><span>⌕</span><input aria-label="Cari transaksi" name="q" placeholder="Cari ID, pelanggan, atau lapangan..." type="search" value="<?= e($q) ?>"/><button class="btn btn-primary" type="submit">Cari</button></form>
     <form action="transaksi.php" method="get"><input type="hidden" name="q" value="<?= e($q) ?>"/><select aria-label="Filter status" class="control compact-control" name="status" data-auto-submit><option value="">Semua Status</option><?php foreach ($statusValid as $status): ?><option value="<?= e($status) ?>" <?= $statusFilter === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select></form>
     <span class="table-count">Menampilkan <?= count($transactions) ?> dari <?= $totalTransactions ?> transaksi</span>
    </div>
    <div class="table-wrap"><table>
     <thead><tr><th>ID TRANSAKSI</th><th>PELANGGAN / LAPANGAN</th><th>JADWAL</th><th>TOTAL</th><th>STATUS</th><th>AKSI</th></tr></thead>
     <tbody>
      <?php if (!$transactions): ?><tr><td class="empty-table" colspan="6">Belum ada data transaksi. Silakan tambah transaksi terlebih dahulu.</td></tr><?php endif; ?>
      <?php foreach ($transactions as $data): ?>
      <?php $statusClass = $data['status'] === 'Lunas' ? 'status-lunas' : ($data['status'] === 'Dibatalkan' ? 'status-cancel' : 'status-pending'); ?>
      <tr>
       <td><span class="txn-id">SS-<?= str_pad((string) $data['id'], 4, '0', STR_PAD_LEFT) ?></span><span class="table-sub">Dibuat <?= e(date('d-m-Y', strtotime($data['created_at']))) ?></span></td>
       <td><span class="table-main"><?= e($data['nama_pelanggan']) ?></span><span class="table-sub"><?= e($data['nama_lapangan']) ?> · <?= e($data['kategori']) ?></span><span class="table-sub"><?= e($data['nomorhp']) ?></span></td>
       <td><span class="table-main"><?= e(date('d-m-Y', strtotime($data['tanggal']))) ?></span><span class="table-sub"><?= e($data['waktu']) ?> WIB · <?= e($data['lokasi']) ?></span></td>
       <td><span class="table-main"><?= e(rupiah((int) $data['harga'])) ?></span><span class="table-sub"><?= e($data['metode_pembayaran']) ?></span></td>
       <td><span class="status-badge <?= $statusClass ?>"><?= e($data['status']) ?></span></td>
       <td><div class="row-actions"><a aria-label="Edit transaksi" class="action-btn" href="transaksi-edit.php?id=<?= (int) $data['id'] ?>">✎</a><a aria-label="Hapus transaksi" class="action-btn delete" href="transaksi-hapus.php?id=<?= (int) $data['id'] ?>">⌫</a></div></td>
      </tr>
      <?php endforeach; ?>
     </tbody>
    </table></div>
   </section>
  </main>
 </div>
</body>
</html>
