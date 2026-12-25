package id.ac.univpancasila.perpustakaan.service;

import id.ac.univpancasila.perpustakaan.denda.AturanDenda;
import id.ac.univpancasila.perpustakaan.denda.AturanDendaFactory;
import id.ac.univpancasila.perpustakaan.model.Anggota;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.model.Peminjaman;
import id.ac.univpancasila.perpustakaan.repository.BookRepository;

import java.time.LocalDate;
import java.time.temporal.ChronoUnit;
import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

/**
 * Lapisan layanan sistem perpustakaan.
 */
public class PerpustakaanService {

    private final BookRepository bookRepository;
    private final List<Anggota> daftarAnggota = new ArrayList<>();
    private final List<Peminjaman> daftarPeminjaman = new ArrayList<>();
    private int counterPeminjaman = 1;

    public PerpustakaanService(BookRepository bookRepository) {
        if (bookRepository == null) {
            throw new IllegalArgumentException("BookRepository tidak boleh null.");
        }
        this.bookRepository = bookRepository;
    }

    public void tambahKoleksi(Buku buku) {
        if (buku != null && cariKoleksi(buku.getNomorInduk()) == null) {
            bookRepository.simpan(buku);
        }
    }

    public Buku cariKoleksi(String nomorInduk) {
        return bookRepository.cariByIsbn(nomorInduk).orElse(null);
    }

    public List<Buku> getDaftarKoleksi() {
        return bookRepository.cariSemua();
    }

    public void daftarkanAnggota(Anggota anggota) {
        if (anggota != null && cariAnggota(anggota.getNomorAnggota()) == null) {
            daftarAnggota.add(anggota);
        }
    }

    public Anggota cariAnggota(String nomorAnggota) {
        for (Anggota a : daftarAnggota) {
            if (a.getNomorAnggota().equalsIgnoreCase(nomorAnggota)) {
                return a;
            }
        }
        return null;
    }

    public List<Anggota> getDaftarAnggota() {
        return Collections.unmodifiableList(daftarAnggota);
    }

    public Peminjaman pinjam(String nomorAnggota, String nomorInduk, LocalDate tanggalPinjam, int lamaHari) {
        Anggota anggota = cariAnggota(nomorAnggota);
        if (anggota == null) {
            throw new IllegalArgumentException("Anggota tidak ditemukan: " + nomorAnggota);
        }

        Buku buku = cariKoleksi(nomorInduk);
        if (buku == null) {
            throw new IllegalArgumentException("Buku tidak ditemukan: " + nomorInduk);
        }

        if (!buku.tersedia()) {
            throw new IllegalStateException("Stok buku sedang habis: " + buku.getJudul());
        }

        long pinjamanAktif = daftarPeminjaman.stream()
                .filter(p -> p.getAnggota().getNomorAnggota().equals(nomorAnggota) && !p.sudahKembali())
                .count();
        if (pinjamanAktif >= 3) {
            throw new IllegalStateException("Anggota " + anggota.getNama() + " sudah mencapai batas maksimal 3 peminjaman.");
        }

        bookRepository.kurangiStok(buku);
        String idPeminjaman = String.format("PJ-%03d", counterPeminjaman++);
        Peminjaman peminjaman = new Peminjaman(idPeminjaman, anggota, buku, tanggalPinjam, lamaHari);
        daftarPeminjaman.add(peminjaman);
        return peminjaman;
    }

    public long kembalikan(String idPeminjaman, LocalDate tanggalKembali) {
        Peminjaman peminjaman = daftarPeminjaman.stream()
                .filter(p -> p.getIdPeminjaman().equalsIgnoreCase(idPeminjaman))
                .findFirst()
                .orElseThrow(() -> new IllegalArgumentException("Data peminjaman tidak ditemukan: " + idPeminjaman));

        if (peminjaman.sudahKembali()) {
            throw new IllegalStateException("Peminjaman ini sudah dikembalikan sebelumnya.");
        }

        peminjaman.setTanggalKembali(tanggalKembali);
        peminjaman.getBuku().tambahStok();

        return hitungDenda(peminjaman);
    }

    public long hitungDenda(Peminjaman peminjaman) {
        if (peminjaman.getTanggalKembali() == null) {
            return 0;
        }

        long terlambatHari = ChronoUnit.DAYS.between(peminjaman.getTanggalJatuhTempo(), peminjaman.getTanggalKembali());
        if (terlambatHari <= 0) {
            return 0;
        }

        AturanDenda aturan = AturanDendaFactory.untuk(peminjaman.getAnggota().getJenisKeanggotaan());
        return (long) aturan.hitung((int) terlambatHari);
    }

    public List<Peminjaman> getDaftarPeminjaman() {
        return Collections.unmodifiableList(daftarPeminjaman);
    }
}