<?php
require __DIR__ . '/includes/init.php';

$pageTitle = 'Katalog Lapangan — SportaSpace';
$pageDesc  = 'Katalog lapangan olahraga SportaSpace.';
$activeNav = 'katalog';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="page-content" id="view-catalog">
    <div class="catalog-top">
     <div class="container">
      <p class="breadcrumb">
       <a href="index.php">
        Beranda
       </a>
       <span>
        &rsaquo;
       </span>
       Katalog Lapangan
      </p>
      <h1>
       Temukan Lapangan Favoritmu
      </h1>
      <p>
       Pilih tempat terbaik untuk pertandingan berikutnya.
      </p>
     </div>
    </div>
    <div class="container catalog-layout">
     <aside class="filter-panel">
      <div class="filter-heading">
       <h3>
        Filter &amp; Saring
       </h3>
       <a class="text-link" href="katalog.php">
        Reset
       </a>
      </div>
      <label class="form-label">
       Cabang Olahraga
       <select class="control">
        <option>
         Semua Cabang
        </option>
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
       Lokasi Kota
       <select class="control">
        <option>
         Semua Kota
        </option>
        <option>
         Jakarta Selatan
        </option>
        <option>
         Jakarta Pusat
        </option>
        <option>
         Bandung
        </option>
        <option>
         Surabaya
        </option>
       </select>
      </label>
      <div class="form-label">
       Kisaran Harga per Jam
       <div class="range-row">
        <span>
         Rp 50rb
        </span>
        <strong>
         Rp 300rb
        </strong>
       </div>
       <input aria-label="Kisaran harga" max="300000" min="50000" type="range" value="300000"/>
      </div>
      <div class="filter-note">
       <span>
        ⓘ
       </span>
       Filter ini merupakan tampilan prototype. Penyaringan data ditambahkan pada tahap berikutnya.
      </div>
     </aside>
     <section class="catalog-results">
      <div class="results-heading">
       <div>
        <h2>
         Hasil Pencarian
        </h2>
        <p>
         Menampilkan 6 lapangan pilihan di Jakarta Selatan
        </p>
       </div>
       <label class="sort-label">
        Urutkan
        <select class="control">
         <option>
          Paling Populer
         </option>
         <option>
          Harga Terendah
         </option>
         <option>
          Harga Tertinggi
         </option>
        </select>
       </label>
      </div>
      <div class="court-grid catalog-grid">
<?php foreach (lapanganDenganFlag('katalog') as $court): ?>
<?php include __DIR__ . '/includes/court_card.php'; ?>
<?php endforeach; ?>
     </div>
     </section>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
