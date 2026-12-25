# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [11] - [ Collections, Generics, dan Operasi Fungsional ] |
| **Tanggal** | [12-Nov-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` Repository.java `
**Penjelasan Kode:**
Kelas generik `Repository<T>` sebagai tempat penyimpanan data berbasis `LinkedHashMap<String, T>` agar urutan penyimpanan tetap terjaga:

* Menggunakan `Function<T, String>` (pengambilKunci) untuk mengekstrak kunci/ID unik dari setiap objek tanpa terikat pada satu tipe kelas tertentu.

* Method `cariById()` mengembalikan `Optional<T>` untuk mencegah `NullPointerException` saat data tidak ditemukan.

* Method `cariSemua()` mengembalikan `List.copyOf()` (salinan immutable) agar koleksi internal tidak bisa dimodifikasi langsung dari luar kelas.

### Output
**Output Program Main:**

<img src="img/outMain_java.png">

**Output Program App:**

<img src="img/outApp_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `KoleksiBuku.php`
**Penjelasan Kode:**
Karena PHP tidak memiliki generics seperti Java, kelas KoleksiBuku dibuat sebagai typed collection class yang memvalidasi tipe Buku pada setiap item, dilengkapi anotasi PHPDoc (@var array<string,Buku>, @param Buku[], @return Buku[]), serta mengimplementasikan IteratorAggregate dan Countable agar objeknya dapat dipakai langsung pada foreach maupun count():

* Penyimpanan & Pencarian: simpan(Buku $b) menyimpan buku dengan kunci nomor induk/ISBN ($this->items[$b->getNomorInduk()]), cariByIsbn(string $isbn) mengembalikan ?Buku (null jika tidak ditemukan), dan semua() mengembalikan array terindeks ulang lewat array_values().

* Operasi Fungsional Koleksi:

    * filter(callable $predikat): Mengembalikan instance KoleksiBuku baru memakai array_filter($this->items, $predikat) (array dulu, lalu callable) dan dirapikan dengan array_values().

    * map(callable $f): Mengembalikan array hasil pemetaan memakai array_map($f, array_values($this->items)) (callable dulu, lalu array).

    * jumlahkan(callable $f): Menghitung total agregasi (float) atas seluruh item menggunakan array_reduce().

    * kelompokkan(callable $kunci): Mengelompokkan buku ke dalam array asosiatif berdasarkan kunci hasil $kunci($b).

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Pada Pertemuan 11, konsep penyimpanan koleksi yang aman secara tipe (type-safe) diterapkan dengan cara berbeda pada kedua bahasa. Java memanfaatkan generics bawaan melalui `Repository<T>` berbasis `LinkedHashMap<String, T>`, `Function<T, String>` untuk pengambilan kunci, `Optional<T>` di `cariById()`, serta `List.copyOf()` untuk menjaga immutability, dan diuji menggunakan JUnit 5 (mvn test). Sementara itu, PHP (yang tidak memiliki generics) menggunakan pendekatan typed collection class pada KoleksiBuku dengan validasi type hint Buku, anotasi PHPDoc, implementasi IteratorAggregate & Countable, serta method pemrosesan fungsional (filter(), map(), jumlahkan(), dan kelompokkan()).