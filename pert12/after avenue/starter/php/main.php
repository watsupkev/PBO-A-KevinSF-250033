<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Perpustakaan\Denda\AturanDendaFactory;

echo "=== HASIL UJI DENDA PHP (TERLAMBAT 4 HARI) ===\n";

$daftarJenis = ['Mahasiswa', 'Dosen', 'Kehormatan', 'Alumni'];
$hariTerlambat = 4;

foreach ($daftarJenis as $jenis) {
    $aturan = AturanDendaFactory::untuk($jenis);
    $denda = $aturan->hitung($hariTerlambat);
    echo sprintf("%-11s: Rp%s,00 (%s)\n", $jenis, number_format($denda, 0, ',', '.'), $aturan->nama());
}
