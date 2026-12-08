<?php
require __DIR__ . '/includes/init.php';

// Jadwal dibaca dari data/jadwal.json (sumber yang sama dengan Fetch di script.js).
$jadwal = json_decode((string) file_get_contents(__DIR__ . '/data/jadwal.json'), true) ?: [];
$slotTerpilih = '16:00 - 17:00';
$hargaSewa    = 150000;
$ringkasan    = $hargaSewa + BIAYA_ADMIN;

$pageTitle = 'Pemesanan Lapangan — SportaSpace';
$pageDesc  = 'Pilih jadwal dan pesan lapangan olahraga.';
$activeNav = 'detail';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="page-content" id="view-booking">
    <div class="container">
     <p class="breadcrumb back-breadcrumb">
      <a class="text-link" href="katalog.php">
       &larr; Kembali ke Hasil Pencarian
      </a>
     </p>
     <div class="booking-layout">
      <section class="court-detail">
       <div class="detail-main-image" style="background-image:url('https://images.unsplash.com/photo-1574629810360-7efbeste4a6a?auto=format&amp;fit=crop&amp;w=1200&amp;q=85')">
       </div>
       <div class="detail-thumbnails">
        <div class="thumbnail thumb-a">
        </div>
        <div class="thumbnail thumb-b">
        </div>
        <div class="thumbnail thumb-c">
        </div>
        <div class="thumbnail thumb-d">
        </div>
       </div>
       <div class="detail-title-row">
        <div>
         <span class="sport-pill">
          FUTSAL
         </span>
         <h1>
          Lapangan Futsal Permata
         </h1>
         <div class="detail-meta">
          <span class="stars">
           &starf;&starf;&starf;&starf;&starf;
          </span>
          <strong>
           4.8
          </strong>
          <span>
           &bull;
          </span>
          <span>
           Kebayoran Baru, Jakarta Selatan
          </span>
         </div>
        </div>
       </div>
       <p class="detail-description">
        Nikmati kenyamanan bermain futsal di lapangan berstandar internasional. Menggunakan lantai vinyl yang empuk, pencahayaan yang baik, dan fasilitas pendukung yang nyaman.
       </p>
       <h3>
        Fasilitas Unggulan Lapangan
       </h3>
       <div class="facility-list">
        <span>
         ♧ Kamar Mandi / WC
        </span>
        <span>
         ▣ Parkir Mobil &amp; Motor
        </span>
        <span>
         ♧ Ruang Ganti
        </span>
       </div>
      </section>
      <aside class="schedule-panel">
       <span class="eyebrow">
        LANGKAH 1 DARI 2
       </span>
       <h2>
        Pilih Jadwal Anda
       </h2>
       <label class="form-label">
        Tanggal Pemesanan
        <input class="control" id="booking-date" type="date" value="2026-10-17"/>
       </label>
       <div class="slots-heading">
        <strong>
         Slot Waktu Tersedia
        </strong>
        <span>
         <i>
         </i>
         Bebas &nbsp;
         <b>
         </b>
         Penuh
        </span>
       </div>
       <div class="time-slots" id="time-slots">
<?php foreach ($jadwal as $slot): ?>
<?php
    $busy     = empty($slot['available']);
    $selected = !$busy && $slot['time'] === $slotTerpilih;
    $kelas    = 'time-slot' . ($busy ? ' busy' : '') . ($selected ? ' selected' : '');
    $label    = $busy ? 'Sudah Dibooking' : ($selected ? 'Pilihan Anda' : 'Tersedia');
?>
        <div class="<?= $kelas ?>"><?= e($slot['time']) ?>
         <small><?= $label ?></small>
        </div>
<?php endforeach; ?>
       </div>
       <div class="price-summary">
        <h3>
         Ringkasan Harga
        </h3>
        <div>
         <span>
          Sewa Lapangan (1 Jam)
         </span>
         <strong>
          <?= rupiah($hargaSewa) ?>
         </strong>
        </div>
        <div>
         <span>
          Biaya Layanan Admin
         </span>
         <strong>
          <?= rupiah(BIAYA_ADMIN) ?>
         </strong>
        </div>
        <div class="price-total">
         <span>
          Total Pembayaran
         </span>
         <strong>
          <?= rupiah($ringkasan) ?>
         </strong>
        </div>
       </div>
       <a class="btn btn-primary btn-block" href="pembayaran.php" id="booking-next">
        Lanjut ke Pembayaran
        <span>
         &rarr;
        </span>
       </a>
       <p class="secure-note">
        ♧ Periksa kembali tanggal dan waktu sebelum melanjutkan.
       </p>
      </aside>
     </div>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
