# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [03] - [Construct anggota statis dan konstanta.] |
| **Tanggal** | [17-Sept-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` RekeningBank.java `
Kelas RekeningBank mendefinisikan tiga konstanta public static final double (BungaTahunan, BiayaAdmin, dan BatasNarik1) serta penghitung anggota statis private static int JumlahRekening = 0 untuk melacak total objek yang dibuat. Program menerapkan constructor overloading/delegation—konstruktor dua parameter memanggil konstruktor utama tiga parameter menggunakan this(nomor, pemilik, 0) sehingga seluruh validasi (nomor rekening tidak kosong dan saldo awal tidak negatif) cukup ditulis satu kali. Operasi setor(), tarik(), dan potongBiayaAdmin() (memakai Math.max(0, ...)) menjaga saldo tetap valid, sementara method statis getJumlahRekening() dan bungaSetahun() dapat dipanggil langsung lewat nama kelas.


**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_java.png">

### 1.2. File: ` Main.java `
Kelas Main menjadi titik masuk program yang mencetak jumlah rekening awal (0), membuat tiga objek RekeningBank (a, b dengan konstruktor ringkas, dan c), lalu mencetak ulang jumlah rekening yang berubah menjadi 3. Selanjutnya dilakukan uji setor 500.000, penolakan tarik 9.999.999 menggunakan blok try-catch (RuntimeException e), pemotongan biaya admin pada rekening Budi (tetap Rp0.00), serta perhitungan bunga setahun Ani menggunakan pemanggilan statis RekeningBank.bungaSetahun().


### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `RekeningBank.php`
Kelas RekeningBank mendefinisikan tiga konstanta public const float (bungaTahun, biayaAdmin, dan tarikSekali) serta properti statis private static int $jumlahRek = 0 untuk menghitung total objek yang dibuat. Karena PHP tidak mendukung constructor overloading, konstruktor utama __construct() memanfaatkan constructor property promotion (private readonly) dan default parameter (float $saldoAwal = 0), sekaligus dilengkapi named constructor statis rekeningPelajar() yang mengembalikan new static($nomor, $pemilik, 0). Validasi nomor kosong, saldo awal negatif, batas tarik, dan kecukupan saldo menggunakan InvalidArgumentException, akses konstanta/properti statis memakai self::, pemotongan admin memakai max(0.0, ...), serta format cetak menggunakan __toString() dengan number_format().


**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/before_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_php.png">

### 2.2. File: ` Main.php `
Skrip main.php memuat kelas melalui require_once __DIR__ . '/RekeningBank.php'; dan langsung dieksekusi di luar kelas tanpa method main. Program menampilkan jumlah rekening awal via RekeningBank::getJumlahRekening(), membuat tiga rekening ($b menggunakan named constructor RekeningBank::rekeningPelajar('222', 'Budi')), lalu mencetaknya. Selanjutnya dilakukan uji setor, penangkapan error penarikan berlebih dengan blok try-catch (RuntimeException | InvalidArgumentException $e), pemotongan biaya admin, dan perhitungan bunga setahun Ani yang diformat memakai printf() dan number_format().


### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Dari praktikum Konstruktor, Anggota Statis, dan Konstanta ini, dapat disimpulkan bahwa anggota statis dan konstanta milik kelas dapat digunakan untuk menyimpan aturan global (bunga, biaya admin, batas penarikan) serta melacak data bersama seperti jumlah rekening tanpa harus membuat objek terlebih dahulu. Perbedaan utamanya terletak pada cara membuat alternatif konstruktor dan sintaks: Java mendukung constructor overloading dan delegasi lewat this(...), sedangkan PHP memakai default parameter pada __construct(), named constructor statis (rekeningPelajar() dengan new static()), akses statis melalui self::, serta pemformatan angka dengan number_format().
