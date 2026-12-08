<?php
require_once __DIR__ . '/../includes/cek-login.php';

$halamanDaftar = 'transaksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($halamanDaftar);
}

if (!csrfValid()) {
    setFlash('Permintaan tidak valid. Silakan ulangi proses.', 'error');
    redirect($halamanDaftar);
}

/* ================================================================
   CREATE dan UPDATE
   ================================================================ */
if (isset($_POST['simpan']) || isset($_POST['edit'])) {
    $aksi = isset($_POST['simpan']) ? 'simpan' : 'edit';
    $id = (int) ($_POST['id'] ?? 0);

    $nama       = trim((string) ($_POST['nama_pelanggan'] ?? ''));
    $nomorhp    = trim((string) ($_POST['nomorhp'] ?? ''));
    $lapangan   = trim((string) ($_POST['nama_lapangan'] ?? ''));
    $kategori   = trim((string) ($_POST['kategori'] ?? ''));
    $lokasi     = trim((string) ($_POST['lokasi'] ?? ''));
    $tanggal    = trim((string) ($_POST['tanggal'] ?? ''));
    $waktu      = trim((string) ($_POST['waktu'] ?? ''));
    $hargaInput = trim((string) ($_POST['harga'] ?? ''));
    $metode     = trim((string) ($_POST['metode_pembayaran'] ?? ''));
    $status     = trim((string) ($_POST['status'] ?? 'Menunggu Pembayaran'));

    $halamanForm = $aksi === 'edit' ? 'transaksi-edit.php?id=' . $id : 'transaksi-entry.php';

    if ($nama === '' || $nomorhp === '' || $lapangan === '' || $kategori === ''
        || $lokasi === '' || $tanggal === '' || $waktu === '' || $hargaInput === '' || $metode === '') {
        setFlash('Pastikan seluruh data transaksi sudah diisi.', 'error');
        redirect($halamanForm);
    }

    if (!ctype_digit($hargaInput) || (int) $hargaInput < 0) {
        setFlash('Total pembayaran harus berupa angka nol atau lebih.', 'error');
        redirect($halamanForm);
    }

    $tanggalObj = DateTime::createFromFormat('!Y-m-d', $tanggal);
    if (!$tanggalObj || $tanggalObj->format('Y-m-d') !== $tanggal) {
        setFlash('Tanggal pemesanan tidak valid.', 'error');
        redirect($halamanForm);
    }

    $daftarMetode = ['Transfer Bank / Virtual Account', 'E-Wallet', 'Kartu Kredit / Debit Online', 'Tunai'];
    $daftarStatus = ['Menunggu Pembayaran', 'Lunas', 'Dibatalkan'];
    if (!in_array($metode, $daftarMetode, true) || !in_array($status, $daftarStatus, true)) {
        setFlash('Metode atau status transaksi tidak valid.', 'error');
        redirect($halamanForm);
    }

    $harga = (int) $hargaInput;

    try {
        if ($aksi === 'simpan') {
            $stmt = mysqli_prepare(
                $koneksi,
                'INSERT INTO transactions (nama_pelanggan, nomorhp, nama_lapangan, kategori, lokasi, tanggal, waktu, harga, metode_pembayaran, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param(
                $stmt,
                'sssssssiss',
                $nama,
                $nomorhp,
                $lapangan,
                $kategori,
                $lokasi,
                $tanggal,
                $waktu,
                $harga,
                $metode,
                $status
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            setFlash('Transaksi pemesanan berhasil ditambahkan.');
        } else {
            if ($id < 1 || ambilTransaksi($koneksi, $id) === null) {
                setFlash('Data transaksi yang akan diubah tidak ditemukan.', 'error');
                redirect($halamanDaftar);
            }

            $stmt = mysqli_prepare(
                $koneksi,
                'UPDATE transactions SET nama_pelanggan = ?, nomorhp = ?, nama_lapangan = ?, kategori = ?, lokasi = ?, tanggal = ?, waktu = ?, harga = ?, metode_pembayaran = ?, status = ? WHERE id = ?'
            );
            mysqli_stmt_bind_param(
                $stmt,
                'sssssssissi',
                $nama,
                $nomorhp,
                $lapangan,
                $kategori,
                $lokasi,
                $tanggal,
                $waktu,
                $harga,
                $metode,
                $status,
                $id
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            setFlash('Data transaksi berhasil diperbarui.');
        }
    } catch (mysqli_sql_exception $e) {
        error_log('Proses transaksi SportaSpace gagal: ' . $e->getMessage());
        setFlash('Terjadi kesalahan saat menyimpan transaksi. Periksa struktur tabel database.', 'error');
        redirect($halamanForm);
    }

    redirect($halamanDaftar);
}

/* ================================================================
   DELETE
   ================================================================ */
if (isset($_POST['hapus'])) {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id < 1 || ambilTransaksi($koneksi, (int) $id) === null) {
        setFlash('Data transaksi tidak ditemukan.', 'error');
        redirect($halamanDaftar);
    }

    try {
        $stmt = mysqli_prepare($koneksi, 'DELETE FROM transactions WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $terhapus = mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        setFlash($terhapus ? 'Data transaksi berhasil dihapus.' : 'Data transaksi tidak ditemukan.', $terhapus ? 'success' : 'error');
    } catch (mysqli_sql_exception $e) {
        error_log('Hapus transaksi SportaSpace gagal: ' . $e->getMessage());
        setFlash('Transaksi gagal dihapus.', 'error');
    }

    redirect($halamanDaftar);
}

setFlash('Perintah tidak dikenali.', 'error');
redirect($halamanDaftar);
