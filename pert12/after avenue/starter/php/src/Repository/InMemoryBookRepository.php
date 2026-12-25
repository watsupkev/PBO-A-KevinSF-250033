<?php

declare(strict_types=1);

namespace Perpustakaan\Repository;

use Perpustakaan\Model\Buku;

class InMemoryBookRepository implements BookRepository
{
    /** @var array<string, Buku> */
    private array $data = [];

    public function simpan(Buku $buku): void
    {
        $this->data[$buku->getNomorInduk()] = $buku;
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        return $this->data[$isbn] ?? null;
    }

    /** @return Buku[] */
    public function cariSemua(): array
    {
        return array_values($this->data);
    }

    public function kurangiStok(Buku $buku): void
    {
        $buku->kurangiStok();
    }
}
