# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [01] - [Paradigma OOP dan Lingkungan Pengembangan] |
| **Tanggal** | [3-Sept-2026] |

---

## 1. Implementasi Java

### 1.1. File: `HaloObjek.java`
**Penjelasan Kode:**
Di Java, semua kode wajib dibungkus di dalam kelas HaloObjek dan tipe data ditulis secara ketat (String) tanpa nilai awal pada atribut nama dan nim. Untuk menunjuk atribut milik objek dipakai this. (tanda titik), penggabungan teks memakai +, dan eksekusi program harus melalui titik masuk utama public static void main(String[] args).

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/beforeout_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/output java.png">

### Output
**Output Program:**

<img src="img/output java.png">

---

## 2. Implementasi PHP

### 2.1. File: `halo_objek.php`
**Penjelasan Kode:**
Di PHP, skrip diawali tag <?php dengan declare(strict_types=1); untuk pengetikan ketat, serta setiap variabel/properti diawali tanda $ dengan nilai awal string kosong (''). Konstruktor ditulis menggunakan nama khusus __construct(), akses properti memakai $this-> (tanda panah), penggabungan teks memakai titik (.), dan objek dapat langsung dibuat serta dicetak dengan echo di luar kelas tanpa memerlukan method main.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/beforeout_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/output php.png">

### Output
**Output Program:**

<img src="img/output php.png">

---

## 3. Kesimpulan
Dari praktikum ini, dapat disimpulkan bahwa konsep dasar OOP di Java dan PHP sama—mulai dari melindungi data dengan private, mengisi data lewat constructor, hingga merujuk ke objek itu sendiri (this di Java, $this-> di PHP). Perbedaannya hanya pada sintaks penulisan. Selain itu, satu method sapa() di dalam kelas dapat menghasilkan output yang berbeda karena setiap objek menyimpan datanya masing-masing.