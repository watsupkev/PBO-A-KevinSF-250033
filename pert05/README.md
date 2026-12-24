# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [05] - [ Polimorfisme ] |
| **Tanggal** | [01-Oct-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` BangunDatar.java, Lingkaran.java, Persegi.java, Segitiga.java, Trapesium.java `
**Penjelasan Kode:**
Di Java, setiap kelas dipisah ke dalam filenya masing-masing. Kelas induk abstract class BangunDatar menyimpan kontrak public abstract double luas() dan keliling(), sementara method toString() di induk memanggil kedua method tersebut secara polimorfik. Keempat kelas turunan (Lingkaran, Persegi, Segitiga, Trapesium) mewarisi BangunDatar dengan extends, memanggil super(...), dan meng-override perhitungan luas serta kelilingnya masing-masing.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_java.png">

### 1.2. File: ` Main.java `
Kelas Main menampung keempat objek dalam array bertipe induk BangunDatar[] daftar, mencetak tiap objek dan menjumlahkan total luas menggunakan perulangan for-each. Di bagian akhir, terdapat contoh downcasting dengan pattern matching if (b instanceof Lingkaran l) untuk mengambil jari-jari khusus milik Lingkaran.

### 1.3. File: ` AntiPatern.java & AntiPaternRefactor.java`
AntiPattern.java menunjukkan pendekatan non-polimorfik dengan record dan rangkaian if-else if menggunakan instanceof di method hitungLuas(). Sebaliknya, AntiPatternRefactor.java mengubahnya menjadi polimorfik menggunakan interface bangun sehingga tiap record mengimplementasikan luas() sendiri dan main() cukup memanggil b.luas() dalam satu perulangan.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/beforeanti_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/antipatern_java.png">

### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `BangunDatar.php`
**Penjelasan Kode:**
Berbeda dengan Java, seluruh hierarki BangunDatar (Lingkaran, Persegi, Segitiga, Trapesium) ditulis dalam satu berkas. Kelas induk memiliki method abstrak luas() dan keliling() serta __toString() dengan sprintf(). Perbedaan sintaks dan logika utamanya: konstruktor turunan memanggil parent::__construct(...), Lingkaran memakai konstanta M_PI dan operator pangkat ** 2, sedangkan Segitiga menghitung luas memakai rumus Heron (sqrt(...)) dan memvalidasi syarat ketidaksamaan segitiga.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/before_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_php.png">

### 2.2. File: ` Main.php `
Skrip main.php memuat kelas melalui require_once __DIR__ . '/BangunDatar.php';, menyimpan keempat objek dalam array $daftar, lalu menghitung total luas secara ringkas menggunakan array_sum(array_map(fn (BangunDatar $b): float => $b->luas(), $daftar)) dengan arrow function.

### 2.3. File: ` notifikasi.php `
File ini membuat kelas abstrak Notifikasi dengan constructor property promotion (protected readonly string $tujuan) serta method abstrak kirim(string $pesan) dan saluran(). Tiga turunannya (Email, SMS, WhatsApp) masing-masing mencetak format pesan yang berbeda. Fungsi kirimSemua(array $daftar, string $pesan) menerapkan polimorfisme murni dengan memanggil $notifikasi->kirim($pesan) di dalam foreach tanpa satu pun pengecekan instanceof, match, atau switch.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
kosong

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/notif_php.png">

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Dari praktikum Polimorfisme ini, dapat disimpulkan bahwa kontrak pada kelas abstrak (BangunDatar, Notifikasi) atau interface (bangun) memungkinkan berbagai tipe objek diperlakukan seragam dalam satu perulangan tanpa perlu percabangan instanceof maupun if-else, sehingga jauh lebih mudah diperluas dibanding pendekatan anti-pattern. Perbedaan utamanya tetap pada struktur dan sintaks: Java memisah kelas ke file berbeda, memakai extends/implements, super, Math.PI, dan pattern matching instanceof; sedangkan PHP menyatukan kelas dalam satu berkas, memakai parent::, M_PI, operator pangkat **, serta menjumlahkan total dengan array_sum() dan array_map().