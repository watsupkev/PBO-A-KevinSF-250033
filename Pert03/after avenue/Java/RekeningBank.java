/**
 * Sesi 3 — constructor berdelegasi, anggota statis, dan konstanta.
 *
 * Invariant:
 *   1. saldo tidak pernah negatif
 *   2. nomor rekening tidak berubah setelah objek dibuat
 *   3. setoran dan penarikan selalu bernilai positif
 */
public class RekeningBank {

    public static final double BungaTahunan = 0.025;
    public static final double BiayaAdmin = 5000;
    public static final double BatasNarik1 = 5000000;

    private static int JumlahRekening = 0;


    private final String nomor;
    private final String pemilik;
    private double saldo;

    public RekeningBank(String nomor, String pemilik) {
        this(nomor, pemilik, 0);
    }

    /** Constructor lengkap — SATU-SATUNYA tempat validasi berada. */
    public RekeningBank(String nomor, String pemilik, double saldoAwal) {
        if (nomor == null || nomor.isEmpty()){
            throw new IllegalArgumentException("Nomor Rekening Gak Boleh Kosong");
        }

        if (saldoAwal < 0){
            throw new IllegalArgumentException("Saldo Gak Boleh Negatif");
        }

        this.nomor = nomor;
        this.pemilik = pemilik;
        this.saldo = saldoAwal;
        JumlahRekening++;
    }

    public void setor(double jumlah) {
        // TODO 6: tolak jumlah <= 0, lalu tambahkan ke saldo.
        if (jumlah <= 0){
            throw new  IllegalArgumentException("Jumlah setoran harus positif");
        }
        saldo += jumlah;
    }

    public void tarik(double jumlah) {
        if (jumlah <= 0){
            throw new IllegalArgumentException("Jumlah penarikan harus positif!");
        }
        if (jumlah > saldo){
            throw new IllegalArgumentException("Saldo tidak mencukupi!");
        }
        if (jumlah > BatasNarik1){
            throw new IllegalArgumentException("Melebihi batas Penarikan!");
        }
        saldo -= jumlah;
    }

    public void potongBiayaAdmin() {
        saldo = Math.max(0, saldo - BiayaAdmin);
        }

        public static int getJumlahRekening() {
        return JumlahRekening;
    }


    public static double bungaSetahun(double pokok) {
        return pokok * BungaTahunan;   
    }

    public double getSaldo()  { return saldo; }
    public String getNomor()  { return nomor; }

    @Override
    public String toString() {
        return String.format("Rekening[%s] %-14s Rp%,.2f", nomor, pemilik, saldo);
    }
}
