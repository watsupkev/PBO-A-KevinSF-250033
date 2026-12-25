# TODO — Menambahkan kolom `bahasa`

Fitur ini kecil, tetapi sengaja dipilih karena menyentuh **seluruh lapisan**
aplikasi. Kerjakan berurutan, dan jalankan ulang aplikasi setiap kali selesai
satu langkah.

Fitur yang sama akan Anda kerjakan di Spring Boot pada sesi 14. Catat waktu
yang Anda butuhkan — perbandingannya menjadi bahan Tugas 5.

---

## 1. Migration

```bash
php artisan make:migration tambah_kolom_bahasa_ke_tabel_buku
```

Di dalam proyek `project-laravel/`, tabel `bukus` didefinisikan di
`database/migrations/2026_12_25_182859_create_bukus_table.php` dengan kolom
`bahasa` bertipe `string(10)` dan nilai bawaan `'id'`.

```bash
php artisan migrate:fresh
```

**Checkpoint:** `php artisan migrate:status` menampilkan seluruh migration sebagai
sudah dijalankan (`Ran`), dan tidak ada file `create_bukus_table` duplikat.

---

## 2. Model

Buka `app/Models/Buku.php` (pastikan ini Model Eloquent `extends Model`, bukan
file `Buku.php` PHP murni dari Pertemuan 12).

- Tambahkan `'bahasa'` ke `$fillable`.
- **Percobaan:** jangan tambahkan dulu (beri komentar `// 'bahasa',`). Kirim POST dengan `"bahasa": "en"`, lalu amati bahwa nilainya diabaikan dan tersimpan sebagai default `'id'`. Baru setelah itu tambahkan kembali, dan bandingkan hasilnya. Catat pengalaman ini — ini pertanyaan demo nomor 2.

---

## 3. Validasi

Buka `app/Http/Requests/StoreBukuRequest.php`.

Tambahkan aturan untuk `bahasa`:
```php
'bahasa' => ['required', 'string', 'in:id,en,ar'],
```

Tambahkan pula pesan kesalahan berbahasa Indonesia di method `messages()`.

**Checkpoint:** POST tanpa kolom bahasa ditolak dengan pesan:
`{"message":"Kolom bahasa wajib diisi.","errors":{"bahasa":["Kolom bahasa wajib diisi."]}}`

---

## 4. Respons

Pastikan `bahasa` muncul di respons `GET /api/buku` dan tidak dimasukkan ke `$hidden` pada `app/Models/Buku.php`.

---

## 5. Query scope

Tambahkan query scope pada `app/Models/Buku.php`:

```php
public function scopeBerbahasa($query, string $bahasa)
{
    return $query->where('bahasa', $bahasa);
}
```

Lalu pakai dari `app/Http/Controllers/BukuController.php`:

```php
if ($request->filled('bahasa')) {
    $query->berbahasa($request->string('bahasa'));
}
```

**Checkpoint:** `GET /api/buku?bahasa=id` dan `?bahasa=en` menyaring langsung lewat klausa SQL `WHERE`.

---

## 6. Menguji

```powershell
curl -X POST http://localhost:8000/api/buku `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{"isbn":"978-602-1234-56-7","judul":"Uji","penulis":"X","tahun":2026,"jumlah_eksemplar":2,"bahasa":"en"}'

curl -H "Accept: application/json" "http://localhost:8000/api/buku?bahasa=id"
curl -H "Accept: application/json" "http://localhost:8000/api/buku?bahasa=en"
```

---

## Yang dicatat untuk Tugas 5

| Pertanyaan | Jawaban Anda |
|---|---|
| Berapa berkas yang Anda sentuh? | 6 berkas (`create_bukus_table`, `Buku.php`, `StoreBukuRequest.php`, `BukuController.php`, `AppServiceProvider.php`, `routes/api.php`) |
| Berapa lama waktu yang dibutuhkan? | 4 jam |
| Bagian mana yang paling membingungkan? | Membedakan file Buku.php versi PHP murni Pertemuan 12 dengan Model Eloquent Laravel dan membersihkan file migration duplikat |
| Adakah yang "ajaib" — bekerja tanpa Anda tahu sebabnya? | Pemanggilan `->berbahasa()` dari `scopeBerbahasa()` tanpa menulis SQL manual, dan Dependency Injection otomatis `BookRepository` lewat `AppServiceProvider`. |
