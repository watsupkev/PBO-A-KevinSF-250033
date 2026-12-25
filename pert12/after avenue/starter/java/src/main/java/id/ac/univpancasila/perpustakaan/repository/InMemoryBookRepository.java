package id.ac.univpancasila.perpustakaan.repository;

import id.ac.univpancasila.perpustakaan.model.Buku;

import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;
import java.util.Optional;

public class InMemoryBookRepository implements BookRepository {

    private final Map<String, Buku> data = new LinkedHashMap<>();

    @Override
    public void simpan(Buku buku) {
        data.put(buku.getNomorInduk(), buku);
    }

    @Override
    public Optional<Buku> cariByIsbn(String isbn) {
        return Optional.ofNullable(data.get(isbn));
    }

    @Override
    public List<Buku> cariSemua() {
        return List.copyOf(data.values());
    }

    @Override
    public void kurangiStok(Buku buku) {
        buku.kurangiStok();
    }
}
