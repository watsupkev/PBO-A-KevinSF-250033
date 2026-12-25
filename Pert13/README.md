# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Kevin Samuel Fernatyanan |
| **NPM** | 4525210033 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berorientasi Objek (PBO) |
| **Pertemuan** | [13] - Menelusuri dan Memodifikasi Aplikasi Laravel |
| **Tanggal** | [26-Nov-2026] |

---

## 1. Tujuan Praktikum
1. Mengintegrasikan kelas PHP murni dari Pertemuan 12 (Repository & Strategy Denda) ke dalam struktur proyek Laravel 12 dengan standar autoloading PSR-4 (`App\` → `app/`).
2. Menerapkan *binding interface* ke implementasi melalui `AppServiceProvider::register()` dan Dependency Injection pada route/controller.
3. Mengimplementasikan fitur kolom `bahasa` secara menyeluruh pada seluruh lapisan aplikasi Laravel (Migration, Model `$fillable`, Validasi Form Request berbahasa Indonesia, Respons API, dan Query Scope `scopeBerbahasa()`).
4. Menguji proteksi *mass assignment* pada Eloquent Model serta menguji seluruh endpoint API menggunakan `curl` di PowerShell.

---

## 2. Integrasi Kode Pertemuan 12 ke Laravel
Kelas-kelas dari Pertemuan 12 dipindahkan ke dalam folder `app/` di `project-laravel/` agar otomatis dimuat oleh Composer PSR-4:
- **`app/Repositories/BookRepository.php`** — *interface* kontrak repository buku (`App\Repositories`).
- **`app/Repositories/InMemoryBookRepository.php`** — implementasi in-memory dari `BookRepository` (`App\Repositories`).
- **`app/Denda/AturanDendaFactory.php`** beserta kelas aturan denda (`App\Denda`).
- **`app/Providers/AppServiceProvider.php`** — mendaftarkan *binding* `BookRepository::class` ke `InMemoryBookRepository::class` di dalam method `register()`.

---

## 3. Implementasi Fitur Kolom `bahasa`
1. **Migration (`database/migrations/2026_12_25_182859_create_bukus_table.php`)**  
   Membuat tabel `bukus` dengan kolom `isbn` (unique), `judul`, `penulis`, `tahun`, `jumlah_eksemplar` (default `0`), dan `bahasa` (`string(10)`, default `'id'`). File duplikat migration sebelumnya sudah dihapus lalu dijalankan `php artisan migrate:fresh`.
2. **Model (`app/Models/Buku.php`)**  
   Menggunakan `extends Model`, mendaftarkan atribut ke `protected $fillable` (termasuk `'bahasa'`), dan menambahkan `scopeBerbahasa($query, string $bahasa)` untuk penyaringan klausa SQL `WHERE`.
3. **Form Request (`app/Http/Requests/StoreBukuRequest.php`)**  
   Menambahkan aturan validasi `'bahasa' => ['required', 'string', 'in:id,en,ar']` serta pesan error berbahasa Indonesia pada method `messages()`.
4. **Controller (`app/Http/Controllers/BukuController.php`)**  
   - `index()` memanggil `$query->berbahasa($request->string('bahasa'))` jika query parameter `bahasa` diisi.
   - `store()` memanggil `Buku::create($request->validated())` dan mengembalikan respons JSON status `201`.
5. **Routes (`routes/api.php`)**  
   Mendaftarkan endpoint:
   - `GET /api/buku`
   - `POST /api/buku`
   - `GET /api/denda/{jenis}/{hari}`
   - `GET /api/repo-buku`

---

## 4. Hasil Pengujian API

### 4.1. Daftar Route (`routes/api.php`)
![routes/api.php]<img src="img/api.png">

### 4.2. `POST /api/buku` (Data Valid)
```powershell
curl -X POST http://localhost:8000/api/buku `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{"isbn":"978-602-1234-56-7","judul":"Uji","penulis":"X","tahun":2026,"jumlah_eksemplar":2,"bahasa":"en"}'
```
![POST /api/buku]<img src="img/post_api.png">

### 4.3. `GET /api/buku?bahasa=id` dan `?bahasa=en` (Query Scope)
```powershell
curl -H "Accept: application/json" "http://localhost:8000/api/buku?bahasa=id"
curl -H "Accept: application/json" "http://localhost:8000/api/buku?bahasa=en"
```
- Hasil `?bahasa=id` mengembalikan `[]` (karena data uji yang tersimpan berbahasa `en`).
- Hasil `?bahasa=en` menampilkan data buku uji yang tersimpan.

![GET /api/buku]<img src="img/get_api.png">

### 4.4. Validasi Tanpa Kolom `bahasa`
```powershell
curl -X POST http://localhost:8000/api/buku `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{"isbn":"978-602-1234-99-9","judul":"Tanpa Bahasa","penulis":"X","tahun":2026,"jumlah_eksemplar":1}'
```
Respons JSON:
```json
{"message":"Kolom bahasa wajib diisi.","errors":{"bahasa":["Kolom bahasa wajib diisi."]}}
```
![Validasi tanpa bahasa]<img src="img/invalid_api.png">

### 4.5. Endpoint Pertemuan 12 (Denda & Repository)
```powershell
curl -H "Accept: application/json" http://localhost:8000/api/denda/mahasiswa/4
curl -H "Accept: application/json" http://localhost:8000/api/denda/alumni/4
curl -H "Accept: application/json" http://localhost:8000/api/repo-buku
```
- `mahasiswa/4` → `{"jenis":"mahasiswa","aturan":"Mahasiswa (Rp1.000/hari)","hari_terlambat":4,"total_denda":4000}`
- `alumni/4` → `{"jenis":"alumni","aturan":"Alumni (Rp1.500/hari)","hari_terlambat":4,"total_denda":6000}`
- `repo-buku` → `[]`

![Endpoint Denda dan Repo]<img src="img/endpoin_api.png">

---

## 5. Catatan untuk Tugas 5

| Pertanyaan | Jawaban |
|---|---|
| Berapa berkas yang Anda sentuh? | 6 berkas (file migration `create_bukus_table`, `app/Models/Buku.php`, `app/Http/Requests/StoreBukuRequest.php`, `app/Http/Controllers/BukuController.php`, `app/Providers/AppServiceProvider.php`, `routes/api.php`) |
| Berapa lama waktu yang dibutuhkan? | [isi durasi pengerjaanmu] |
| Bagian mana yang paling membingungkan? | [isi bagian yang paling membingungkan menurutmu] |
| Adakah yang "ajaib" — bekerja tanpa Anda tahu sebabnya? | Pemanggilan `->berbahasa()` dari `scopeBerbahasa()` tanpa SQL manual, serta Dependency Injection otomatis `BookRepository` lewat `AppServiceProvider`. |
