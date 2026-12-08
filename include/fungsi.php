<?php
/**
 * fungsi.php — kumpulan fungsi bantu yang dipakai di banyak halaman SportaSpace.
 */
declare(strict_types=1);

const COOKIE_REMEMBER = 'sportaspace_remember';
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
    return isset($_SESSION['user']['id'], $_SESSION['user']['nama'])
        && $_SESSION['user']['nama'] !== '';
}

function namaPengguna(): string
{
    return sudahLogin() ? (string) $_SESSION['user']['nama'] : '';
}

function penggunaAdmin(): bool
{
    return sudahLogin() && ($_SESSION['user']['role'] ?? 'user') === 'admin';
}

/** Simpan identitas pengguna ke session tanpa pernah menyimpan password. */
function loginPengguna(
    int $id,
    string $nama,
    string $email = '',
    string $telp = '',
    string $role = 'user',
    string $via = 'form'
): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => $id,
        'nama'  => bersihkanNama($nama),
        'email' => $email,
        'telp'  => $telp,
        'role'  => $role,
        'via'   => $via,
        'sejak' => date('d-m-Y H:i'),
    ];
}

function setCookieRemember(int $userId, string $token): void
{
    setcookie(COOKIE_REMEMBER, $userId . ':' . $token, [
        'expires'  => time() + (30 * 24 * 60 * 60),
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function hapusCookieRemember(): void
{
    setcookie(COOKIE_REMEMBER, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE[COOKIE_REMEMBER]);
}

/** Logout juga mencabut token remember-me dari database. */
function logoutPengguna(): void
{
    global $koneksi;

    if (!empty($_SESSION['user']['id']) && isset($koneksi)) {
        try {
            $id = (int) $_SESSION['user']['id'];
            $stmt = mysqli_prepare($koneksi, 'UPDATE users SET remember_token_hash = NULL WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } catch (Throwable $e) {
            // Session dan cookie tetap dihapus meski database sedang tidak tersedia.
        }
    }

    $_SESSION = [];
    hapusCookieRemember();
    // ID baru menghapus asosiasi session lama dan mencegah session fixation.
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

/** Menolak akses ke halaman admin untuk pengguna biasa. */
function wajibAdmin(): void
{
    if (!sudahLogin()) {
        setFlash('Silakan masuk menggunakan akun administrator.', 'info');
        redirect('masuk.php');
    }
    if (!penggunaAdmin()) {
        setFlash('Akses ditolak. Halaman tersebut hanya untuk administrator.', 'error');
        redirect('index.php');
    }
}

/** Token CSRF untuk melindungi seluruh form yang mengubah data. */
function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['_csrf'];
}

function csrfValid(): bool
{
    $token = $_POST['_csrf'] ?? '';
    return is_string($token) && isset($_SESSION['_csrf'])
        && hash_equals((string) $_SESSION['_csrf'], $token);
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

/** Mengambil satu kategori berdasarkan ID; mengembalikan null jika tidak ditemukan. */
function ambilKategori(mysqli $koneksi, int $id): ?array
{
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT id, nama, ikon, deskripsi, status, created_at, updated_at FROM categories WHERE id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $kategori = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    return $kategori;
}

/** Mengambil satu transaksi berdasarkan ID; null jika data tidak ditemukan. */
function ambilTransaksi(mysqli $koneksi, int $id): ?array
{
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT id, nama_pelanggan, nomorhp, nama_lapangan, kategori, lokasi, tanggal, waktu, harga, metode_pembayaran, status, created_at, updated_at FROM transactions WHERE id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $transaksi = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    return $transaksi;
}

/** Menampilkan popup alert, memindahkan halaman, lalu menghentikan proses. */
function pesanDanPindah(string $pesan, string $tujuan): never
{
    echo '<script>alert(' . json_encode($pesan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . '); window.location = '
        . json_encode($tujuan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ';</script>';
    exit;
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
