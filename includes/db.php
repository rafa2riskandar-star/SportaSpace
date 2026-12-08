<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = require __DIR__ . '/../config/koneksi.php';
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['dbname'],
        $config['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}

/** Mengambil metadata kolom dari tabel yang namanya ditentukan di kode. */
function dbColumns(PDO $pdo, string $table): array
{
    $allowedTables = ['users', 'sports'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Nama tabel tidak diizinkan.');
    }

    $stmt = $pdo->query('SHOW COLUMNS FROM `' . $table . '`');
    $columns = [];
    foreach ($stmt->fetchAll() as $column) {
        $columns[strtolower((string) $column['Field'])] = $column;
    }
    if (!$columns) {
        throw new RuntimeException("Tabel {$table} belum memiliki kolom atau tidak ditemukan.");
    }
    return $columns;
}

/** Memilih nama kolom dari beberapa variasi nama yang umum digunakan. */
function dbPickColumn(array $columns, array $candidates, bool $required = false): ?string
{
    foreach ($candidates as $candidate) {
        $key = strtolower($candidate);
        if (isset($columns[$key])) {
            return (string) $columns[$key]['Field'];
        }
    }
    if ($required) {
        throw new RuntimeException(
            'Kolom wajib tidak ditemukan. Kolom yang tersedia: ' . implode(', ', array_keys($columns))
        );
    }
    return null;
}

/** Pemetaan kolom tabel users agar tetap bisa dipakai pada variasi penamaan umum. */
function userColumnMap(PDO $pdo): array
{
    $columns = dbColumns($pdo, 'users');
    return [
        'id'       => dbPickColumn($columns, ['id', 'user_id', 'id_user']),
        'name'     => dbPickColumn($columns, ['name', 'nama', 'full_name', 'nama_lengkap', 'username', 'user_name'], true),
        'email'    => dbPickColumn($columns, ['email', 'user_email', 'email_user', 'email_address'], true),
        'password' => dbPickColumn($columns, ['password', 'password_hash', 'hashed_password', 'user_password', 'kata_sandi'], true),
        'phone'    => dbPickColumn($columns, ['phone', 'telp', 'no_telp', 'nomor_telepon', 'phone_number', 'no_hp', 'nomor_hp', 'no_wa', 'whatsapp']),
        'role'     => dbPickColumn($columns, ['role', 'user_role', 'level', 'tipe_user', 'akses']),
        'created'  => dbPickColumn($columns, ['created_at', 'tanggal_dibuat', 'created']),
    ];
}

/** Pemetaan kolom tabel sports. Kolom deskripsi/ikon/status bersifat opsional. */
function sportColumnMap(PDO $pdo): array
{
    $columns = dbColumns($pdo, 'sports');
    return [
        'id'          => dbPickColumn($columns, ['id', 'sport_id', 'id_sport'], true),
        'name'        => dbPickColumn($columns, ['name', 'sport_name', 'nama', 'nama_sport', 'nama_olahraga', 'jenis_olahraga', 'sport_type'], true),
        'description' => dbPickColumn($columns, ['description', 'deskripsi', 'keterangan', 'sport_description']),
        'icon'        => dbPickColumn($columns, ['icon', 'emoji', 'symbol', 'ikon', 'sport_icon']),
        'status'      => dbPickColumn($columns, ['status', 'is_active', 'aktif', 'active', 'is_available']),
        'created'     => dbPickColumn($columns, ['created_at', 'tanggal_dibuat', 'created']),
        'updated'     => dbPickColumn($columns, ['updated_at', 'tanggal_diubah', 'updated']),
    ];
}

function dbIdentifier(string $identifier): string
{
    // Identifier hanya berasal dari metadata tabel users/sports.
    return '`' . str_replace('`', '``', $identifier) . '`';
}

function userRoleFromRow(array $row, ?string $roleColumn): string
{
    if (!$roleColumn || !array_key_exists($roleColumn, $row)) {
        return 'user';
    }
    $role = strtolower(trim((string) $row[$roleColumn]));
    return in_array($role, ['admin', 'administrator'], true) ? 'admin' : 'user';
}

function sportStatusValue(PDO $pdo, string $tableColumn, bool $active): mixed
{
    $columns = dbColumns($pdo, 'sports');
    $column = $columns[strtolower($tableColumn)] ?? null;
    $type = strtolower((string) ($column['Type'] ?? ''));

    if (str_contains($type, 'tinyint') || str_contains($type, 'int') || str_contains($type, 'bool')) {
        return $active ? 1 : 0;
    }
    if (preg_match('/enum\((.*)\)/i', $type, $matches)) {
        preg_match_all("/'((?:\\\\'|[^'])*)'/", $matches[1], $values);
        $choices = array_map('strtolower', $values[1] ?? []);
        $preferred = $active
            ? ['aktif', 'active', 'enabled', 'yes', 'true', '1']
            : ['nonaktif', 'inactive', 'disabled', 'no', 'false', '0'];
        foreach ($preferred as $choice) {
            $index = array_search($choice, $choices, true);
            if ($index !== false) {
                return $values[1][$index];
            }
        }
        return $values[1][0] ?? ($active ? 'Aktif' : 'Nonaktif');
    }
    return $active ? 'Aktif' : 'Nonaktif';
}

function sportIsActive(mixed $value): bool
{
    return in_array(strtolower(trim((string) $value)), ['1', 'aktif', 'active', 'enabled', 'yes', 'true', 'on'], true);
}

/** Proteksi halaman admin. */
function wajibAdmin(): void
{
    if (!sudahLogin()) {
        setFlash('Silakan masuk terlebih dahulu.', 'info');
        redirect('masuk.php');
    }
    if (($_SESSION['user']['role'] ?? 'user') !== 'admin') {
        http_response_code(403);
        echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Akses Ditolak</title>';
        echo '<body style="font-family:Arial,sans-serif;padding:48px"><h1>Akses ditolak</h1>';
        echo '<p>Halaman ini hanya dapat dibuka oleh akun admin.</p><a href="index.php">Kembali ke SportaSpace</a></body></html>';
        exit;
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

function csrfValid(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals((string) $_SESSION['csrf_token'], $token);
}
