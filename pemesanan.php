<?php
require __DIR__ . '/includes/init.php';

/* ------------------------------------------------------------------ */
/* Form Pemesanan Lapangan — validasi if/else + fungsi hitungTotal()   */
/* ------------------------------------------------------------------ */

$errors = [];
$hasil  = null;      // diisi hanya jika semua validasi lolos
$old    = [
    'nama'    => sudahLogin() ? namaPengguna() : '',
    'lapangan' => '',
    'tanggal' => '',
    'jumlah'  => '',
    'harga'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Ambil input (trim membuang spasi di awal/akhir)
    $old['nama']     = trim($_POST['nama'] ?? '');
    $old['lapangan'] = trim($_POST['lapangan'] ?? '');
    $old['tanggal']  = trim($_POST['tanggal'] ?? '');
    $old['jumlah']   = trim($_POST['jumlah'] ?? '');
    $old['harga']    = trim($_POST['harga'] ?? '');

    // 2) Validasi — SEMUA field wajib diisi
    if ($old['nama'] === '') {
        $errors['nama'] = 'Nama pemesan wajib diisi.';
    }

    if ($old['lapangan'] === '') {
        $errors['lapangan'] = 'Lapangan wajib dipilih.';
    } elseif (!in_array($old['lapangan'], array_column($lapangan, 'nama'), true)) {
        $errors['lapangan'] = 'Lapangan yang dipilih tidak tersedia.';
    }

    if ($old['tanggal'] === '') {
        $errors['tanggal'] = 'Tanggal main wajib diisi.';
    } else {
        $tgl = DateTime::createFromFormat('!Y-m-d', $old['tanggal']);
        if (!$tgl || $tgl->format('Y-m-d') !== $old['tanggal']) {
            $errors['tanggal'] = 'Format tanggal tidak valid.';
        } elseif ($old['tanggal'] < date('Y-m-d')) {
            $errors['tanggal'] = 'Tanggal main tidak boleh sebelum hari ini.';
        }
    }

    // Jumlah (jam): wajib, angka bulat, tidak boleh negatif / nol
    if ($old['jumlah'] === '') {
        $errors['jumlah'] = 'Jumlah jam wajib diisi.';
    } elseif (filter_var($old['jumlah'], FILTER_VALIDATE_INT) === false) {
        $errors['jumlah'] = 'Jumlah jam harus berupa bilangan bulat.';
    } elseif ((int) $old['jumlah'] < 0) {
        $errors['jumlah'] = 'Jumlah jam tidak boleh negatif.';
    } elseif ((int) $old['jumlah'] === 0) {
        $errors['jumlah'] = 'Jumlah jam tidak boleh nol.';
    }

    // Harga per jam: wajib, angka, tidak boleh negatif / nol
    if ($old['harga'] === '') {
        $errors['harga'] = 'Harga per jam wajib diisi.';
    } elseif (!is_numeric($old['harga'])) {
        $errors['harga'] = 'Harga harus berupa angka.';
    } elseif ((float) $old['harga'] < 0) {
        $errors['harga'] = 'Harga tidak boleh negatif.';
    } elseif ((float) $old['harga'] == 0) {
        $errors['harga'] = 'Harga tidak boleh nol.';
    }

    // 3) Jika tidak ada error → hitung total memakai function
    if (count($errors) === 0) {
        $hitung = hitungTotal((float) $old['harga'], (int) $old['jumlah']);
        $hasil  = [
            'nama'     => $old['nama'],
            'lapangan' => $old['lapangan'],
            'tanggal'  => $old['tanggal'],
            'harga'    => (float) $old['harga'],
            'jumlah'   => (int) $old['jumlah'],
        ] + $hitung;
    }
}

$pageTitle = 'Form Pemesanan — SportaSpace';
$pageDesc  = 'Isi form pemesanan lapangan dan lihat total biayanya.';
$activeNav = 'pemesanan';
require __DIR__ . '/includes/header.php';
?>
  <main>
   <section class="page-content" id="view-order-form">
    <div class="container order-form-container">
     <p class="breadcrumb"><a href="index.php">Beranda</a><span>&rsaquo;</span>Form Pemesanan</p>
     <div class="order-form-heading">
      <span class="eyebrow">PESAN LAPANGAN</span>
      <h1>Form Pemesanan</h1>
      <p>Lengkapi semua kolom. Diskon <strong><?= PERSEN_DISKON ?>%</strong> otomatis berlaku jika total di atas <strong><?= rupiah(BATAS_DISKON) ?></strong>.</p>
     </div>

<?php if ($errors): ?>
     <div class="alert alert-error" role="alert">
      <strong>Pemesanan belum bisa diproses (<?= count($errors) ?> kesalahan):</strong>
      <ul>
