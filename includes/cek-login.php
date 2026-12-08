<?php
/**
 * cek-login.php — memastikan pengguna sudah login dan memiliki role admin.
 * File ini dipanggil oleh semua halaman di folder kategori/.
 */
require_once __DIR__ . '/init.php';
wajibAdmin();
