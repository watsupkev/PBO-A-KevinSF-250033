<?php
declare(strict_types=1);

/**
 * Sesi 1 — objek pertama Anda (PHP).
 */
class HaloObjek
{
    private string $nama = '';
    private string $nim = '';

    public function __construct(string $nama, string $nim)
    {
        $this->nama = $nama;
        $this->nim = $nim;
    }

    public function sapa(): string
    {
        return "halo, " . $this->nama . "(" . $this->nim . ")";
    }
}

$saya = new HaloObjek('kevin', '2025033');
echo $saya->sapa(), PHP_EOL;

$temanSekelas = new HaloObjek('Budi Santoso', '2024002');
echo $temanSekelas->sapa(), PHP_EOL;

echo PHP_EOL;
echo 'Pertanyaan untuk direnungkan:', PHP_EOL;
echo '  Apa padanan kata kunci "this" Java di baris-baris di atas?', PHP_EOL;
echo '  Mengapa PHP memakai -> sedangkan Java memakai titik?', PHP_EOL;
echo '  Mengapa kedua objek di atas bisa menyapa dengan nama berbeda,', PHP_EOL;
echo '  padahal method sapa() hanya ditulis satu kali?', PHP_EOL;
