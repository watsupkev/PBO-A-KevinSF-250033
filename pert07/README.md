# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [07] - [ Relasi Objek dan UML Class Diagram ] |
| **Tanggal** | [15-Oct-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` model/Buku.java, model/Jurusan.java, service/PerpustakaanService.java `
**Penjelasan Kode:**
Di Java, kelas dikelompokkan dalam package (model dan service) dan memanfaatkan static nested class untuk membatasi siklus hidup objek bagian:

* Buku.java (Komposisi): Kelas Bab dibuat sebagai public static final class Bab dengan konstruktor private di dalam Buku, sehingga Bab hanya bisa dibuat lewat buku.tambahBab(...). Getter getBab() mengembalikan List.copyOf(bab) (salinan immutable) agar koleksi internal tidak bisa diubah dari luar.

* Jurusan.java (Agregasi): Jurusan menerima objek Mahasiswa dari luar lewat daftarkan(Mahasiswa m) dengan pengecekan Objects.requireNonNull() dan anti-duplikat berdasarkan NIM. Saat keluarkan() dipanggil dengan removeIf(...), objek Mahasiswa tetap hidup di luar Jurusan.

* PerpustakaanService.java: Lapisan layanan yang menyimpan List<Buku> dan menyediakan method tambahKoleksi(), cariKoleksi(), pinjam(), dan kembalikan().

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_java.png">

### 1.2. File: `Main.java`
**Penjelasan Kode:**
Kelas Main menguji komposisi Buku–Bab, membuktikan perlindungan enkapsulasi saat buku.getBab().clear() dipanggil di dalam blok try-catch (UnsupportedOperationException e), lalu menguji agregasi Jurusan Mahasiswa saat objek budi dikeluarkan tetapi tetap ada.

### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `relasi.php`
**Penjelasan Kode:**
Di PHP, seluruh enum, kelas model komposisi, dan agregasi ditulis dalam satu berkas tanpa package maupun nested class:

* Backed Enum: Dilengkapi enum JenisKeanggotaan: string (MAHASISWA, DOSEN, UMUM) dan enum StatusKoleksi: string (TERSEDIA, DIPINJAM, HILANG).

* Bab & Buku (Komposisi): Karena PHP tidak memiliki nested class, Bab dibuat terpisah sebagai final class dengan properti private readonly, dan tambahBab() menginstansiasi new Bab(...) di dalam Buku. kurangiStok() melempar UnderflowException saat stok habis dan otomatis mengubah status ke StatusKoleksi::DIPINJAM.

* Mahasiswa & Jurusan (Agregasi): daftarkan() mengecek duplikat NIM, sedangkan keluarkan() menghapus elemen array dengan unset() lalu merapikan indeks memakai array_values().

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/before_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_php.png">

### 2.2. File: `relasi.php`
**Penjelasan Kode:**
Skrip main.php memuat relasi.php lewat require_once, menguji komposisi Buku–Bab dan mencetak daftarnya dengan foreach, lalu menguji agregasi Jurusan–Mahasiswa saat $budi dikeluarkan dari $informatika namun objeknya tetap bisa dicetak.

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Dari praktikum Relasi Objek dan UML Class Diagram ini, dapat disimpulkan bahwa komposisi (Buku–Bab) mengikat siklus hidup objek bagian di dalam induknya dan melindungi koleksi dari modifikasi luar, sedangkan agregasi (Jurusan–Mahasiswa) menerima objek dari luar sehingga objek bagian tetap hidup meski dikeluarkan dari induknya. Perbedaan utamanya pada kedua bahasa: Java memakai package, static nested class dengan konstruktor private, dan List.copyOf() (unmodifiable list); sedangkan PHP tidak memiliki nested class, menggunakan backed enum (JenisKeanggotaan, StatusKoleksi), properti readonly, dan array_values() setelah unset().