<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/EmailNotifikasi.php';
require_once __DIR__ . '/WhatsAppNotifikasi.php';
require_once __DIR__ . '/SmsNotifikasi.php';

/**
 * @param array<int, Notifikasi> $notifikasiList
 * @return array<int, string>
 */
function kirimSemua(array $notifikasiList, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasiList as $kanal) {
        $hasil[] = $kanal->kirim($pesan);
    }

    return $hasil;
}

$lingkaran = new Lingkaran(7);
$persegi = new Persegi(5);
$persegiPanjang = new PersegiPanjang(3, 4);
$segitiga = new Segitiga(6, 4, 6, 5, 5);

echo "Lingkaran (r=7) -> Luas: {$lingkaran->luas()}, Keliling: {$lingkaran->keliling()}\n";
echo "Persegi (s=5) -> Luas: {$persegi->luas()}, Keliling: {$persegi->keliling()}\n";
echo "PersegiPanjang (3,4) -> Luas: {$persegiPanjang->luas()}, Keliling: {$persegiPanjang->keliling()}\n";
echo "Segitiga (a=6,t=4) -> Luas: {$segitiga->luas()}, Keliling: {$segitiga->keliling()}\n";

$saluran = [
    new EmailNotifikasi('nia.monika@example.ac.id'),
    new WhatsAppNotifikasi('081234567890'),
    new SmsNotifikasi('081234567890'),
];

echo "\n=== KIRIM SEMUA NOTIFIKASI ===\n";
foreach (kirimSemua($saluran, 'Jadwal kuliah PBO dimulai pukul 08.00 WIB.') as $laporan) {
    echo $laporan . "\n";
}
