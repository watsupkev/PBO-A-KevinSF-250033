# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [13] - [Menelusuri dan Memodifikasi Aplikasi Laravel ] |
| **Tanggal** | [26-Nov-2026] |

---

## 1. Implementasi Java

### 1.1. Struktur Folder & Kode Sumber: `src/main/java/... `
**Penjelasan Kode:**
Seluruh kode Sistem Perpustakaan ditata mengikuti struktur baku Maven (src/main/java/id/ac/univpancasila/perpustakaan/). Setiap berkas memiliki deklarasi package yang persis sama dengan jalur foldernya, dipisahkan ke dalam paket model (Buku.java, Anggota.java, Peminjaman.java), service (PerpustakaanService.java), util (Format.java yang menggunakan pustaka Gson dan type adapter untuk LocalDate), serta titik masuk App.java.

<img src="img/app.java.png">

<img src="img/format.java.png">


### Output
**Output Program:**

<img src="img/compile_java.png">

<img src="img/depedency_tree.png">

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. Struktur Folder & Kode Sumber: `src/ & main.php`
**Penjelasan Kode:**
* `src/Model/`: Berisi Anggota.php, Bab.php, Buku.php (relasi komposisi dengan Bab), dan Peminjaman.php yang menggunakan Carbon (addDays() dan isoFormat()) untuk menghitung serta memformat tanggal jatuh tempo.

<img src="img/anggota.php.png">
<img src="img/bab.php.png">
<img src="img/buku.php.png">

* `src/Service/PerpustakaanService.php`: Lapisan layanan yang mengelola koleksi buku, anggota, transaksi peminjaman (maksimal 3 pinjaman aktif), pengembalian, serta perhitungan denda keterlambatan harian (diffInDays()) berdasarkan jenis keanggotaan.

<img src="img/PerpustakaanService.php.png">

* `src/Util/Format.php`: Utilitas statis untuk memformat nominal Rupiah (formatRupiah()) dan tanggal berbahasa Indonesia (formatTanggal() dengan locale('id')).

<img src="img/format.php.png">

* `main.php`: Titik masuk aplikasi yang menggantikan seluruh require_once manual dengan satu baris require __DIR__ . '/vendor/autoload.php';, lalu menjalankan simulasi daftar koleksi, transaksi peminjaman, dan perhitungan denda keterlambatan 5 hari.

<img src="img/main.php.png">

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Penerapan Maven (Java) dan Composer (PHP) menstandarkan struktur proyek sekaligus mengotomatiskan pengelolaan pustaka eksternal. Pada Java, kecocokan deklarasi package dengan jalur folder di src/main/java/... serta pom.xml memudahkan pengelolaan dependensi Gson, kompilasi, hingga eksekusi lewat mvn exec:java. Pada PHP, pemetaan autoload PSR-4 di composer.json menghilangkan ketergantungan pada require_once manual dan memungkinkan pemakaian pustaka nesbot/carbon untuk perhitungan jatuh tempo serta denda keterlambatan secara bersih. Selain itu, folder dependensi (vendor/) tidak perlu di-commit ke repositori karena versi pustaka sudah terkunci dengan konsisten di composer.lock.