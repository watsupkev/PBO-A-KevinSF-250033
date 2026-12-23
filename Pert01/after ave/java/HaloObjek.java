/**
 * Sesi 1 — objek pertama Anda. */
public class HaloObjek {
    private String nama;
    private String nim;

    public HaloObjek(String nama, String nim) {
        this.nama = nama;
        this.nim = nim;
    }

    public String sapa() {
        return "halo, " + this.nama + "(" + this.nim + ")";
    }

    public static void main(String[] args) {
        HaloObjek saya = new HaloObjek("Kevin", "2025033");
        System.out.println(saya.sapa());

        HaloObjek temanSekelas = new HaloObjek("Budi Santoso", "2024002");
        System.out.println(temanSekelas.sapa());

        System.out.println();
        System.out.println("Pertanyaan untuk direnungkan:");
        System.out.println("  Baris mana di atas yang MEMBUAT objek?");
        System.out.println("  Baris mana yang hanya MENDEKLARASIKAN kelas?");
        System.out.println("  Mengapa kedua objek di atas bisa menyapa dengan nama berbeda,");
        System.out.println("  padahal method sapa() hanya ditulis satu kali?");
    }
}
