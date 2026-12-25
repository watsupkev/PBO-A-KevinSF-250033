# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [12] - [ Prinsip SOLID dan Design Pattern Dasar ] |
| **Tanggal** | [19-Nov-2026] |

---

## 1. Implementasi Java

### 1.1. Package: `Repository/ `
**Penjelasan Kode:**
* BookRepository.java: Interface kontrak penyimpanan buku yang hanya mendefinisikan method yang dibutuhkan oleh LibraryService (simpan(Buku), cariByIsbn(String), cariSemua(), dan kurangiStok(Buku)), sesuai prinsip Interface Segregation dan Dependency Inversion.

<img src="img/BookRepository.png">

* InMemoryBookRepository.java: Implementasi penyimpanan in-memory berbasis LinkedHashMap<String, Buku> menggunakan buku.getNomorInduk() sebagai kunci. Method cariByIsbn() mengembalikan Optional.ofNullable(), cariSemua() mengembalikan salinan immutable via List.copyOf(data.values()), dan kurangiStok() mendelegasikan pengurangan stok ke objek Buku.

<img src="img/InMemoryBookRepository.png">

### 1.1. Package: ` Denda/ `
**Penjelasan Kode:**
* AturanDenda.java: Interface strategi perhitungan denda dengan method hitung(int hariTerlambat) dan nama().

<img src="img/AturanDenda.png">

* Implementasi Strategi:

    * DendaMahasiswa.java: Tarif Rp1.000/hari (Math.max(0, hariTerlambat) * 1_000).
    <img src="img/DendaMahasiswa.png">

    * DendaDosen.java: Tarif Rp500/hari (Math.max(0, hariTerlambat) * 500).
    <img src="img/DendaDosen.png">

    * DendaBebas.java: Selalu mengembalikan 0 untuk anggota kehormatan.
    <img src="img/DendaBebas.png">

    * DendaAlumni.java: Bukti penerapan Open-Closed Principle (menambah aturan denda baru untuk alumni bertarif Rp1.500/hari tanpa mengubah LibraryService).
    <img src="img/DendaAlumni.png">

* AturanDendaFactory.java: Factory dengan konstruktor privat dan method statis untuk(String jenisAnggota) yang memvalidasi input kosong/null serta memetakan "mahasiswa", "dosen", "kehormatan"/"bebas", dan "alumni" menggunakan switch expression (melempar IllegalArgumentException jika jenis tidak dikenal).

<img src="img/AturanDendaFactory.png">

### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. Namespace: `Repository/`
**Penjelasan Kode:**
* BookRepository.php: Interface kontrak penyimpanan buku yang mendefinisikan simpan(Buku $buku): void, cariByIsbn(string $isbn): ?Buku, cariSemua(): array, dan kurangiStok(Buku $buku): void.   
BookRepository.php

<img src="img/BookRepository-php.png">

* InMemoryBookRepository.php: Implementasi penyimpanan in-memory menggunakan array asosiatif $data dengan kunci $buku->getNomorInduk(). Method cariByIsbn() mengembalikan ?Buku (null jika tidak ada), cariSemua() mengembalikan array_values($this->data), dan kurangiStok() memanggil $buku->kurangiStok().

<img src="img/InMemoryBookRepository-php.png">

### 2.2. Namespace: `Denda/`
**Penjelasan Kode:**
* AturanDenda.php: Interface strategi perhitungan denda dengan method hitung(int $hariTerlambat): float dan nama(): string.

<img src="img/AturanDenda-php.png">

* Implementasi Strategi:

    * DendaMahasiswa.php: Tarif 1000.0/hari (max(0, $hariTerlambat) * self::TARIF_PER_HARI).   
<img src="img/DendaMahasiswa-php.png">

    * DendaDosen.php: Tarif 500.0/hari (max(0, $hariTerlambat) * self::TARIF_PER_HARI).   
<img src="img/DendaDosen-php.png">

    * DendaBebas.php: Selalu mengembalikan 0.0 untuk anggota kehormatan.   
<img src="img/DendaBebas-php.png">

    * DendaAlumni.php: Bukti penerapan Open-Closed Principle dengan tarif 1500.0/hari tanpa mengubah kode layanan utama.   
<img src="img/DendaAlumni-php.png">

* AturanDendaFactory.php: Factory dengan method statis untuk(string $jenisAnggota): AturanDenda yang memetakan jenis anggota (mahasiswa, dosen, kehormatan/bebas, dan alumni) menggunakan ekspresi match, serta melempar InvalidArgumentException jika jenis anggota tidak dikenal.*
<img src="img/AturanDendaFactory-php.png">

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Pada Pertemuan 12, penerapan prinsip SOLID diwujudkan melalui Repository Pattern (BookRepository & InMemoryBookRepository) untuk memisahkan kontrak penyimpanan data dari logika bisnis (DIP & ISP), serta Strategy Pattern + Factory (AturanDenda, 4 kelas strategi termasuk DendaAlumni, dan AturanDendaFactory) untuk mengganti rantai percabangan if-else sehingga aturan baru bisa ditambahkan tanpa mengubah layanan utama (OCP). Perbedaan implementasinya terletak pada fitur bahasa: Java memakai Optional<Buku>, List.copyOf(), dan switch expression, sedangkan PHP memakai tipe nullable ?Buku, array_values(), max(0, ...), dan ekspresi match.