package id.ac.univpancasila.perpustakaan;

import id.ac.univpancasila.perpustakaan.model.Anggota;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.model.Peminjaman;
import id.ac.univpancasila.perpustakaan.repository.BookRepository;
import id.ac.univpancasila.perpustakaan.repository.InMemoryBookRepository;
import id.ac.univpancasila.perpustakaan.service.PerpustakaanService;
import id.ac.univpancasila.perpustakaan.util.Format;

import java.time.LocalDate;

public class Main {

    public static void main(String[] args) {
        BookRepository repo = new InMemoryBookRepository();
        PerpustakaanService service = new PerpustakaanService(repo);

        // Tambah buku
        service.tambahKoleksi(new Buku("B-001", "Pemrograman Berorientasi Objek", "Dr. A. W. Pribadi", 3));
        service.tambahKoleksi(new Buku("B-002", "Struktur Data & Algoritma", "Ir. Budi Raharjo", 2));
        service.tambahKoleksi(new Buku("B-003", "Rekayasa Perangkat Lunak", "Prof. R. Pressman", 2));
        service.tambahKoleksi(new Buku("B-004", "Clean Code", "Robert C. Martin", 2));

        // Daftarkan 4 jenis anggota (termasuk Alumni)
        service.daftarkanAnggota(new Anggota("M-001", "Siti Aisyah", "Mahasiswa"));
        service.daftarkanAnggota(new Anggota("D-001", "Dr. Hendra Gunawan", "Dosen"));
        service.daftarkanAnggota(new Anggota("K-001", "Prof. Tamu", "Kehormatan"));
        service.daftarkanAnggota(new Anggota("AL-001", "Kevin SF", "Alumni"));

        LocalDate tglPinjam = LocalDate.of(2026, 12, 1);

        Peminjaman p1 = service.pinjam("M-001", "B-001", tglPinjam, 7);
        Peminjaman p2 = service.pinjam("D-001", "B-002", tglPinjam, 7);
        Peminjaman p3 = service.pinjam("K-001", "B-003", tglPinjam, 7);
        Peminjaman p4 = service.pinjam("AL-001", "B-004", tglPinjam, 7);

        // Simulasi terlambat 4 hari
        LocalDate tglKembali = tglPinjam.plusDays(11);

        System.out.println("=== HASIL UJI DENDA (TERLAMBAT 4 HARI) ===");
        System.out.println("Mahasiswa  : " + Format.formatRupiah(service.kembalikan(p1.getIdPeminjaman(), tglKembali)));
        System.out.println("Dosen      : " + Format.formatRupiah(service.kembalikan(p2.getIdPeminjaman(), tglKembali)));
        System.out.println("Kehormatan : " + Format.formatRupiah(service.kembalikan(p3.getIdPeminjaman(), tglKembali)));
        System.out.println("Alumni     : " + Format.formatRupiah(service.kembalikan(p4.getIdPeminjaman(), tglKembali)));
    }
}