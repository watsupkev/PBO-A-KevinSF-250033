# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [02] - [Class, Object and Encapsulation] |
| **Tanggal** | [10-Sept-2026] |

---

## 1. Implementasi Java

### 1.1. File: `Mahasiswa.java`
**Penjelasan Kode:**
Kelas Mahasiswa menerapkan enkapsulasi dengan menyimpan nim dan nama sebagai private final serta nilai (nilaiTugas, nilaiUts, nilaiUas) sebagai private, dilengkapi konstanta bobot (public static final double) dan batas nilai (private static final double). Pada konstruktor dilakukan validasi NIM kosong dan pengecekan rentang nilai 0–100 melalui method private static void pastikanNilaiSah(); jika tidak valid akan melempar IllegalArgumentException. Tersedia pula method nilaiAkhir(), hurufMutu(), getter (getNim(), getNama(), getNilaiAkhir()), serta override toString() dengan String.format() untuk mencetak rekap nilai.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/output_java.png">

### 1.2. File: `Main.java`
**Penjelasan Kode:**
Kelas Main berfungsi sebagai titik masuk utama (public static void main(String[] args)) untuk menguji Mahasiswa. Program membuat array objek Mahasiswa[] untuk menampilkan rekap nilai dengan perulangan for-each, lalu menggunakan blok try-catch (IllegalArgumentException e) untuk membuktikan bahwa objek berhasil menolak data yang tidak valid (nilai 150 dan NIM kosong).

<!-- **Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="-" alt="apa yang ditest?">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="-" alt="apa yang ditest?"> -->

### Output
**Output Program:**

<img src="img/output_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `mahasiswa.php`
**Penjelasan Kode:**
Kelas Mahasiswa menerapkan enkapsulasi dengan fitur constructor property promotion PHP 8, di mana $nim dan $nama memakai private readonly serta nilai tugas, UTS, dan UAS memakai private float langsung di parameter __construct(). Konstanta bobot (public const float) dan batas nilai (private const float) diakses di dalam kelas menggunakan self::, dengan validasi NIM memakai trim() dan pengecekan rentang 0–100 melalui self::pastikanNilaiSah() yang melempar InvalidArgumentException. Perhitungan nilai akhir dilakukan di nilaiAkhir(), penentuan huruf mutu memakai ekspresi match (true), serta format output cetak menggunakan __toString() dengan sprintf().

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/before_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/output_php.png">

### 2.2. File: `Main.php`
**Penjelasan Kode:**
Skrip main.php diawali require_once __DIR__ . '/Mahasiswa.php'; dan langsung dieksekusi di luar kelas tanpa membutuhkan method main. Program menyimpan objek Mahasiswa di dalam array $kelas, mencetak rekap nilai dengan perulangan foreach dan echo, lalu menggunakan blok try-catch (InvalidArgumentException $e) untuk menangkap error saat objek diberi data tidak valid (nilai 150 dan NIM kosong).

<!-- **Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="-" alt="apa yang ditest?">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="-" alt="apa yang ditest?"> -->

### Output
**Output Program:**

<img src="img/output_php.png">

---

## 3. Kesimpulan
Dari praktikum Class, Object, and Encapsulation ini, dapat disimpulkan bahwa enkapsulasi menjaga agar data objek selalu valid sejak awal dibuat melalui visibilitas private, konstanta, dan validasi di dalam konstruktor yang melempar exception jika aturan dilanggar. Perbedaan utamanya terletak pada fitur dan sintaks masing-masing bahasa: Java memakai atribut private final, blok if-else, override toString(), dan titik masuk main(); sedangkan PHP memakai constructor property promotion (private readonly), akses konstanta/method statis dengan self::, ekspresi match (true), __toString(), serta bisa langsung dieksekusi di luar kelas lewat require_once.