<?php

declare(strict_types=1);

namespace Perpustakaan\Denda;

class DendaBebas implements AturanDenda
{
    public function hitung(int $hariTerlambat): float
    {
        return 0.0;
    }

    public function nama(): string
    {
        return 'Bebas Denda (Kehormatan)';
    }
}
