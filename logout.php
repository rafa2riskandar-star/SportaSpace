<?php
/**
 * logout.php — menghapus session dan cookie nama, lalu kembali ke beranda.
 * Hanya menerima POST (tombol "Keluar" di header berupa <form method="post">).
 */
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logoutPengguna();                 // hapus data session + cookie

    session_id(session_create_id());  // ID baru agar browser menerima cookie session baru
    session_start();                  // session bersih, khusus untuk pesan satu kali tampil
    setFlash('Anda sudah keluar. Session dihapus.', 'info');
}

redirect('index.php');