<?php foreach ($errors as $pesan): ?>
       <li><?= e($pesan) ?></li>
<?php endforeach; ?>
      </ul>
     </div>
<?php endif; ?>

     <div class="order-form-layout">
      <form action="pemesanan.php" class="panel order-form" method="post" novalidate>
       <h2>Data Pemesanan</h2>

       <label class="form-label">
        Nama Pemesan
        <input class="control<?= isset($errors['nama']) ? ' is-invalid' : '' ?>" name="nama" placeholder="Nama lengkap" type="text" value="<?= e($old['nama']) ?>"/>
        <?php if (isset($errors['nama'])): ?><span class="field-error"><?= e($errors['nama']) ?></span><?php endif; ?>
       </label>

       <label class="form-label">
        Lapangan
        <select class="control<?= isset($errors['lapangan']) ? ' is-invalid' : '' ?>" name="lapangan">
         <option value="">— Pilih lapangan —</option>
<?php foreach ($lapangan as $l): ?>
         <option value="<?= e($l['nama']) ?>"<?= $old['lapangan'] === $l['nama'] ? ' selected' : '' ?>><?= e($l['nama']) ?> (<?= e($l['label']) ?>)</option>
<?php endforeach; ?>
        </select>
        <?php if (isset($errors['lapangan'])): ?><span class="field-error"><?= e($errors['lapangan']) ?></span><?php endif; ?>
       </label>

       <label class="form-label">
        Tanggal Main
        <input class="control<?= isset($errors['tanggal']) ? ' is-invalid' : '' ?>" name="tanggal" type="date" value="<?= e($old['tanggal']) ?>"/>
        <?php if (isset($errors['tanggal'])): ?><span class="field-error"><?= e($errors['tanggal']) ?></span><?php endif; ?>
       </label>

       <div class="form-row-2">
        <label class="form-label">
         Jumlah (jam)
         <input class="control<?= isset($errors['jumlah']) ? ' is-invalid' : '' ?>" name="jumlah" placeholder="Contoh: 2" type="number" value="<?= e($old['jumlah']) ?>"/>
         <?php if (isset($errors['jumlah'])): ?><span class="field-error"><?= e($errors['jumlah']) ?></span><?php endif; ?>
        </label>
        <label class="form-label">
         Harga per Jam (Rp)
         <input class="control<?= isset($errors['harga']) ? ' is-invalid' : '' ?>" name="harga" placeholder="Contoh: 150000" type="number" value="<?= e($old['harga']) ?>"/>
         <?php if (isset($errors['harga'])): ?><span class="field-error"><?= e($errors['harga']) ?></span><?php endif; ?>
        </label>
       </div>

       <button class="btn btn-primary btn-block" type="submit">Hitung &amp; Pesan</button>
      </form>

      <aside class="panel order-result" aria-live="polite">
       <h2>Hasil Pemesanan</h2>
<?php if ($hasil): ?>
       <div class="alert alert-success" role="status">Pemesanan berhasil dihitung. Terima kasih, <strong><?= e($hasil['nama']) ?></strong>!</div>
       <div class="table-scroll">
        <table class="result-table">
         <tbody>
          <tr><th scope="row">Nama Pemesan</th><td><?= e($hasil['nama']) ?></td></tr>
          <tr><th scope="row">Lapangan</th><td><?= e($hasil['lapangan']) ?></td></tr>
          <tr><th scope="row">Tanggal Main</th><td><?= e(tanggalIndonesia($hasil['tanggal'])) ?></td></tr>
          <tr><th scope="row">Harga per Jam</th><td class="num"><?= rupiah($hasil['harga']) ?></td></tr>
          <tr><th scope="row">Jumlah</th><td class="num"><?= $hasil['jumlah'] ?> jam</td></tr>
          <tr><th scope="row">Subtotal</th><td class="num"><?= rupiah($hasil['subtotal']) ?></td></tr>
<?php if ($hasil['persen'] > 0): ?>
          <tr class="row-diskon"><th scope="row">Diskon <?= $hasil['persen'] ?>%</th><td class="num">&minus; <?= rupiah($hasil['diskon']) ?></td></tr>
<?php else: ?>
          <tr><th scope="row">Diskon</th><td class="num muted">Tidak ada (total belum di atas <?= rupiah(BATAS_DISKON) ?>)</td></tr>
<?php endif; ?>
          <tr class="row-total"><th scope="row">Total Bayar</th><td class="num"><?= rupiah($hasil['total']) ?></td></tr>
         </tbody>
        </table>
       </div>
<?php else: ?>
       <p class="muted">Isi form di samping lalu tekan <strong>Hitung &amp; Pesan</strong>. Rincian dan total bayar akan tampil di sini dalam bentuk tabel.</p>
<?php endif; ?>
      </aside>
     </div>
    </div>
   </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
