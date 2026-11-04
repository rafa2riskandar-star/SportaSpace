<?php
/**
 * data.php — data lapangan dalam bentuk array PHP (pengganti HTML yang diketik berulang).
 * 'populer'  => tampil di "Rekomendasi Lapangan Terpopuler" (index.php)
 * 'katalog'  => tampil di halaman katalog.php
 */
declare(strict_types=1);

$lapangan = [
    [
        'id' => 1, 'nama' => 'Lapangan Futsal Permata', 'olahraga' => 'futsal', 'label' => 'FUTSAL',
        'lokasi' => 'Kebayoran Baru, Jakarta Selatan', 'rating' => 4.8, 'harga' => 150000,
        'gambar' => 'https://images.unsplash.com/photo-1574629810360-7efbeste4a6a?auto=format&fit=crop&w=900&q=80',
        'populer' => true, 'katalog' => true,
    ],
    [
        'id' => 2, 'nama' => 'Golden Futsal Arena', 'olahraga' => 'futsal', 'label' => 'FUTSAL',
        'lokasi' => 'Mampang Prapatan, Jakarta Selatan', 'rating' => 4.6, 'harga' => 140000,
        'gambar' => 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=80',
        'populer' => false, 'katalog' => true,
    ],
    [
        'id' => 3, 'nama' => 'Vidi Futsal Center', 'olahraga' => 'futsal', 'label' => 'FUTSAL',
        'lokasi' => 'Pancoran, Jakarta Selatan', 'rating' => 4.5, 'harga' => 120000,
        'gambar' => 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=900&q=80',
        'populer' => false, 'katalog' => true,
    ],
    [
        'id' => 4, 'nama' => 'Champions Futsal Kuningan', 'olahraga' => 'futsal', 'label' => 'FUTSAL',
        'lokasi' => 'Setiabudi, Jakarta Selatan', 'rating' => 4.9, 'harga' => 180000,
        'gambar' => 'https://images.unsplash.com/photo-1556817411-31ae72fa3ea0?auto=format&fit=crop&w=900&q=80',
        'populer' => false, 'katalog' => true,
    ],
    [
        'id' => 5, 'nama' => 'Prima Sport Center', 'olahraga' => 'futsal', 'label' => 'FUTSAL',
        'lokasi' => 'Tebet, Jakarta Selatan', 'rating' => 4.4, 'harga' => 110000,
        'gambar' => 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=80',
        'populer' => false, 'katalog' => true,
    ],
    [
        'id' => 6, 'nama' => 'Metro Sport Hall', 'olahraga' => 'futsal', 'label' => 'FUTSAL',
        'lokasi' => 'Cilandak, Jakarta Selatan', 'rating' => 4.7, 'harga' => 160000,
        'gambar' => 'https://images.unsplash.com/photo-1574629810360-7efbeste4a6a?auto=format&fit=crop&w=900&q=80',
        'populer' => false, 'katalog' => true,
    ],
    [
        'id' => 7, 'nama' => 'Elite Basketball Arena', 'olahraga' => 'basket', 'label' => 'BASKET',
        'lokasi' => 'Cilandak, Jakarta Selatan', 'rating' => 4.9, 'harga' => 200000,
        'gambar' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=900&q=80',
        'populer' => true, 'katalog' => false,
    ],
    [
        'id' => 8, 'nama' => 'Sinar Badminton Hall', 'olahraga' => 'badminton', 'label' => 'BULUTANGKIS',
        'lokasi' => 'Pancoran, Jakarta Selatan', 'rating' => 4.7, 'harga' => 80000,
        'gambar' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80',
        'populer' => true, 'katalog' => false,
    ],
];

/** Ambil lapangan yang punya flag tertentu ('populer' atau 'katalog'). */
function lapanganDenganFlag(string $flag): array
{
    global $lapangan;
    return array_values(array_filter($lapangan, fn(array $l): bool => !empty($l[$flag])));
}
