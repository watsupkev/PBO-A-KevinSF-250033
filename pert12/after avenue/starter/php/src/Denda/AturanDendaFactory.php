<?php

declare(strict_types=1);

namespace Perpustakaan\Denda;

use InvalidArgumentException;

class AturanDendaFactory
{
    public static function untuk(string $jenisAnggota): AturanDenda
    {
        $jenis = strtolower(trim($jenisAnggota));

        return match ($jenis) {
            'mahasiswa' => new DendaMahasiswa(),
            'dosen' => new DendaDosen(),
            'kehormatan', 'bebas' => new DendaBebas(),
            'alumni' => new DendaAlumni(),
            default => throw new InvalidArgumentException("Jenis anggota tidak dikenal: {$jenisAnggota}"),
        };
    }
}
