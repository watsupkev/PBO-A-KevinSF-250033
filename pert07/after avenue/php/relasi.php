<?php
declare(strict_types=1);

/*
 * Sesi 7 — komposisi dan agregasi (PHP).
 * Bandingkan dengan versi Java.
 */
enum JenisKeanggotaan: string
{
    case MAHASISWA = 'MAHASISWA';
    case DOSEN = 'DOSEN';
    case UMUM = 'UMUM';
}

enum StatusKoleksi: string
{
    case TERSEDIA = 'TERSEDIA';
    case DIPINJAM = 'DIPINJAM';
    case HILANG = 'HILANG';
}

final class Bab
{
    public function __construct(
        private readonly int $nomor,
        private readonly string $judul,
    ) {
    }

    public function getNomor(): int { return $this->nomor; }
    public function getJudul(): string { return $this->judul; }

    public function __toString(): string
    {
        return sprintf('Bab %d: %s', $this->nomor, $this->judul);
    }
}

final class Buku
{
    /** @var Bab[] */
    private array $bab = [];

    public function __construct(
        private readonly string $nomorInduk,
        private readonly string $judul,
        private readonly string $penulis,
        private int $jumlahEksemplar,
        private StatusKoleksi $status = StatusKoleksi::TERSEDIA,
    ) {
        if ($jumlahEksemplar < 0) {
            throw new InvalidArgumentException("Jumlah eksemplar tidak boleh negatif");
        }
    }

    public function tambahBab(int $nomor, string $judulBab): void
    {
        $this->bab[] = new Bab($nomor, $judulBab);
    }

    /**
     * @return Bab[]
     */
    public function getBab(): array { return $this->bab; }

    public function tersedia(): bool { return $this->jumlahEksemplar > 0; }

    public function kurangiStok(): void
    {
        if (!$this->tersedia()) {
            throw new UnderflowException("Stok buku habis");
        }
        $this->jumlahEksemplar--;
        if ($this->jumlahEksemplar === 0) {
            $this->status = StatusKoleksi::DIPINJAM;
        }
    }

    public function tambahStok(): void
    {
        $this->jumlahEksemplar++;
        $this->status = StatusKoleksi::TERSEDIA;
    }

    public function getNomorInduk(): string { return $this->nomorInduk; }
    public function getJudul(): string { return $this->judul; }
    public function getStatus(): StatusKoleksi { return $this->status; }

    public function __toString(): string
    {
        return sprintf(
            '%-32s %-16s [%d eks, %d bab, status: %s]',
            $this->judul,
            $this->penulis,
            $this->jumlahEksemplar,
            count($this->bab),
            $this->status->value
        );
    }
}

final class Mahasiswa
{
    public function __construct(
        private readonly string $nim,
        private readonly string $nama,
        private readonly JenisKeanggotaan $jenis = JenisKeanggotaan::MAHASISWA,
    ) {
    }

    public function getNim(): string { return $this->nim; }
    public function getNama(): string { return $this->nama; }
    public function getJenis(): JenisKeanggotaan { return $this->jenis; }

    public function __toString(): string
    {
        return sprintf('%s %s (%s)', $this->nim, $this->nama, $this->jenis->value);
    }
}

final class Jurusan
{
    /** @var Mahasiswa[] */
    private array $mahasiswa = [];

    public function __construct(
        private readonly string $kode,
        private readonly string $nama,
    ) {
    }

    public function daftarkan(Mahasiswa $m): void
    {
        foreach ($this->mahasiswa as $existing) {
            if ($existing->getNim() === $m->getNim()) {
                return;
            }
        }
        $this->mahasiswa[] = $m;
    }

    public function keluarkan(Mahasiswa $m): void
    {
        foreach ($this->mahasiswa as $i => $existing) {
            if ($existing->getNim() === $m->getNim()) {
                unset($this->mahasiswa[$i]);
                $this->mahasiswa = array_values($this->mahasiswa);
                return;
            }
        }
    }

    /** @return Mahasiswa[] */
    public function getMahasiswa(): array { return $this->mahasiswa; }

    public function __toString(): string
    {
        return sprintf('%s - %s (%d mahasiswa)', $this->kode, $this->nama, count($this->mahasiswa));
    }
}