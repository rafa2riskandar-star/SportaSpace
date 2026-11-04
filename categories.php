<?php require __DIR__ . '/includes/init.php'; ?>
<!DOCTYPE html>
<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Kategori Olahraga &mdash; SportaSpace Admin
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
   <a class="side-link active" href="categories.php">
    <span>
     ◈
    </span>
    Kategori Olahraga
    <b>
     4
    </b>
   </a>
   <a class="side-link" href="transactions.php">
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
    <form action="logout.php" method="post">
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
      Kategori Olahraga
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
     Tabel dan formulir ini disiapkan sebagai rancangan data kategori. Tombol belum menyimpan atau mengubah data karena JavaScript belum digunakan.
    </div>
    <div class="page-heading">
     <div>
      <span class="eyebrow">
       DATA MASTER
      </span>
      <h1>
       Kategori Olahraga
      </h1>
      <p>
       Kelola daftar cabang olahraga yang tersedia di SportaSpace.
      </p>
     </div>
     <a class="btn btn-primary" href="#form-kategori">
      ＋ Tambah Kategori
     </a>
    </div>
    <section class="admin-card">
     <div class="table-toolbar">
      <div class="search-box">
       <span>
        &telrec;
       </span>
       <input aria-label="Cari kategori" placeholder="Cari kategori..." type="search"/>
      </div>
      <span class="table-count">
       4 kategori
      </span>
     </div>
     <div class="table-wrap">
      <table>
       <thead>
        <tr>
         <th>
          KATEGORI
         </th>
         <th>
          DESKRIPSI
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
          <span class="category-icon-cell">
           ⚽
          </span>
          <span class="table-main">
           Futsal
          </span>
         </td>
         <td>
          Lapangan sepak bola mini untuk permainan tim.
         </td>
         <td>
          <span class="status-badge status-lunas">
           Aktif
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit Futsal" class="action-btn" href="#form-kategori">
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
          <span class="category-icon-cell">
           🏸
          </span>
          <span class="table-main">
           Badminton
          </span>
         </td>
         <td>
          Lapangan bulutangkis untuk permainan tunggal dan ganda.
         </td>
         <td>
          <span class="status-badge status-lunas">
           Aktif
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit Badminton" class="action-btn" href="#form-kategori">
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
          <span class="category-icon-cell">
           🏀
          </span>
          <span class="table-main">
           Basket
          </span>
         </td>
         <td>
          Lapangan basket indoor maupun outdoor.
         </td>
         <td>
          <span class="status-badge status-lunas">
           Aktif
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit Basket" class="action-btn" href="#form-kategori">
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
          <span class="category-icon-cell">
           🎾
          </span>
          <span class="table-main">
           Tenis Lapangan
          </span>
         </td>
         <td>
          Lapangan tenis untuk latihan dan pertandingan.
         </td>
         <td>
          <span class="status-badge status-pending">
           Nonaktif
          </span>
         </td>
         <td>
          <div class="row-actions">
           <a aria-label="Edit Tenis Lapangan" class="action-btn" href="#form-kategori">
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
    <section class="admin-card form-preview" id="form-kategori">
     <div class="card-heading">
      <div>
       <h2>
        Form Kategori Olahraga
       </h2>
       <p>
        Contoh input untuk penambahan atau pengeditan kategori.
       </p>
      </div>
     </div>
     <form action="#form-kategori">
      <div class="dialog-form-grid">
       <label class="form-label">
        Nama Kategori
        <input class="control" placeholder="Contoh: Futsal" type="text"/>
       </label>
       <label class="form-label">
        Ikon / Emoji
        <input class="control" placeholder="⚽" type="text"/>
       </label>
       <label class="form-label form-label-full">
        Deskripsi
        <input class="control" placeholder="Deskripsi singkat kategori" type="text"/>
       </label>
       <label class="form-label form-label-full">
        Status
        <select class="control">
         <option>
          Aktif
         </option>
         <option>
          Nonaktif
         </option>
        </select>
       </label>
      </div>
      <div class="dialog-actions">
       <button class="btn btn-cancel" type="reset">
        Reset Form
       </button>
       <button class="btn btn-primary" type="submit">
        Simpan Kategori
       </button>
      </div>
     </form>
    </section>
   </main>
  </div>
 </body>
</html>
