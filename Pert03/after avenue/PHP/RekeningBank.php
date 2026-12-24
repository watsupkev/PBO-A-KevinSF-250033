<?php
declare(strict_types=1);

/**
 * Sesi 3 — PHP tidak punya constructor overloading.
 * Padanannya: default parameter + named constructor (static factory).
 */
class RekeningBank
{
    public const float bungaTahun = 0.025;
    public const float biayaAdmin = 5000;
    public const float tarikSekali = 5000000;

    private static int $jumlahRek = 0;

    private float $saldo;

    /**
     * Default parameter menggantikan constructor overloading.
     * TODO 3: lengkapi validasi nomor kosong dan saldo awal negatif.
     * TODO 4: naikkan penghitung jumlah rekening.
     */
    public function __construct(
        private readonly string $nomor,
        private readonly string $pemilik,
        float $saldoAwal = 0,
    ) {
        if ($this->nomor === ''){
            throw new InvalidArgumentException("Nomor Rekening tidak boleh kosong");
        }
        if ($saldoAwal < 0){
            throw new InvalidArgumentException("saldo awal tidak boleh negatif");
        }
        $this->saldo = $saldoAwal;
        self::$jumlahRek++;
    }

    public static function rekeningPelajar(string $nomor, string $pemilik): static
    {
        return new static($nomor, $pemilik, 0);
    }

    public function setor(float $jumlah): void
    {
        if ($jumlah <= 0){
            throw new InvalidArgumentException("jumlah setoran harus bernilai positif");
        }
        $this->saldo += $jumlah;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0){
            throw new InvalidArgumentException("jumlah tarik harus bernilai positif");
        }
        if ($jumlah > self::tarikSekali) {
            throw new InvalidArgumentException("Jumlah penarikan melebihi batas sekali transaksi");
        }
        if ($jumlah > $this->saldo) {
            throw new InvalidArgumentException(sprintf(
                "Saldo tidak mencukupi. Saldo saat ini: %.2f, diminta: %.2f",
                $this->saldo,
                $jumlah
            ));
        }
        $this->saldo -= $jumlah;
    }

    /** TODO 8 */
    public function potongBiayaAdmin(): void
    { $this->saldo = max (0.0, $this->saldo - self::biayaAdmin); }

    /** TODO 9 */
    public static function getJumlahRekening(): int
    {
        return self::$jumlahRek;
    }

    /** TODO 10 */
    public static function bungaSetahun(float $pokok): float
    {
        return $pokok * self::bungaTahun;
    }

    public function getSaldo(): float { return $this->saldo; }
    public function getNomor(): string { return $this->nomor; }

    public function __toString(): string
    {
        return sprintf('Rekening[%s] %-14s Rp%s',
            $this->nomor, $this->pemilik, number_format($this->saldo, 2, ',', '.'));
    }
}
