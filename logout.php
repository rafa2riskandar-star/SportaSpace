<?php
/**
 * logout.php — menghapus session dan cookie nama, lalu kembali ke beranda.
 * Hanya menerima POST (tombol "Keluar" di header berupa <form method="post">).
 */
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfValid()) {
    logoutPengguna();
    setFlash('Anda sudah keluar. Session dihapus.', 'info');
}

redirect('index.php');
