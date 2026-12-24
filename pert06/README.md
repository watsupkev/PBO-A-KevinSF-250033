# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [06] - [ Abstract Class, Interface, Enum, dan Trait ] |
| **Tanggal** | [08-Oct-2026] |

---

## 1. Implementasi Java

### 1.1. File: ` Kendaraan.java, Movable.java, Fuelable.java, TipeBahanBakar.java, Mobil.java, Sepeda.java `
**Penjelasan Kode:**
Di Java, setiap abstract class, interface, enum, dan kelas dipisah ke berkasnya masing-masing:

* Kendaraan.java (Abstract Class): Menyimpan atribut bersama protected final (merek, tahun), method konkret umur() menggunakan Math.max(0, ...), method abstrak jumlahRoda(), dan toString().

* Movable.java & Fuelable.java (Interface): Memisahkan kontrak kemampuan bergerak dan pengisian bahan bakar (Interface Segregation Principle). Movable juga memiliki default method ringkasanGerak().

* TipeBahanBakar.java (Enum): Mendefinisikan BENSIN, SOLAR, dan LISTRIK lengkap dengan atribut label dan hargaPerSatuan, konstruktor, serta method biayaPengisian() dan ramahLingkungan().

* Mobil.java & Sepeda.java: Mobil mewarisi Kendaraan sekaligus mengimplementasikan Movable dan Fuelable, sedangkan Sepeda hanya mengimplementasikan Movable.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Kesalahan kompilasi)*:
<img src="img/before_java.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_java.png">

### 1.2. File: ` Main.java `
Kelas Main menampung mobil dan sepeda dalam List.of(mobil, sepeda) bertipe Movable, memanggil isiPenuh(Fuelable) khusus untuk objek yang memenuhi kontrak Fuelable, serta menampilkan seluruh data enum menggunakan TipeBahanBakar.values().

### Output
**Output Program:**

<img src="img/out_java.png">

---

## 2. Implementasi PHP

### 2.1. File: `abstraksi.php`
**Penjelasan Kode:**
Berbeda dengan Java, seluruh interface, backed enum, trait, abstract class, dan kelas konkret ditulis dalam satu berkas:

* enum TipeBahanBakar: string: Menggunakan backed enum PHP 8.1+ bernilai string dengan ekspresi match ($this) untuk label() dan hargaPerSatuan().

* trait Loggable: Fitur khas PHP untuk penggunaan ulang kode secara horizontal—method log() memakai date('H:i:s') dan static::class agar bisa dipakai lintas kelas yang tidak berkerabat (Mobil dan Pesanan).

* Kendaraan, Mobil, Sepeda, Pesanan: Menggunakan final class, constructor property promotion (protected readonly/private readonly), serta use Loggable; pada Mobil dan Pesanan.

**Bukti Eksekusi (Screenshot):**
* **Before** *(Kondisi awal / Galat logika)*:
<img src="img/before_php.png">

* **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="img/out_php.png">

### 2.2. File: ` Main.php `
Skrip main.php memuat kelas via require_once __DIR__ . '/abstraksi.php';, menguji [$mobil, $sepeda] sebagai Movable, memanggil fungsi isiPenuh(Fuelable) untuk $mobil, melakukan iterasi enum melalui TipeBahanBakar::cases(), serta memanggil method log() dari trait pada $mobil dan (new Pesanan()).

### Output
**Output Program:**

<img src="img/out_php.png">

---

## 3. Kesimpulan
Dari praktikum Abstract Class, Interface, Enum, dan Trait ini, dapat disimpulkan bahwa abstract class cocok untuk menyimpan state dan kode bersama dalam satu hierarki, interface memisahkan kontrak kemampuan agar fleksibel (tidak memaksa Sepeda menjadi Fuelable), dan enum dapat memiliki perilaku sendiri. Perbedaan menonjolnya antara Java dan PHP: Java menyediakan default method pada interface dan iterasi enum lewat values(), sedangkan PHP memiliki backed enum dengan match ($this) dan cases(), constructor property promotion, serta fitur Trait (use Loggable) untuk berbagi perilaku ke kelas yang tidak sekerabat seperti Mobil dan Pesanan.