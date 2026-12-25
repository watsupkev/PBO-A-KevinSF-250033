package id.ac.univpancasila.perpustakaan.denda;

public class DendaAlumni implements AturanDenda {

    private static final double TARIF_PER_HARI = 1_500;

    @Override
    public double hitung(int hariTerlambat) {
        return Math.max(0, hariTerlambat) * TARIF_PER_HARI;
    }

    @Override
    public String nama() {
        return "Alumni (Rp1.500/hari)";
    }
}
