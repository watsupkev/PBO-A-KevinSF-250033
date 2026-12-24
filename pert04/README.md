# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [04] - [Inheritance (Warisan)] |
| **Tanggal** | [24-sept-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` Pegawai.java, PegawaiTetap.java, PegawaiKontrak.java, Dosen.java, PegawaiHarian.java `
**Penjelasan Kode:**
Di Java, setiap kelas dipisah ke dalam filenya masing-masing. Kelas induk abstract class Pegawai menyimpan atribut protected final (nip, nama, gajiPokok) beserta validasi gaji pokok negatif, method hitungGaji(), dan method abstrak jenis().

* PegawaiTetap mewarisi Pegawai dengan extends, memanggil super(...), dan meng-override hitungGaji() untuk menambah tunjangan masa kerja (2% per tahun, maksimal 40%).

* PegawaiKontrak mewarisi Pegawai tanpa meng-override hitungGaji() karena langsung memakai gaji pokok induk.

* Dosen mewarisi PegawaiTetap (multilevel inheritance) dan meng-override hitungGaji() dengan menambahkan tunjanganFungsional nominal tetap (Rp1.500.000).

* PegawaiHarian mewarisi Pegawai dengan meneruskan gaji pokok 0 ke super(nip, nama, 0), lalu menghitung gaji dari upahPerHari * hariKerja.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_java.png">

### 1.2. File: ` Main.java `
Kelas Main menjadi titik masuk utama yang menyimpan keempat objek ke dalam array bertipe induk Pegawai[] daftar, menampilkan tiap baris melalui perulangan for-each, dan menjumlahkan total beban gaji secara manual memakai variabel total.

### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `halo_objek.php`
**Penjelasan Kode:**
Berbeda dengan Java, seluruh hierarki kelas di PHP ditaruh dalam satu berkas Pegawai.php. Kelas induk abstract class Pegawai memakai constructor property promotion (protected readonly) dan validasi gaji negatif menggunakan InvalidArgumentException. Pemanggilan konstruktor dan method induk memakai parent::__construct() dan parent::hitungGaji() (bukan super). Perbedaan logika lainnya: Dosen memakai konstanta persentase TUNJANGAN_FUNGSIONAL = 0.10 (+10% dari gaji PegawaiTetap), sedangkan PegawaiHarian meneruskan $gajiPerHari ke $gajiPokok induk lalu mengalikannya dengan $this->hariKerja.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/before_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_php.png">

### 2.2. File: ` Main.php `
Skrip main.php memuat kelas via require_once __DIR__ . '/Pegawai.php';, menyimpan keempat objek di array $daftar, dan menghitung total beban gaji dengan fungsi bawaan array_sum(array_map(fn (Pegawai $p): float => $p->hitungGaji(), $daftar)) menggunakan arrow function.

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Dari praktikum Pewarisan (Inheritance) ini, dapat disimpulkan bahwa kelas abstrak Pegawai dapat menjadi kerangka bersama untuk berbagai jenis turunan (PegawaiTetap, PegawaiKontrak, Dosen, dan PegawaiHarian) sehingga kode tidak perlu ditulis berulang dan perhitungan gaji dapat diproses secara polimorfik melalui satu daftar bertipe Pegawai. Perbedaan utama terlihat pada struktur dan sintaks: Java memisah setiap kelas ke file sendiri, memakai kata kunci super dan anotasi @Override, serta menjumlahkan total dengan perulangan manual; sedangkan PHP menyatukan hierarki dalam satu file, memakai parent::, constructor property promotion, serta menjumlahkan total secara ringkas memakai array_sum() dan array_map().