package id.ac.univpancasila.perpustakaan.denda;

public class AturanDendaFactory {

    private AturanDendaFactory() {
    }

    public static AturanDenda untuk(String jenisAnggota) {
        if (jenisAnggota == null || jenisAnggota.isBlank()) {
            throw new IllegalArgumentException("Jenis anggota tidak boleh kosong.");
        }

        return switch (jenisAnggota.trim().toLowerCase()) {
            case "mahasiswa" -> new DendaMahasiswa();
            case "dosen" -> new DendaDosen();
            case "kehormatan", "bebas" -> new DendaBebas();
            case "alumni" -> new DendaAlumni();
            default -> throw new IllegalArgumentException("Jenis anggota tidak dikenal: " + jenisAnggota);
        };
    }
}
