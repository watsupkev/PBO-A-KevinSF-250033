<?php
declare(strict_types=1);

// ══ INTERFACE — kontrak "apa yang bisa dilakukan" ═══════════════
interface Movable
{
    public function bergerak(): void;
    public function kecepatanMaksimum(): float;
}

interface Fuelable
{
    public function isiBahanBakar(float $jumlah): void;
    public function kapasitasTangki(): float;
    public function tipeBahanBakar(): TipeBahanBakar;
}

// ══ ENUM (PHP 8.1+) — backed enum, punya nilai string ══════════
enum TipeBahanBakar: string
{
    case Bensin  = 'bensin';
    case Solar   = 'solar';
    case Listrik   = 'listrik';

    public function label(): string
    {
        return match ($this) {
            self::Bensin => 'Bensin',
            self::Solar => 'Solar',
            self::Listrik => 'Listrik',
        };  
    }

    public function hargaPerSatuan(): float
    {
        return match ($this) {
            self::Bensin => 12000,
            self::Solar => 10500,
            self::Listrik => 2500,
        };   
    }

    public function biayaPengisian(float $jumlah): float
    {
        return $jumlah * $this->hargaPerSatuan();
    }

    public function ramahLingkungan(): bool
    {
        return $this === self::Listrik;   
    }
}

trait Loggable
{
    public function log(string $pesan): void
    {
        printf("[%s] %s: %s\n", date('H:i:s'), static::class, $pesan) ;// TODO 6
    }
}

abstract class Kendaraan
{
    public function __construct(
        protected readonly string $merek,
        protected readonly int    $tahun,
    ) {}

    public function umur(int $tahunSekarang): int
    {
        return max(0, $tahunSekarang - $this->tahun);   // ganti
    }

    abstract public function jumlahRoda(): int;

    public function __toString(): string
    {
        return sprintf('%s (%d, %d roda)', $this->merek, $this->tahun, $this->jumlahRoda());
    }
}

final class Mobil extends Kendaraan implements Movable, Fuelable
{
    use Loggable;

    private float $isiTangki = 0;

    public function __construct(string $merek, int $tahun, private readonly float $kapasitas)
    {
        parent::__construct($merek, $tahun);
    }

    public function jumlahRoda(): int { return 4; }

    public function bergerak(): void {
        echo "{$this->merek} melaju di jalan raya \n";
    }
    public function kecepatanMaksimum(): float { return 180; }
    public function isiBahanBakar(float $jumlah): void {
        if ($jumlah <0){
            throw new InvalidArgumentException('jumlah nahan bakar harus lebih dari 0');
        }
        if ($this->isiTangki + $jumlah > $this->kapasitas){
            throw new InvalidArgumentException('Pengisian melebihi kapasitas');
        }
        $this->isiTangki += $jumlah;
    }

    public function kapasitasTangki(): float { return $this->kapasitas; }
    public function tipeBahanBakar(): TipeBahanBakar { return TipeBahanBakar::Bensin; }
    public function getIsiTangki(): float { return $this->isiTangki; }
}

final class Sepeda extends Kendaraan implements Movable{
    public function jumlahRoda(): int{
        return 2;
    }

    public function bergerak(): void{
        echo "{$this->merek} mengayuh di jalan \n";
    }
    public function kecepatanMaksimum(): float{
        return 40;
    }
}

final class Pesanan{
    use Loggable;
}
