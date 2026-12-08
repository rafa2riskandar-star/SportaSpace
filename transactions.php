<?php require __DIR__ . '/includes/init.php';
wajibAdmin(); ?>
<!DOCTYPE html>
<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Transaksi Pemesanan &mdash; SportaSpace Admin
  </title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
  <link href="styles.css" rel="stylesheet"/>
  <link href="admin.css" rel="stylesheet"/>
 </head>
 <body class="admin-body">
  <aside class="admin-sidebar">
   <a class="brand admin-brand" href="index.php">
    <span class="brand-mark">
     S
    </span>
    <span>
     Sporta
     <span class="brand-light">
      Space
     </span>
    </span>
   </a>
   <p class="sidebar-label">
    MENU UTAMA
   </p>
   <a class="side-link" href="admin.php">
    <span>
     ▦
    </span>
    Dashboard
   </a>
   <a class="side-link" href="kategori/kategori.php">
    <span>
     ◈
    </span>
    Kategori Olahraga
    <b>
     4
    </b>
   </a>
   <a class="side-link active" href="transactions.php">
    <span>
     ▤
    </span>
    Transaksi
    <b>
     4
    </b>
   </a>
   <div class="sidebar-bottom">
    <div class="admin-user">
     <div class="avatar">
      AD
     </div>
     <div>
      <strong>
       Admin SportaSpace
      </strong>
      <small>
       Administrator
      </small>
     </div>
    </div>
    <a class="back-site" href="index.php">
     &larr; Kembali ke Website
    </a>
    <?php if (sudahLogin()): ?>
    <form action="logout.php" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
     <button class="back-site logout-link" type="submit">Keluar (<?= e(namaPengguna()) ?>)</button>
    </form>
    <?php endif; ?>
   </div>
  </aside>
  <div class="admin-shell">
   <header class="admin-topbar">
    <div class="admin-crumb">
     <a href="admin.php">
      Dashboard
     </a>
     <span>
      /
     </span>
     <strong>
      Transaksi Pemesanan
     </strong>
    </div>
    <div class="topbar-right">
     <span class="live-dot">
     </span>
     <span>
      Prototype tampilan statis
     </span>
     <div class="avatar">
      AD
     </div>
    </div>
   </header>
   <main class="admin-main">
    <div class="prototype-label">
     Tabel transaksi dan formulir di bawah merupakan rancangan antarmuka. Data tidak akan tersimpan atau berubah sampai fitur CRUD ditambahkan.
    </div>
    <div class="page-heading">
     <div>
      <span class="eyebrow">
       DATA TRANSAKSI
      </span>
      <h1>
       Transaksi Pemesanan
      </h1>
      <p>
       Pantau dan kelola data pemesanan lapangan.
      </p>
     </div>
     <a class="btn btn-primary" href="#form-transaksi">
      ＋ Tambah Transaksi
     </a>
    </div>
    <section class="admin-card">
     <div class="table-toolbar">
      <div class="search-box">
       <span>
        &telrec;
       </span>
       <input aria-label="Cari transaksi" placeholder="Cari ID, pelanggan, atau lapangan..." type="search"/>
      </div>
      <select aria-label="Filter status" class="control compact-control">
       <option>
        Semua Status
       </option>
       <option>
        Menunggu Pembayaran
       </option>
       <option>
        Lunas
       </option>
       <option>
        Dibatalkan
       </option>
      </select>
      <span class="table-count">
       4 transaksi
      </span>
     </div>
     <div class="table-wrap">
      <table>
       <thead>
        <tr>
         <th>
          ID TRANSAKSI
         </th>
         <th>
          PELANGGAN / LAPANGAN
         </th>
         <th>
          JADWAL
         </th>
         <th>
          TOTAL
         </th>
         <th>
          STATUS
         </th>
         <th>
          AKSI
         </th>
        </tr>
       </thead>
       <tbody>
        <tr>
         <td>
          <span class="txn-id">
           SS-1024
          </span>
          <span class="table-sub">
           14 Okt 2026
          </span>
         </td>
         <td>
          <span class="table-main">
           Andi Pratama
          </span>
          <span class="table-sub">
           Lapangan Futsal Permata &middot; Futsal
          </span>
         </td>
         <td>
          <span class="table-main">
           17 Okt 2026
          </span>
          <span class="table-sub">
           16:00 - 17:00 WIB
          </span>
         </td>
         <td>
          <span class="table-main">
           Rp 155.000
          </span>
          <span class="table-sub">
           Transfer Bank
          </span>
         </td>
         <td>
          <span class="status-badge status-lunas">
           Lunas
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit transaksi SS-1024" class="action-btn" href="#form-transaksi">
            ✎
           </a>
           <span class="action-btn delete" title="Tombol hapus untuk rancangan">
            ⌫
           </span>
          </div>
         </td>
        </tr>
        <tr>
         <td>
          <span class="txn-id">
           SS-1023
          </span>
          <span class="table-sub">
           14 Okt 2026
          </span>
         </td>
         <td>
          <span class="table-main">
           Nadia Putri
          </span>
          <span class="table-sub">
           Sinar Badminton Hall &middot; Badminton
          </span>
         </td>
         <td>
          <span class="table-main">
           18 Okt 2026
          </span>
          <span class="table-sub">
           10:00 - 11:00 WIB
          </span>
         </td>
         <td>
          <span class="table-main">
           Rp 85.000
          </span>
          <span class="table-sub">
           E-Wallet
          </span>
         </td>
         <td>
          <span class="status-badge status-pending">
           Menunggu
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit transaksi SS-1023" class="action-btn" href="#form-transaksi">
            ✎
           </a>
           <span class="action-btn delete" title="Tombol hapus untuk rancangan">
            ⌫
           </span>
          </div>
         </td>
        </tr>
        <tr>
         <td>
          <span class="txn-id">
           SS-1022
          </span>
          <span class="table-sub">
           13 Okt 2026
          </span>
         </td>
         <td>
          <span class="table-main">
           Bima Saputra
          </span>
          <span class="table-sub">
           Elite Basketball Arena &middot; Basket
          </span>
         </td>
         <td>
          <span class="table-main">
           19 Okt 2026
          </span>
          <span class="table-sub">
           19:00 - 20:00 WIB
          </span>
         </td>
         <td>
          <span class="table-main">
           Rp 205.000
          </span>
          <span class="table-sub">
           Kartu Debit
          </span>
         </td>
         <td>
          <span class="status-badge status-lunas">
           Lunas
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit transaksi SS-1022" class="action-btn" href="#form-transaksi">
            ✎
           </a>
           <span class="action-btn delete" title="Tombol hapus untuk rancangan">
            ⌫
           </span>
          </div>
         </td>
        </tr>
        <tr>
         <td>
          <span class="txn-id">
           SS-1021
          </span>
          <span class="table-sub">
           13 Okt 2026
          </span>
         </td>
         <td>
          <span class="table-main">
           Citra Maharani
          </span>
          <span class="table-sub">
           Golden Futsal Arena &middot; Futsal
          </span>
         </td>
         <td>
          <span class="table-main">
           16 Okt 2026
          </span>
          <span class="table-sub">
           15:00 - 16:00 WIB
          </span>
         </td>
         <td>
          <span class="table-main">
           Rp 145.000
          </span>
          <span class="table-sub">
           Transfer Bank
          </span>
         </td>
         <td>
          <span class="status-badge status-cancel">
           Dibatalkan
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit transaksi SS-1021" class="action-btn" href="#form-transaksi">
            ✎
           </a>
           <span class="action-btn delete" title="Tombol hapus untuk rancangan">
            ⌫
           </span>
          </div>
         </td>
        </tr>
       </tbody>
      </table>
     </div>
    </section>
    <section class="admin-card form-preview" id="form-transaksi">
     <div class="card-heading">
      <div>
       <h2>
        Form Transaksi Pemesanan
       </h2>
       <p>
        Contoh input untuk menambahkan atau mengubah transaksi.
       </p>
      </div>
     </div>
     <form action="#form-transaksi">
      <div class="dialog-form-grid">
       <label class="form-label">
        Nama Pelanggan
        <input class="control" placeholder="Nama pelanggan" type="text"/>
       </label>
       <label class="form-label">
        Nama Lapangan
        <input class="control" placeholder="Nama lapangan" type="text"/>
       </label>
       <label class="form-label">
        Cabang Olahraga
        <select class="control">
         <option>
          Futsal
         </option>
         <option>
          Badminton
         </option>
         <option>
          Basket
         </option>
         <option>
          Tenis Lapangan
         </option>
        </select>
       </label>
       <label class="form-label">
        Lokasi Lapangan
        <input class="control" placeholder="Kota / lokasi" type="text"/>
       </label>
       <label class="form-label">
        Tanggal Booking
        <input class="control" type="date"/>
       </label>
       <label class="form-label">
        Waktu Booking
        <input class="control" placeholder="16:00 - 17:00" type="text"/>
       </label>
       <label class="form-label">
        Total Pembayaran (Rp)
        <input class="control" min="0" placeholder="155000" step="1000" type="number"/>
       </label>
       <label class="form-label">
        Metode Pembayaran
        <select class="control">
         <option>
          Belum dipilih
         </option>
         <option>
          Transfer Bank / Virtual Account
         </option>
         <option>
          E-Wallet
         </option>
         <option>
          Kartu Kredit / Debit Online
         </option>
        </select>
       </label>
       <label class="form-label form-label-full">
        Status Transaksi
        <select class="control">
         <option>
          Menunggu Pembayaran
         </option>
         <option>
          Lunas
         </option>
         <option>
          Dibatalkan
         </option>
        </select>
       </label>
      </div>
      <div class="dialog-actions">
       <button class="btn btn-cancel" type="reset">
        Reset Form
       </button>
       <button class="btn btn-primary" type="submit">
        Simpan Transaksi
       </button>
      </div>
     </form>
    </section>
   </main>
  </div>
 </body>
</html>
