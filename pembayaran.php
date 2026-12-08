<?php
require __DIR__ . '/includes/init.php';

$hargaSewa = 150000;
$totalBayar = $hargaSewa + BIAYA_ADMIN;

$pageTitle = 'Pembayaran — SportaSpace';
$pageDesc  = 'Ringkasan pemesanan dan metode pembayaran.';
$activeNav = 'detail';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="page-content" id="view-payment">
    <div class="container payment-container">
     <p class="breadcrumb">
      <a class="text-link" href="detail.php">
       &larr; Kembali ke Pemesanan
      </a>
     </p>
     <div class="payment-heading">
      <div>
       <span class="eyebrow">
        TINGGAL SELANGKAH LAGI
       </span>
       <h1>
        Pemesanan Lapangan
       </h1>
       <p>
        Selesaikan langkah pembayaran untuk mengamankan slot Anda.
       </p>
      </div>
      <div class="steps">
       <span class="step done">
        1
        <small>
         Konfirmasi
        </small>
       </span>
       <i>
       </i>
       <span class="step current">
        2
        <small>
         Pembayaran
        </small>
       </span>
       <i>
       </i>
       <span class="step">
        3
        <small>
         Selesai
        </small>
       </span>
      </div>
     </div>
     <div class="payment-layout">
      <div class="payment-main">
       <div class="panel">
        <h2>
         Detail Lapangan &amp; Jadwal
        </h2>
        <div class="payment-court">
         <div class="payment-court-img" style="background-image:url('https://images.unsplash.com/photo-1574629810360-7efbeste4a6a?auto=format&amp;fit=crop&amp;w=500&amp;q=80')">
         </div>
         <div>
          <span class="sport-pill">
           FUTSAL
          </span>
          <h3>
           Lapangan Futsal Permata
          </h3>
          <p>
           Kebayoran Baru, Jakarta Selatan
          </p>
         </div>
        </div>
               <?php if (sudahLogin()): ?>
       <p class="filter-note">Pesanan atas nama <strong><?= e(namaPengguna()) ?></strong>.</p>
       <?php else: ?>
       <p class="filter-note">Anda belum masuk. <a class="text-link" href="masuk.php">Masuk</a> agar nama tercatat di pesanan.</p>
       <?php endif; ?>
        <div class="payment-facts">
         <div>
          <span>
           Tanggal
          </span>
          <strong>
           Sabtu, 17 Oktober 2026
          </strong>
         </div>
         <div>
          <span>
           Waktu
          </span>
          <strong>
           16:00 - 17:00 WIB
          </strong>
         </div>
         <div>
          <span>
           Durasi
          </span>
          <strong>
           1 Jam
          </strong>
         </div>
        </div>
       </div>
       <div class="panel">
        <h2>
         Pilih Metode Pembayaran
        </h2>
        <label class="payment-option">
         <input checked="" name="paymentMethod" type="radio" value="bank"/>
         <span class="method-icon">
          ▤
         </span>
         <span>
          <strong>
           Transfer Bank / Virtual Account
          </strong>
          <small>
           BCA, BNI, BRI, Mandiri
          </small>
         </span>
         <span class="radio-dot">
         </span>
        </label>
        <label class="payment-option">
         <input name="paymentMethod" type="radio" value="ewallet"/>
         <span class="method-icon">
          ▣
         </span>
         <span>
          <strong>
           E-Wallet
          </strong>
          <small>
           GoPay, OVO, ShopeePay
          </small>
         </span>
         <span class="radio-dot">
         </span>
        </label>
        <label class="payment-option">
         <input name="paymentMethod" type="radio" value="card"/>
         <span class="method-icon">
          &rect;
         </span>
         <span>
          <strong>
           Kartu Kredit / Debit Online
          </strong>
          <small>
           Transaksi kartu secara online
          </small>
         </span>
         <span class="radio-dot">
         </span>
        </label>
       </div>
      </div>
      <aside class="panel order-panel">
       <h2>
        Rincian Pesanan
       </h2>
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
         <?= rupiah($totalBayar) ?>
        </strong>
       </div>
       <button class="btn btn-primary btn-block" id="btn-pay-now" type="button">
        Bayar Sekarang
        <span>
         &rarr;
        </span>
       </button>
       <div class="filter-note" id="payment-note">
        Pembayaran belum diproses.
       </div>
       <p class="secure-note">
        🔒 Tidak ada uang sungguhan yang diproses pada prototype ini.
       </p>
      </aside>
     </div>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
