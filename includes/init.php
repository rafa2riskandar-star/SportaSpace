<?php
/**
 * init.php — dimuat paling atas di SETIAP halaman (sebelum ada output HTML).
 * Tugas: zona waktu, memulai session, memuat fungsi & data, memulihkan cookie.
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

// Jika session kosong tetapi cookie "Ingat Saya" masih ada, pulihkan nama pengguna.
if (!isset($_SESSION['user']) && !empty($_COOKIE[COOKIE_NAMA])) {
    $namaCookie = bersihkanNama((string) $_COOKIE[COOKIE_NAMA]);
    if ($namaCookie !== '') {
        $_SESSION['user'] = [
            'nama'  => $namaCookie,
            'email' => '',
            'telp'  => '',
            'via'   => 'cookie',
        ];
    }
}
