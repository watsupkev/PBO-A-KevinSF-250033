<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Buku;

interface BookRepository
{
    public function simpan(Buku $buku): void;

    public function cariByIsbn(string $isbn): ?Buku;

    /** @return Buku[] */
    public function cariSemua(): array;

    public function kurangiStok(Buku $buku): void;
}
