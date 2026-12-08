<?php
/** footer.php — footer situs publik + script.js + notifikasi flash dari session. */
$flash = ambilFlash();
?>
  <footer class="site-footer">
   <div class="container footer-top">
    <div class="footer-about">
     <a class="brand brand-footer" href="index.php">
      <span class="brand-mark">S</span>
      <span>Sporta<span class="brand-light">Space</span></span>
     </a>
     <p>Platform untuk memesan dan menyewa berbagai macam lapangan olahraga berkualitas secara praktis.</p>
    </div>
    <div class="footer-column">
     <h4>Olahraga</h4>
     <a href="katalog.php">Futsal</a>
     <a href="katalog.php">Badminton</a>
     <a href="katalog.php">Basket</a>
     <a href="katalog.php">Tenis Lapangan</a>
    </div>
    <div class="footer-column">
     <h4>Tentang Kami</h4>
     <a href="index.php">Kemitraan</a>
     <a href="index.php">Karir</a>
     <a href="index.php">Hubungi Kami</a>
     <a href="admin.php">Dashboard Admin &nearrow;</a>
    </div>
   </div>
   <div class="container footer-bottom">
    <span>&copy; <?= date('Y') ?> SportaSpace. Hak Cipta Dilindungi.</span>
    <div>
     <a href="index.php">Syarat &amp; Ketentuan</a>
     <a href="index.php">Kebijakan Privasi</a>
    </div>
   </div>
  </footer>
  <script src="script.js"></script>
<?php if ($flash): ?>
  <script>
   showToast(<?= json_encode($flash['pesan'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>, <?= json_encode($flash['tipe']) ?>);
  </script>
<?php endif; ?>
 </body>
</html>
