<?php
$root = '../';
require_once $root . 'includes/cek-login.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('kategori.php');
}

if (!csrfValid()) {
    setFlash('Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.', 'error');
    redirect('kategori.php');
}

$aksi = (string) ($_POST['aksi'] ?? '');

if ($aksi === 'simpan' || $aksi === 'edit') {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $ikon = trim((string) ($_POST['ikon'] ?? ''));
    $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
    $status = (string) ($_POST['status'] ?? 'Aktif');

    if ($ikon === '') {
        $ikon = '🏅';
    }

    if ($nama === '' || mb_strlen($nama) > 60) {
        setFlash('Nama kategori wajib diisi dan maksimal 60 karakter.', 'error');
        redirect($aksi === 'edit' ? 'kategori-edit.php?id=' . $id : 'kategori-entry.php');
    }
    if ($deskripsi === '' || mb_strlen($deskripsi) > 255) {
        setFlash('Deskripsi wajib diisi dan maksimal 255 karakter.', 'error');
        redirect($aksi === 'edit' ? 'kategori-edit.php?id=' . $id : 'kategori-entry.php');
    }
    if (mb_strlen($ikon) > 20) {
        setFlash('Ikon maksimal 20 karakter.', 'error');
        redirect($aksi === 'edit' ? 'kategori-edit.php?id=' . $id : 'kategori-entry.php');
    }
    if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
        setFlash('Status kategori tidak valid.', 'error');
        redirect($aksi === 'edit' ? 'kategori-edit.php?id=' . $id : 'kategori-entry.php');
    }

    try {
        if ($aksi === 'simpan') {
            $stmt = mysqli_prepare(
                $koneksi,
                'INSERT INTO categories (nama, ikon, deskripsi, status) VALUES (?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'ssss', $nama, $ikon, $deskripsi, $status);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            setFlash('Kategori baru berhasil ditambahkan.');
        } else {
            if ($id < 1 || ambilKategori($koneksi, $id) === null) {
                setFlash('Kategori yang akan diubah tidak ditemukan.', 'error');
                redirect('kategori.php');
            }
            $stmt = mysqli_prepare(
                $koneksi,
                'UPDATE categories SET nama = ?, ikon = ?, deskripsi = ?, status = ? WHERE id = ?'
            );
            mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $ikon, $deskripsi, $status, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            setFlash('Data kategori berhasil diperbarui.');
        }
    } catch (mysqli_sql_exception $e) {
        if ((int) $e->getCode() === 1062) {
            setFlash('Nama kategori sudah digunakan. Gunakan nama kategori lain.', 'error');
            redirect($aksi === 'edit' ? 'kategori-edit.php?id=' . $id : 'kategori-entry.php');
        }
        error_log('Proses kategori gagal: ' . $e->getMessage());
        setFlash('Terjadi kesalahan saat menyimpan data kategori.', 'error');
    }
    redirect('kategori.php');
}

if ($aksi === 'hapus') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        setFlash('ID kategori tidak valid.', 'error');
        redirect('kategori.php');
    }

    if (ambilKategori($koneksi, (int) $id) === null) {
        setFlash('Kategori yang akan dihapus tidak ditemukan.', 'error');
        redirect('kategori.php');
    }

    try {
        $stmt = mysqli_prepare($koneksi, 'DELETE FROM categories WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $terhapus = mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        setFlash($terhapus ? 'Data kategori berhasil dihapus.' : 'Kategori tidak ditemukan.', $terhapus ? 'success' : 'error');
    } catch (mysqli_sql_exception $e) {
        error_log('Hapus kategori gagal: ' . $e->getMessage());
        setFlash('Kategori tidak dapat dihapus karena masih digunakan oleh data lain.', 'error');
    }

    redirect('kategori.php');
}

setFlash('Perintah tidak dikenali.', 'error');
redirect('kategori.php');
