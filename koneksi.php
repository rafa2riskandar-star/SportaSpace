<?php
/**
 * Koneksi database SportaSpace menggunakan MySQLi.
 * File ini dipanggil otomatis melalui includes/init.php.
 */
$servername = 'localhost';
$username   = 'root';
$password   = ''; // Isi jika MySQL pada komputer Anda memakai password.
$database   = 'db_sportaspace';

// Jika koneksi atau query gagal, PHP akan menghasilkan exception.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Membuat koneksi ke database MySQL.
    $koneksi = mysqli_connect($servername, $username, $password, $database);

    // Mengatur karakter agar teks dan emoji tersimpan dengan benar.
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Koneksi database SportaSpace gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL Laragon aktif dan database db_sportaspace sudah diimpor melalui phpMyAdmin.');
}
