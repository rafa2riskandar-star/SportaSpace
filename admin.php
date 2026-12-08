<?php require __DIR__ . '/includes/init.php'; require_once __DIR__ . '/includes/db.php'; wajibAdmin(); $totalSports = (int) db()->query('SELECT COUNT(*) FROM sports')->fetchColumn(); ?>
<!DOCTYPE html>
<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Dashboard Admin &mdash; SportaSpace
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
   <a class="side-link active" href="admin.php">
    <span>
     ▦
    </span>
    Dashboard
   </a>
   <a class="side-link" href="categories.php">
    <span>
     ◈
    </span>
    Kategori Olahraga
    <b>
     <?= $totalSports ?>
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
       <?= e(namaPengguna()) ?>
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
     Dashboard
     <span>
      /
     </span>
     <strong>
      Ringkasan
     </strong>
    </div>
    <div class="topbar-right">
     <span class="live-dot">
     </span>
     <span>
      Dashboard administrator
     </span>
     <div class="avatar">
      AD
     </div>
    </div>
   </header>
   <main class="admin-main">
    <div class="prototype-label">
     Pengelolaan data kategori olahraga tersedia melalui menu Kategori Olahraga.
    </div>
    <div class="page-heading">
     <div>
      <span class="eyebrow">
       RINGKASAN SISTEM
      </span>
      <h1>
       Dashboard
      </h1>
      <p>
       Selamat datang kembali! Berikut ringkasan aktivitas SportaSpace.
      </p>
     </div>
     <span class="date-chip">
      <?= date('d/m/Y') ?>
     </span>
    </div>
    <div class="stats-grid">
     <article class="stat-card">
      <div class="stat-top">
       <span>
        Total Kategori
       </span>
       <span class="stat-icon green">
        ◈
       </span>
      </div>
      <strong>
       <?= $totalSports ?>
      </strong>
      <small>
       <i class="tiny-status green-dot">
       </i>
       Kategori olahraga aktif
      </small>
     </article>
     <article class="stat-card">
      <div class="stat-top">
       <span>
        Total Pemesanan
       </span>
       <span class="stat-icon blue">
        ▤
       </span>
      </div>
      <strong>
       24
      </strong>
      <small>
       <i class="tiny-status blue-dot">
       </i>
       Contoh transaksi tercatat
      </small>
     </article>
     <article class="stat-card">
      <div class="stat-top">
       <span>
        Menunggu Pembayaran
       </span>
       <span class="stat-icon orange">
        ◷
       </span>
      </div>
      <strong>
       6
      </strong>
      <small>
       <i class="tiny-status orange-dot">
       </i>
       Perlu dipantau
      </small>
     </article>
     <article class="stat-card">
      <div class="stat-top">
       <span>
        Pendapatan Lunas
       </span>
       <span class="stat-icon purple">
        &nearrow;
       </span>
      </div>
      <strong>
       Rp 3,6 jt
      </strong>
      <small>
       <i class="tiny-status purple-dot">
       </i>
       Contoh transaksi lunas
      </small>
     </article>
    </div>
    <div class="admin-content-grid">
     <section class="admin-card">
      <div class="card-heading">
       <div>
        <h2>
         Transaksi Terbaru
        </h2>
        <p>
         Contoh aktivitas pemesanan yang masuk ke sistem.
        </p>
       </div>
       <a class="text-link" href="transactions.php">
        Lihat Semua &rarr;
       </a>
      </div>
      <div class="table-wrap">
       <table>
        <thead>
         <tr>
          <th>
           ID TRANSAKSI
          </th>
          <th>
           PELANGGAN
          </th>
          <th>
           LAPANGAN
          </th>
          <th>
           TOTAL
          </th>
          <th>
           STATUS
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
            Futsal
           </span>
          </td>
          <td>
           <span class="table-main">
            Lapangan Futsal Permata
           </span>
           <span class="table-sub">
            Jakarta Selatan
           </span>
          </td>
          <td>
           <span class="table-main">
            Rp 155.000
           </span>
          </td>
          <td>
           <span class="status-badge status-lunas">
            Lunas
           </span>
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
            Badminton
           </span>
          </td>
          <td>
           <span class="table-main">
            Sinar Badminton Hall
           </span>
           <span class="table-sub">
            Jakarta Selatan
           </span>
          </td>
          <td>
           <span class="table-main">
            Rp 85.000
           </span>
          </td>
          <td>
           <span class="status-badge status-pending">
            Menunggu
           </span>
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
            Basket
           </span>
          </td>
          <td>
           <span class="table-main">
            Elite Basketball Arena
           </span>
           <span class="table-sub">
            Cilandak
           </span>
          </td>
          <td>
           <span class="table-main">
            Rp 205.000
           </span>
          </td>
          <td>
           <span class="status-badge status-lunas">
            Lunas
           </span>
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
            Futsal
           </span>
          </td>
          <td>
           <span class="table-main">
            Golden Futsal Arena
           </span>
           <span class="table-sub">
            Mampang Prapatan
           </span>
          </td>
          <td>
           <span class="table-main">
            Rp 145.000
           </span>
          </td>
          <td>
           <span class="status-badge status-cancel">
            Dibatalkan
           </span>
          </td>
         </tr>
        </tbody>
       </table>
      </div>
     </section>
     <section class="admin-card quick-card">
      <div class="card-heading">
       <div>
        <h2>
         Akses Cepat
        </h2>
        <p>
         Buka bagian pengelolaan website.
        </p>
       </div>
      </div>
      <a class="quick-action" href="categories.php">
       <span class="quick-icon green">
        ◈
       </span>
       <span>
        <strong>
         Kategori Olahraga
        </strong>
        <small>
         Kelola <?= $totalSports ?> kategori olahraga
        </small>
       </span>
       <b>
        &rarr;
       </b>
      </a>
      <a class="quick-action" href="transactions.php">
       <span class="quick-icon blue">
        ▤
       </span>
       <span>
        <strong>
         Transaksi Pemesanan
        </strong>
        <small>
         Lihat data pemesanan contoh
        </small>
       </span>
       <b>
        &rarr;
       </b>
      </a>
      <a class="quick-action" href="index.php">
       <span class="quick-icon purple">
        &nearrow;
       </span>
       <span>
        <strong>
         Lihat Website
        </strong>
        <small>
         Buka halaman pengguna SportaSpace
        </small>
       </span>
       <b>
        &rarr;
       </b>
      </a>
      <div class="notice-box">
       <strong>
        Pengelolaan kategori
       </strong>
       <p>
        Data kategori olahraga dikelola melalui database pada menu Kategori Olahraga. Menu transaksi masih berupa tampilan contoh.
       </p>
      </div>
     </section>
    </div>
   </main>
  </div>
 </body>
</html>
