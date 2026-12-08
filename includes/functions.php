<?php
/**
 * functions.php — kumpulan fungsi bantu yang dipakai di banyak halaman.
 */
declare(strict_types=1);

const COOKIE_EMAIL    = 'sportaspace_email';
const BIAYA_ADMIN     = 5000;
const BATAS_DISKON    = 100000;   // diskon berlaku jika total di ATAS nilai ini
const PERSEN_DISKON   = 10;       // besar diskon (%)

/* ------------------------------------------------------------------ */
/* Keamanan output                                                     */
/* ------------------------------------------------------------------ */

/** Escape teks sebelum dicetak ke HTML (mencegah XSS). */
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Rapikan nama: buang tag HTML, spasi berlebih, dan batasi 60 karakter. */
function bersihkanNama(string $nama): string
{
    $nama = trim(strip_tags($nama));
    $nama = preg_replace('/\s+/u', ' ', $nama) ?? '';
    return mb_substr($nama, 0, 60);
}

/* ------------------------------------------------------------------ */
/* Format angka                                                        */
/* ------------------------------------------------------------------ */

/** 150000 → "Rp 150.000" */
function rupiah(float|int $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/** Tanggal "2026-10-17" → "Sabtu, 17 Oktober 2026". */
function tanggalIndonesia(string $ymd): string
{
    $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $d = DateTime::createFromFormat('!Y-m-d', $ymd);
    if (!$d) {
        return $ymd;
    }
    return $hari[(int) $d->format('w')] . ', ' . $d->format('j') . ' '
        . $bulan[(int) $d->format('n')] . ' ' . $d->format('Y');
}

/** Rating 4.8 → "★★★★★", rating 4.4 → "★★★★☆". */
function bintang(float $rating): string
{
    $penuh = (int) round($rating);
    return str_repeat('★', $penuh) . str_repeat('☆', max(0, 5 - $penuh));
}

/* ------------------------------------------------------------------ */
/* Perhitungan harga (dipakai Form Pemesanan)                          */
/* ------------------------------------------------------------------ */

/**
 * Hitung total pemesanan.
 *
 * - subtotal = harga × jumlah
 * - diskon 10% HANYA jika subtotal di atas Rp 100.000
 *
 * @return array{subtotal: float, persen: int, diskon: float, total: float}
 */
function hitungTotal(float $harga, int $jumlah): array
{
    $subtotal = $harga * $jumlah;

    if ($subtotal > BATAS_DISKON) {
        $persen = PERSEN_DISKON;
    } else {
        $persen = 0;
    }

    $diskon = $subtotal * $persen / 100;

    return [
        'subtotal' => $subtotal,
        'persen'   => $persen,
        'diskon'   => $diskon,
        'total'    => $subtotal - $diskon,
    ];
}

/* ------------------------------------------------------------------ */
/* Session pengguna                                                    */
/* ------------------------------------------------------------------ */

function sudahLogin(): bool
{
    return isset($_SESSION['user']['nama']) && $_SESSION['user']['nama'] !== '';
}

function namaPengguna(): string
{
    return sudahLogin() ? (string) $_SESSION['user']['nama'] : '';
}

function penggunaAdmin(): bool
{
    return sudahLogin() && (($_SESSION['user']['role'] ?? 'user') === 'admin');
}

/** Simpan identitas pengguna ke session; kata sandi tidak dimasukkan ke session. */
function loginPengguna(string $nama, string $email = '', string $telp = '', string $via = 'form', ?int $id = null, string $role = 'user'): void
{
    session_regenerate_id(true);  // cegah session fixation
    $_SESSION['user'] = [
        'id'    => $id,
        'nama'  => bersihkanNama($nama),
        'email' => $email,
        'telp'  => $telp,
        'role'  => strtolower($role) === 'admin' ? 'admin' : 'user',
        'via'   => $via,
        'sejak' => date('d-m-Y H:i'),
    ];
}

/** Hapus session + cookie nama sepenuhnya (logout). */
function logoutPengguna(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }

    setcookie(COOKIE_EMAIL, '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    unset($_COOKIE[COOKIE_EMAIL]);

    session_destroy();
}

/** Pesan satu kali tampil (flash) yang bertahan sampai halaman berikutnya. */
function setFlash(string $pesan, string $tipe = 'success'): void
{
    $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe];
}

/** @return array{pesan: string, tipe: string}|null */
function ambilFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ------------------------------------------------------------------ */
/* Validasi bersama (login & daftar)                                   */
/* ------------------------------------------------------------------ */

/** Hapus spasi/tanda hubung dari nomor telepon: "0812-3456 7890" → "081234567890". */
function bersihkanTelp(string $telp): string
{
    return preg_replace('/[\s-]/', '', $telp) ?? '';
}

/** Nomor HP Indonesia: 08xx / 628xx / +628xx, total 10–14 digit. */
function telpValid(string $telp): bool
{
    return (bool) preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $telp);
}

/** Tebak nama tampilan dari email: "budi.santoso@mail.com" → "Budi Santoso". */
function namaDariIdentitas(string $identitas): string
{
    if (str_contains($identitas, '@')) {
        $lokal = strstr($identitas, '@', true);
        $nama  = ucwords(str_replace(['.', '_', '-'], ' ', (string) $lokal));
        return bersihkanNama($nama) ?: 'Pengguna';
    }
    return 'Pengguna';
}
