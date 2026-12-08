<?php
require __DIR__ . '/includes/init.php';

$pageTitle = 'SportaSpace — Beranda';
$pageDesc  = 'Cari dan pesan lapangan olahraga di SportaSpace.';
$activeNav = 'index';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="page-content" id="view-home">
    <div class="hero">
     <div class="hero-overlay">
     </div>
     <div class="container hero-content">
      <span class="eyebrow eyebrow-light">
       <span class="eyebrow-dot">
       </span>
       MAIN BARENG, LEBIH GAMPANG
      </span>
      <h1>
       Booking Lapangan Olahraga
       <br/>
       <span>
        Bebas Ribet!
       </span>
      </h1>
      <p>
       Temukan dan pesan lapangan futsal, badminton, basket, dan tenis terdekat secara praktis.
      </p>
      <div class="search-panel">
       <label class="search-field">
        <span class="field-label">
         Olahraga
        </span>
        <select aria-label="Pilih olahraga" id="filter-sport">
         <option value="all">Semua Cabang</option>
         <option value="futsal">Futsal</option>
         <option value="basket">Basket</option>
         <option value="badminton">Badminton</option>
         <option value="tenis">Tenis Lapangan</option>
        </select>
       </label>
       <label class="search-field">
        <span class="field-label">
         Lokasi Kota
        </span>
        <select aria-label="Pilih kota" id="filter-city">
         <option value="Jakarta Selatan">Jakarta Selatan</option>
         <option value="Jakarta Pusat">Jakarta Pusat</option>
         <option value="Bandung">Bandung</option>
         <option value="Surabaya">Surabaya</option>
         <option value="Yogyakarta">Yogyakarta</option>
        </select>
       </label>
       <label class="search-field">
        <span class="field-label">
         Pilih Tanggal
        </span>
        <input aria-label="Pilih tanggal" id="filter-date" type="date" value="2026-10-17"/>
       </label>
       <button class="btn btn-primary search-btn" id="btn-search" type="button">
        <span>
         &telrec;
        </span>
        Cari Lapangan
       </button>
      </div>
      <div class="hero-trust">
       <span>
        &checkmark; Pilihan lapangan terkurasi
       </span>
       <span>
        &checkmark; Pemesanan praktis
       </span>
       <span>
        &checkmark; Jadwal lebih jelas
       </span>
      </div>
     </div>
    </div>
    
        <?php if (sudahLogin()): ?>
    <div class="container">
     <div class="welcome-strip" role="status">
      <span>👋 Selamat datang kembali, <strong><?= e(namaPengguna()) ?></strong>! Siap main hari ini?</span>
      <a class="text-link" href="pemesanan.php">Buat pemesanan &rarr;</a>
     </div>
    </div>
    <?php endif; ?>
    <div class="container" id="container-hasil" style="margin-top: 20px;"></div>

    <section class="section container">
     <div class="section-heading">
      <div>
       <span class="eyebrow">
        PILIHAN KOMUNITAS
       </span>
       <h2>
        Rekomendasi Lapangan Terpopuler
       </h2>
       <p>
        Pilihan terbaik dengan fasilitas lengkap dan rating tinggi dari komunitas olahraga.
       </p>
      </div>
      <a class="text-link" href="katalog.php">
       Lihat Semua
       <span>
        &rarr;
       </span>
      </a>
     </div>
     <div class="court-grid" id="court-grid">
<?php foreach (lapanganDenganFlag('populer') as $court): ?>
<?php include __DIR__ . '/includes/court_card.php'; ?>
<?php endforeach; ?>
     </div>
    </section>
    <section class="benefit-band">
     <div class="container benefit-grid">
      <div class="benefit">
       <span class="benefit-icon">
        &telrec;
       </span>
       <div>
        <h3>
         Mudah Dicari
        </h3>
        <p>
         Temukan lapangan sesuai olahraga dan lokasi.
        </p>
       </div>
      </div>
      <div class="benefit">
       <span class="benefit-icon">
        ▦
       </span>
       <div>
        <h3>
         Jadwal Transparan
        </h3>
        <p>
         Lihat slot waktu sebelum melakukan booking.
        </p>
       </div>
      </div>
      <div class="benefit">
       <span class="benefit-icon">
        &checkmark;
       </span>
       <div>
        <h3>
         Pesan dengan Nyaman
        </h3>
        <p>
         Ringkasan biaya ditampilkan sejak awal.
        </p>
       </div>
      </div>
     </div>
    </section>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
