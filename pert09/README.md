# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [09] - [ Package, Namespace, dan Build Tool ] |
| **Tanggal** | [29-oct-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` pom.xml `
**Penjelasan Kode:**
Berkas konfigurasi proyek Maven yang mendefinisikan koordinat unik proyek (groupId: id.ac.univpancasila.perpustakaan, artifactId: perpustakaan, version: 1.0.0), target kompilasi <maven.compiler.release>25</maven.compiler.release>, dependensi eksternal com.google.code.gson:gson untuk serialisasi JSON, serta plugin exec-maven-plugin agar kelas utama dapat dijalankan langsung lewat perintah mvn exec:java.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_pomxml.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/pom_xml.png">

### 1.2. File ` Struktur Folder & Kode Sumber (src/main/java/...) `
Seluruh kode Sistem Perpustakaan ditata mengikuti struktur baku Maven (src/main/java/id/ac/univpancasila/perpustakaan/). Setiap berkas memiliki deklarasi package yang persis sama dengan jalur foldernya, dipisahkan ke dalam paket model (Buku.java, Anggota.java, Peminjaman.java), service (PerpustakaanService.java), util (Format.java yang menggunakan pustaka Gson dan type adapter untuk LocalDate), serta titik masuk App.java.

**Bukti Eksekusi (Screenshot):**
* **Struktur Proyek Maven**:
<img src="img/struct_java.png">

* **kode App.java & Format.java**:

**`App.java`**
<img src="img/app_java1.png">
<img src="img/app_java2.png">

**`Format.java`**
<img src="img/format_java.png">

### Output
**Output Program:**

<img src="img/compile_java.png">

<img src="img/depedency_tree.png">

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `composer.json`
**Penjelasan Kode:**
Berkas konfigurasi Composer untuk proyek univpancasila/perpustakaan yang mendefinisikan syarat versi PHP (^8.2 || ^8.4), dependensi eksternal nesbot/carbon (^2.72 || ^3.0, terkunci pada versi 3.15.1 di composer.lock), serta pemetaan autoload PSR-4 "Perpustakaan\\": "src/" untuk seluruh kode sumber utama di dalam folder src/.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src=" ">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="-">

### 2.2. Struktur Folder & Kode Sumber `(src/ & main.php)`
**Penjelasan Kode:**
Seluruh kelas PHP ditata mengikuti standar autoload PSR-4 dengan namespace yang sesuai jalur foldernya:

* src/Model/: Berisi Anggota.php, Bab.php, Buku.php (relasi komposisi dengan Bab), dan Peminjaman.php yang menggunakan Carbon (addDays() dan isoFormat()) untuk menghitung serta memformat tanggal jatuh tempo.

* src/Service/PerpustakaanService.php: Lapisan layanan yang mengelola koleksi buku, anggota, transaksi peminjaman (maksimal 3 pinjaman aktif), pengembalian, serta perhitungan denda keterlambatan harian (diffInDays()) berdasarkan jenis keanggotaan.

* src/Util/Format.php: Utilitas statis untuk memformat nominal Rupiah (formatRupiah()) dan tanggal berbahasa Indonesia (formatTanggal() dengan locale('id')).

* main.php: Titik masuk aplikasi yang menggantikan seluruh require_once manual dengan satu baris require __DIR__ . '/vendor/autoload.php';, lalu menjalankan simulasi daftar koleksi, transaksi peminjaman, dan perhitungan denda keterlambatan 5 hari.

**Bukti Eksekusi (Screenshot):**
* **Struktur Proyek Composer**:

<img src="img/struct_php.png">

* **Peminjaman.php**:

<img src="img/peminjaman_java.png">

* **main.php**:

<img src="img/main_php.png">

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Penerapan Maven (Java) dan Composer (PHP) menstandarkan struktur proyek sekaligus mengotomatiskan pengelolaan pustaka eksternal. Pada Java, kecocokan deklarasi package dengan jalur folder di src/main/java/... serta pom.xml memudahkan pengelolaan dependensi Gson, kompilasi, hingga eksekusi lewat mvn exec:java. Pada PHP, pemetaan autoload PSR-4 di composer.json menghilangkan ketergantungan pada require_once manual dan memungkinkan pemakaian pustaka nesbot/carbon untuk perhitungan jatuh tempo serta denda keterlambatan secara bersih. Selain itu, folder dependensi (vendor/) tidak perlu di-commit ke repositori karena versi pustaka sudah terkunci dengan konsisten di composer.lock.