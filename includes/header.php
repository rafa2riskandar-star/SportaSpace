<?php
/**
 * header.php — <head> + navigasi situs publik.
 * Variabel yang diisi halaman sebelum include:
 *   $pageTitle  (judul tab), $pageDesc (meta description), $activeNav (index|katalog|detail|pemesanan)
 */
$pageTitle = $pageTitle ?? 'SportaSpace';
$pageDesc  = $pageDesc  ?? 'Cari dan pesan lapangan olahraga di SportaSpace.';
$activeNav = $activeNav ?? '';

$menu = [
    'index'     => ['index.php',     'Beranda'],
    'katalog'   => ['katalog.php',   'Katalog'],
    'detail'    => ['detail.php',    'Pemesanan'],
    'pemesanan' => ['pemesanan.php', 'Form Pemesanan'],
];
?>
<!DOCTYPE html>
<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="<?= e($pageDesc) ?>" name="description"/>
  <title><?= e($pageTitle) ?></title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
  <link href="styles.css" rel="stylesheet"/>
 </head>
 <body>
  <header class="site-header">
   <div class="container nav-wrap">
    <a aria-label="SportaSpace Beranda" class="brand" href="index.php">
     <span class="brand-mark">S</span>
     <span>Sporta<span class="brand-light">Space</span></span>
    </a>
    <nav aria-label="Navigasi utama" class="main-nav">
<?php foreach ($menu as $kunci => [$url, $label]): ?>
     <a<?= $kunci === $activeNav ? ' class="active"' : '' ?> href="<?= $url ?>"><?= e($label) ?></a>
<?php endforeach; ?>
    </nav>
    <div class="nav-auth-slot">
<?php if (sudahLogin()): ?>
     <span class="nav-hello" title="<?= e(namaPengguna()) ?>">Halo, <strong><?= e(namaPengguna()) ?></strong></span>
     <form action="logout.php" class="nav-logout" method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
      <button class="btn btn-primary nav-auth" type="submit">Keluar</button>
     </form>
<?php else: ?>
     <a class="btn btn-primary nav-auth" href="masuk.php">Daftar / Masuk</a>
<?php endif; ?>
    </div>
   </div>
  </header>
