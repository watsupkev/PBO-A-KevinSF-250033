<?php

declare(strict_types=1);

namespace App\Denda;

interface AturanDenda
{
    public function hitung(int $hariTerlambat): float;

    public function nama(): string;
}
