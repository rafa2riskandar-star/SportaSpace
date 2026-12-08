<?php
/**
 * init.php — dimuat paling atas di SETIAP halaman (sebelum ada output HTML).
 * Tugas: zona waktu, memulai session, serta memuat fungsi & data.
 */
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,          // session berakhir saat browser ditutup
        'path'     => '/',
        'httponly' => true,       // tidak bisa dibaca JavaScript
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';

// Cookie hanya menyimpan alamat email untuk mengisi ulang form login;
// cookie tidak pernah digunakan untuk membuat sesi login otomatis.
