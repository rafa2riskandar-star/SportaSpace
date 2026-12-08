<?php
use Dompdf\Dompdf;

require_once __DIR__ . '/../includes/cek-login.php';
$autoload = __DIR__ . '/../dompdf/autoload.inc.php';

if (!is_file($autoload)) {
    http_response_code(503);
    echo '<!DOCTYPE html><html lang="id"><meta charset="utf-8"><title>DOMPDF belum dipasang</title>';
    echo '<body style="font-family:Arial,sans-serif;padding:32px;line-height:1.6">';
    echo '<h2>Library DOMPDF belum ditemukan</h2>';
    echo '<p>Sesuai modul Bab 8 halaman 10-11, unduh paket DOMPDF 2.0.3, ekstrak, lalu salin seluruh isinya ke folder <strong>SportaSpace_Bab7/dompdf/</strong>.</p>';
    echo '<p>Pastikan file <code>dompdf/autoload.inc.php</code> tersedia.</p>';
    echo '<p><a href="https://github.com/dompdf/dompdf/releases/download/v2.0.3/dompdf_2-0-3.zip">Unduh DOMPDF 2.0.3 sesuai tautan pada modul</a></p>';
    echo '<p><a href="transaksi.php">Kembali ke halaman transaksi</a></p></body></html>';
    exit;
}

require_once $autoload;

$hasilQuery = mysqli_query($koneksi, 'SELECT * FROM transactions ORDER BY tanggal DESC, id DESC');

$html = '<html><head><meta charset="UTF-8"><style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
    h2 { text-align: center; margin-bottom: 4px; }
    p { text-align: center; margin-top: 0; color: #555; }
    table { border-collapse: collapse; width: 100%; margin-top: 18px; }
    th, td { border: 1px solid #333; padding: 6px; text-align: left; }
    th { background: #e9eef5; }
    .angka { text-align: right; }
</style></head><body>';
$html .= '<h2>Data Transaksi Pemesanan SportaSpace</h2>';
$html .= '<p>Laporan dicetak pada ' . htmlspecialchars(date('d-m-Y H:i'), ENT_QUOTES, 'UTF-8') . '</p>';
$html .= '<table><tr><th>No</th><th>Tanggal</th><th>Nama Pelanggan</th><th>Lapangan</th><th>Kategori</th><th>Jadwal</th><th>Harga</th><th>Metode</th><th>Status</th></tr>';

$no = 1;
while ($data = mysqli_fetch_assoc($hasilQuery)) {
    $html .= '<tr>';
    $html .= '<td>' . $no . '</td>';
    $html .= '<td>' . htmlspecialchars($data['tanggal'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($data['nama_pelanggan'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($data['nama_lapangan'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($data['kategori'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($data['waktu'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td class="angka">Rp ' . number_format((int) $data['harga'], 0, ',', '.') . '</td>';
    $html .= '<td>' . htmlspecialchars($data['metode_pembayaran'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($data['status'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '</tr>';
    $no++;
}

$html .= '</table></body></html>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
// Ukuran kertas dan orientasi mengikuti contoh pada modul Bab 8.
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('laporan-transaksi-sportaspace.pdf');
?>
