# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [10] - [ Exception Handling dan Pemrograman Defensif ] |
| **Tanggal** | [05-Nov-2026] |

---

## 1. Implementasi Java

### 1.1. Package `exception/`
Seluruh kelas exception domain diturunkan dari satu induk abstrak PerpustakaanException (extends RuntimeException / unchecked), sehingga pemanggil dapat menangkap semua error bisnis sekaligus dalam satu blok catch tanpa ikut menelan bug pemrograman lain. Masing-masing subkelas membawa data konteks (bukan sekadar teks pesan) agar sistem dapat mengolahnya kembali:

* AnggotaTidakDitemukanException.java: Menyimpan atribut idAnggota beserta getter getIdAnggota().
<img src="img/pakage_ex2.png">

* BukuTidakDitemukanException.java: Menyimpan atribut isbn beserta getter getIsbn().
<img src="img/pakage_ex5.png">

* BukuSedangDipinjamException.java: Menyimpan dua data, yaitu isbn dan judul (dengan getIsbn() dan getJudul()).
<img src="img/pakage_ex4.png">

* BatasPinjamTerlampauiException.java: Menyimpan idAnggota dan batas maksimum peminjaman (getIdAnggota() dan getBatas()).
<img src="img/pakage_ex3.png">



### 1.2. File `service/LibraryServiceKotor.java`
**Penjelasan:**
Menyimpan data stok, judul, dan pinjaman menggunakan HashMap dengan konstanta BATAS_PINJAM = 3. Method pinjam() sengaja ditulis bersarang 4 tingkat if-else dan hanya mengembalikan true/false sehingga pemanggil tidak bisa mengetahui alasan pasti mengapa peminjaman gagal.

<img src="img/service_libdirt.png">

### 1.3. File `service/LibraryService.java`
**Penjelasan:**
Menyimpan data stok, judul, dan pinjaman menggunakan HashMap dengan konstanta BATAS_PINJAM = 3. Method pinjam() sengaja ditulis bersarang 4 tingkat if-else dan hanya mengembalikan true/false sehingga pemanggil tidak bisa mengetahui alasan pasti mengapa peminjaman gagal.

<img src="img/service_lib.png">

### 1.4. File `service/LibraryService.java`
**Penjelasan:**
Mengelola interaksi form konsol melalui tiga method statis:

* tambahAnggota(): Memvalidasi agar idAnggota tidak kosong sebelum memanggil libService.daftarkanAnggota().

* tambahBuku(): Memvalidasi isbn dan judul tidak kosong, lalu membungkus Integer.parseInt() dalam try-catch (NumberFormatException) dan menolak jumlah eksemplar <= 0.

* pinjamBuku(): Berjalan dalam loop while (true) (berhenti saat mengetik 'exit'). Error domain ditangkap lewat satu blok catch (PerpustakaanException e) dan dibongkar datanya menggunakan pattern matching instanceof (fitur Java 17) untuk menampilkan detail spesifik (ISBN, Id Anggota, Judul Buku, atau Batas Maksimum). Juga menangani NoSuchElementException saat input berakhir.

<img src="img/service_perpus.png">

### 1.5. File `Main.java`
**Penjelasan:**
Titik masuk aplikasi yang menginisialisasi LibraryService dan Scanner, lalu menampilkan menu utama interaktif menggunakan switch-arrow (1. Tambah Anggota, 2. Tambah Buku, 3. Pinjam Buku, 0. Keluar). Seluruh loop menu dibungkus try-catch (NoSuchElementException e) agar program berhenti dengan rapi jika input stream terputus.

### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. Namespace `Perpustakaan\Exception\`
**Penjelasan Kode:**
Di PHP tidak ada checked exception—semua exception setara dengan unchecked di Java. Seluruh exception domain diturunkan dari kelas abstrak PerpustakaanException (extends RuntimeException), dan memanfaatkan constructor property promotion dengan properti private readonly untuk menyimpan data konteks:

* AnggotaTidakDitemukanException.php: Membawa $idAnggota dengan getter getIdAnggota(). 
<img src="img/space_ex2.png">  

* BukuTidakDitemukanException.php: Membawa $isbn dengan getter getIsbn().
<img src="img/space_ex1.png">     

* BukuSedangDipinjamException.php: Membawa $isbn dan $judul (getIsbn() dan getJudul()).   
<img src="img/space_ex4.png">  

* BatasPinjamTerlampauiException.php: Membawa $idAnggota dan $batas (getIdAnggota() dan getBatas()).
<img src="img/space_ex4.png">  

### 2.2. File: `Service/LibraryServiceKotor.php`
**Penjelasan Kode:**
Menyimpan $stok, $judul, dan $pinjaman dalam array asosiatif dengan konstanta BATAS_PINJAM = 3. Method pinjam() masih bersarang 4 tingkat if-else dan hanya mengembalikan bool (true/false), sehingga pemanggil tidak mengetahui penyebab kegagalan.

<img src="img/php_servicelibdirt.png">

### 2.3. File: `Service/LibraryService.php`
**Penjelasan Kode:**
Hasil refaktor dari LibraryServiceKotor.php. Method pinjam() diubah menggunakan pola guard clause yang memeriksa kondisi dengan array_key_exists(), langsung melempar exception domain yang sesuai saat melanggar aturan, lalu mengurangi $this->stok[$isbn] dan menambah $this->pinjaman[$idAnggota] di tingkat paling luar. Juga menyediakan getSemuaJudul() untuk kebutuhan ekspor laporan.

<img src="img/php_servicelib.png">

### 2.4. File: `main.php`
**Penjelasan Kode:**
Memuat kelas lewat vendor/autoload.php (dengan fallback spl_autoload_register untuk prefix Perpustakaan\\). Skrip menjalankan 7 skenario uji array $percobaan menggunakan foreach dan menangkap error dalam blok catch (PerpustakaanException $e). Setelah itu, fungsi createReport() membuka berkas laporan_buku.txt dengan fopen(), menuliskan tabel stok dan status buku (Tersedia / Tidak Tersedia), serta menjamin penutupan berkas secara aman menggunakan fclose() di dalam blok finally.

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Penerapan exception handling dan pemrograman defensif membuat aplikasi Sistem Perpustakaan tetap stabil dan memberikan pesan kesalahan yang jelas saat menghadapi input atau kondisi data yang tidak valid. Pola refaktor guard clause pada LibraryService (baik di Java maupun PHP) berhasil memangkas nested if-else 4 tingkat dari LibraryServiceKotor menjadi alur yang bersih dengan custom exception pembawa data. Perbedaan utamanya: Java menggabungkan validasi dengan menu interaktif konsol dan pattern matching instanceof, sedangkan PHP menggunakan constructor property promotion (private readonly), tidak memiliki checked exception, serta menekankan penutupan resource berkas laporan_buku.txt secara aman menggunakan blok finally.