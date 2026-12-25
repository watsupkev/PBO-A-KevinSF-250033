# Lembar Penelusuran — Laravel 13

Nama / NIM: Kevin Samuel Fernatyanan / 4525210033  
Proyek yang ditelusuri: `Pert13/project-laravel/` (Laravel 12 + kelas Pertemuan 12 di `app/Repositories/` & `app/Denda/`)

Isi kolom **Baris** dengan nomor baris asli yang benar-benar Anda temukan di
VS Code pada proyek Anda. Jangan menyalin dari modul — nomor barisnya akan diperiksa.

Kolom **Catatan Anda** diisi satu kalimat dengan bahasa Anda sendiri.

| Konsep OOP (pertemuan) | Wujudnya di Laravel | Berkas | Baris | Catatan Anda |
|---|---|---|---|---|
| Namespace & autoload (9) | PSR-4 `App\` → `app/` | `composer.json` | 25 | Composer memetakan namespace `App\` langsung ke folder `app/` sehingga kelas otomatis dimuat tanpa `require`. |
| Pewarisan (4) | `class Buku extends Model` | `app/Models/Buku.php` | 7 | `Buku` mewarisi seluruh fitur ORM Eloquent dari kelas induk `Model`. |
| Enkapsulasi (2) | `$fillable` / `$hidden` | `app/Models/Buku.php` | 11 | `$fillable` membatasi kolom apa saja yang boleh diisi lewat *mass assignment*. |
| Polimorfisme (5) | method yang Anda override, dipanggil framework | `app/Http/Requests/StoreBukuRequest.php` | 15 & 27 | Meng-override `rules()` dan `messages()` agar dipanggil otomatis oleh Laravel saat validasi request. |
| Trait (6) | tidak ada | `app/Models/Buku.php` | - | Di model Buku Laravel 12 bawaan belum memakai trait HasFactory karena factory belum dibuat. |
| Enum (6) | `enum StatusBuku: string` | *(tidak dipakai di `project-laravel/`)* | - | Validasi nilai terbatas ditangani lewat aturan `in:id,en,ar` di Form Request. |
| Relasi objek (7) | `hasMany()` / `belongsTo()` | *(belum ditambahkan di `project-laravel/`)* | - | Saat ini baru ada satu tabel `bukus`; relasi dapat ditambahkan bila tabel `peminjaman` dibuat. |
| Abstraksi & interface (6) | interface repository | `app/Repositories/BookRepository.php` | 9 | Kontrak repository dari Pertemuan 12 yang menyembunyikan detail penyimpanan data. |
| Exception (10) | custom exception + `render()` | *(belum ditambahkan di `project-laravel/`)* | - | Penanganan error validasi masih memakai mekanisme bawaan Form Request Laravel (HTTP 422 JSON). |
| Collections (11) | `Illuminate\Support\Collection` | `app/Http/Controllers/BukuController.php` | 19 | `$query->get()` dari Eloquent mengembalikan hasil dalam bentuk `Collection` secara otomatis. |
| Repository & SOLID (12) | Repository + Strategy Denda | `app/Repositories/InMemoryBookRepository.php` & `app/Denda/AturanDendaFactory.php` | 9 & 9 | Kelas dari Pertemuan 12 dipindahkan ke `app/Repositories/` dan `app/Denda/` agar tetap terpisah dari route. |
| Dependency Injection (13) | injection di route / controller | `routes/api.php` | 22 | Route `/api/repo-buku` menerima `BookRepository $repo` langsung tanpa `new InMemoryBookRepository()`. |
| Binding interface → implementasi (13) | Service Provider | `app/Providers/AppServiceProvider.php` | 13 | Method `register()` mengikat `BookRepository::class` ke `InMemoryBookRepository::class`. |

---

## Pertanyaan lanjutan

**1. Apa yang diwarisi `Buku` dari `Model`?** Sebutkan minimal empat method
yang tersedia tanpa Anda tulis sendiri.  
**Jawaban:** `query()`, `create()`, `where()`, `find()`, `update()`, `delete()`, `save()`.

**2. Apa yang terjadi bila `$fillable` dikosongkan?** Coba, lalu tuliskan.  
**Jawaban:** Saat `Buku::create($request->validated())` dipanggil, Laravel akan memblokir *mass assignment* dan melempar `MassAssignmentException` (atau mengabaikan kolom tertentu bila hanya kolom itu yang tidak dimasukkan ke `$fillable` sehingga terisi nilai default dari migration).

**3. Di mana objek `InMemoryBookRepository` (atau Service) dibuat?** Cari — mungkin tidak ada di
mana pun yang Anda tulis. Jelaskan siapa yang membuatnya.  
**Jawaban:** Tidak ada perintah `new` yang ditulis di `routes/api.php` maupun controller. Objeknya dibuat otomatis oleh **Service Container Laravel** berdasarkan binding di `AppServiceProvider::register()`.

**4. Bandingkan dengan kode Anda sendiri di sesi 12.** Sebutkan satu hal yang
bentuknya SAMA PERSIS.  
**Jawaban:** Kontrak `interface BookRepository` serta kelas-kelas `AturanDenda` dan `AturanDendaFactory` yang cukup diganti `namespace`-nya agar berjalan di Laravel.
