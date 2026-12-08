<?php
/** Satu kartu lapangan. Variabel yang dibutuhkan: $court (satu elemen array $lapangan). */
?>
      <article class="court-card" data-sport="<?= e($court['olahraga']) ?>">
       <div class="court-image" style="background-image:url('<?= e($court['gambar']) ?>')"></div>
       <div class="court-body">
        <span class="sport-pill"><?= e($court['label']) ?></span>
        <h3><?= e($court['nama']) ?></h3>
        <div class="court-location">&target; <?= e($court['lokasi']) ?></div>
        <div class="court-rating">
         <span class="stars"><?= bintang($court['rating']) ?></span>
         <strong><?= number_format($court['rating'], 1) ?></strong>
        </div>
       </div>
       <div class="court-foot">
        <div>
         <span class="price-caption">Harga Mulai</span>
         <span class="court-price"><?= rupiah($court['harga']) ?></span>
         <span class="per-hour">/ jam</span>
        </div>
        <a class="btn btn-primary btn-small" href="detail.php">Detail &amp; Booking</a>
       </div>
      </article>
