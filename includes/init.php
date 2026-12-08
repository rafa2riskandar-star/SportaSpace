<?php
/**
 * init.php — dimuat paling atas pada setiap halaman PHP.
 * Menyiapkan session, koneksi MySQLi, fungsi umum, data, dan remember-me.
 */
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Koneksi database disiapkan lebih dahulu agar tersedia bagi fungsi umum.
require_once dirname(__DIR__) . '/koneksi.php';
require_once dirname(__DIR__) . '/include/fungsi.php';
require_once __DIR__ . '/data.php';

// Cookie remember-me berisi token acak, bukan password atau nama pengguna.
if (!sudahLogin() && !empty($_COOKIE[COOKIE_REMEMBER])) {
    $parts = explode(':', (string) $_COOKIE[COOKIE_REMEMBER], 2);

    if (count($parts) === 2 && ctype_digit($parts[0]) && preg_match('/^[a-f0-9]{64}$/', $parts[1])) {
        try {
            $id = (int) $parts[0];
            $stmt = mysqli_prepare(
                $koneksi,
                'SELECT id, nama, email, telp, role, remember_token_hash FROM users WHERE id = ? LIMIT 1'
            );
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $account = mysqli_fetch_assoc($result) ?: null;
            mysqli_stmt_close($stmt);

            $tokenHash = hash('sha256', $parts[1]);
            if ($account && !empty($account['remember_token_hash'])
                && hash_equals((string) $account['remember_token_hash'], $tokenHash)) {
                loginPengguna(
                    (int) $account['id'],
                    (string) $account['nama'],
                    (string) $account['email'],
                    (string) $account['telp'],
                    (string) $account['role'],
                    'remember'
                );
            } else {
                hapusCookieRemember();
            }
        } catch (Throwable $e) {
            // Halaman tetap dapat dibuka; cookie tidak dipakai bila database bermasalah.
            hapusCookieRemember();
        }
    } else {
        hapusCookieRemember();
    }
}
