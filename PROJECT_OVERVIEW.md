# Nominatif — Project Overview (Handoff Document)

> **Tujuan:** File ini agar agen/sesi berikutnya paham project dalam 5 menit tanpa harus telusuri kode satu-satu.

---

## 1. Ringkasan Singkat
Aplikasi **manajemen data personel (nominatif)** untuk organisasi berbasis struktur departemen & posisi.
- Input: master data (agama, status nikah, departemen, jabatan, pangkat, cabang, level, kategori, gender) + data personel (CRUD + import Excel + foto).
- Output: laporan **nominatif per departemen/posisi** (PDF landscape via `wkhtmltopdf` / Snappy) & **Excel** (Maatwebsite).
- Fitur tambahan: laporan bulanan (Monthly 110, 112, 210, 212, rekap, rekap pangkat matra), aktivasi personel, cetak nominatif NIK/keluarga/nyata.

---

## 2. Tech Stack
| Layer | Library/Version |
|-------|-----------------|
| Framework | Laravel 12.x |
| Frontend Reactive | Livewire 3.6 (full-page components) |
| Styling | Tailwind CSS (via `components.layouts.app` — sidebar, nav-header, footer) |
| PDF | `barryvdh/laravel-snappy` → butuh binary **wkhtmltopdf** di server |
| Excel | `maatwebsite/excel` 3.1 |
| PDF Merge | `iio/libmergepdf` |
| Auth | Livewire custom login (`App\Livewire\Auth\Login`) |
| PHP | ^8.2 |

---

## 3. Database Schema (Kunci)

### Tabel Utama
| Tabel | Kolom Penting | Catatan |
|-------|---------------|---------|
| `departments` | `id, name, alias1, alias2, alias3, code` | 3 data seeder: Unsur Pimpinan, Inspektorat, Denma |
| `positions` | `id, code(unique), name, description, branch_id, department_id, level_id, status(P/M/-), taken(Y/N)` | `taken` = flag posisi terisi (1 posisi = 1 personel aktif) |
| `personels` | `id, nrp(unique), name, gender_id, children, nik(16,unique), branch_id, korps, email(unique), phone, address, place_of_birth, date_of_birth, religion_id, marital_status_id, photo, rank_id, position_id(unique), actual_department_id, date_of_joining, is_status(active/inactive)` | FK ke semua master; `position_id` unique → enforce 1:1 posisi–personel |
| `ranks` | `id, name, category_id, active(Y/N)` | Pangkat (Junior, Senior, dll) |
| `branches` | `id, name` | Cabang/unit kerja |
| `levels` | `id, name` | Level jabatan (eselon) |
| `categories` | `id, name` | Kategori pangkat |
| `religions` | `id, name` | Agama |
| `marital_statuses` | `id, status` | Status pernikahan |
| `genders` | `id, name` | Jenis kelamin |
| `rankreports` | `id, ...` | Untuk laporan pangkat matra |

### Relasi Penting (Model `Personel`)
```php
personel → belongsTo(Religions, 'religion_id')
personel → belongsTo(MaritalStatus, 'marital_status_id')
personel → belongsTo(Position, 'position_id')
personel → belongsTo(Department, 'actual_department_id')
personel → belongsTo(Rank, 'rank_id')
personel → belongsTo(Branch, 'branch_id')
personel → belongsTo(Gender, 'gender_id')
position → belongsTo(Department, 'department_id')
position → belongsTo(Level, 'level_id')
rank → belongsTo(Category, 'category_id')
```

---

## 4. Route Map (routes/web.php)

| Prefix | Route | Component | Fungsi |
|--------|-------|-----------|--------|
| **guest** | `/login` | `Auth\Login` | Login Livewire |
| **auth** | `/dashboard` | `Dashboard` | Halaman utama |
| **master** | `/master/religions` | `Religion` | CRUD agama |
| | `/master/marital-status` | `MaritalStatus` | CRUD status nikah |
| | `/master/department` | `Department` | CRUD departemen |
| | `/master/position` | `Position` | CRUD posisi (dengan `taken` flag) |
| **personel** | `/personel` | `Personel` | CRUD personel + import Excel + foto + validasi unik NRP/NIK/Position |
| | `/personel/activation` | `PersonelActivation` | Aktifkan/nonaktifkan personel massal |
| **report** | `/report/nominatif` | `PrintNominatif` | Cetak/ekspor nominatif per departemen & posisi (filter NRP, nama, agama, pangkat, cabang, filled/empty) |
| | `/report/nominatif-nik` | `NominatifNik` | Nominatif berbasis NIK |
| | `/report/keluarga` | `NomKel` | Nominatif keluarga |
| | `/report/nomnyata` | `NomNyata` | Nominatif nyata |
| **monthly** | `/monthly/110` | `Monthly110` | Laporan bulanan 110 |
| | `/monthly/110-matra` | `Monthly110Matra` | Laporan bulanan 110 matra |
| | `/monthly/112` | `Monthly112` | Laporan bulanan 112 |
| | `/monthly/210` | `Monthly210` | Laporan bulanan 210 |
| | `/monthly/212` | `Monthly212` | Laporan bulanan 212 |
| | `/monthly/rekap` | `MonthlyRekap` | Rekap bulanan |
| | `/monthly/rekap-pangkat-matra` | `RekapPangkatMatra` | Rekap pangkat matra |

---

## 5. Livewire Components (app/Livewire/)

| Component | View | Fungsi Utama |
|-----------|------|--------------|
| `Dashboard` | `livewire.dashboard` | Halaman home |
| `Personel` | `livewire.personel` | **Komponen paling kompleks** — CRUD, import, foto, validasi unik, toggle `positions.taken` |
| `PersonelActivation` | `livewire.personel-activation` | Aktifkan/nonaktifkan massal |
| `PrintNominatif` | `livewire.nominatif` | Query nested Department→Position→Personel + filter + PDF/Excel export |
| `NominatifNik` | `livewire.nominatif-nik` | Variasi nominatif by NIK |
| `NomKel` | `livewire.nom-kel` | Nominatif keluarga |
| `NomNyata` | `livewire.nom-nyata` | Nominatif nyata |
| `Monthly110` | `livewire.monthly110` | Laporan 110 |
| `Monthly110Matra` | `livewire.monthly110matra` | Laporan 110 matra |
| `Monthly112` | `livewire.monthly112` | Laporan 112 |
| `Monthly210` | `livewire.monthly210` | Laporan 210 |
| `Monthly212` | `livewire.monthly212` | Laporan 212 |
| `MonthlyRekap` | `livewire.monthly-rekap` | Rekap bulanan |
| `RekapPangkatMatra` | `livewire.rekap-pangkat-matra` | Rekap pangkat matra |
| `Religion`, `MaritalStatus`, `Department`, `Position` | `livewire.*` | CRUD master sederhana |

---

## 6. Export Classes (app/Exports/)

| Class | Digunakan Oleh | Template PDF |
|-------|----------------|--------------|
| `NominatifExport` | `PrintNominatif` | `pdf.print-nominatif` |
| `NominatifNikExport` | `NominatifNik` | — |
| `NominatifKel` | `NomKel` | `pdf.nomkel_pdf` |
| `NominatifNyataExport` | `NomNyata` | `pdf.nom-nyata_pdf` |
| `Monthly110Export` | `Monthly110` | `pdf.monthly110_pdf` |
| `Monthly110matraExport` | `Monthly110Matra` | `pdf.monthly110matra_pdf` |
| `Monthly112Export` | `Monthly112` | `pdf.monthly112_pdf` |
| `Monthly210Export` | `Monthly210` | `pdf.monthly210_pdf` |
| `Monthly212Export` | `Monthly212` | `pdf.monthly212_pdf` |
| `MonthlyRekapExport` | `MonthlyRekap` | `pdf.monthlyRekap_pdf` |
| `RekapPangkatMatraExport` | `RekapPangkatMatra` | `pdf.rekap_pangkat_matra_pdf` |
| `RekapSheet` | Base class untuk rekap | — |

---

## 7. Business Logic Penting

1. **Position Taken Flag** — Di `Personel::save()`:
   - Create: `Position::where('id', $this->position)->update(['taken' => 'Y'])`
   - Update (pindah posisi): posisi lama `taken = 'N'`, posisi baru `taken = 'Y'`
   - Render: `$availablePositions = Position::where('taken','N')->get()` + tambah posisi saat edit

2. **Unique Constraints** — `personels.nrp`, `personels.nik` (16 char), `personels.position_id`, `personels.email` — divalidasi di `Personel::save()` dengan rule `unique` yang exclude `personelId` saat edit.

3. **Photo Upload** — Simpan ke `storage/app/public/photos/` via `$file->store('photos','public')`. Default `photos/default.png`.

4. **PDF Render** — Pakai `Barryvdh\Snappy\Facades\SnappyPdf` (wkhtmltopdf). Butuh binary `wkhtmltopdf` di PATH server. Template di `resources/views/pdf/*.blade.php`.

5. **Query Nominatif** — `PrintNominatif::baseQuery()` load `Department → Position → Personel` dengan eager loading conditional & filter (NRP, nama, agama, pangkat, cabang, filled/empty).

6. **Seeder Master Data** — Sudah terisi: agama, status nikah, departemen (3), level, cabang, kategori, pangkat, gender. `PositionSeeder` & `PersonelSeeder` **dikomen** di `DatabaseSeeder` (dijalankan manual saat butuh data dummy).

---

## 8. Setup & Menjalankan

```bash
# 1. Clone & install
composer install
npm install && npm run build   # jika pakai Vite/Tailwind

# 2. Env & key
cp .env.example .env
# edit .env → DB_CONNECTION=mysql, DB_DATABASE=nominatif, dll
php artisan key:generate

# 3. Migrasi & seeder
php artisan migrate
php artisan db:seed   # hanya master data (Position & Personel seeder dikomen)

# 4. Storage link (untuk foto)
php artisan storage:link

# 5. wkhtmltopdf (WAJIB untuk PDF)
# Ubuntu: sudo apt-get install wkhtmltopdf
# Mac: brew install wkhtmltopdf
# Windows: download installer dari wkhtmltopdf.org

# 6. Jalankan
php artisan serve
# atau: composer run dev (pakai concurrently: server, queue, pail, vite)
```

---

## 8b. QR Campaign & Hosting Notes

- Link QR registrasi publik: `{APP_URL}/register/qr/{token}` (route `qr.register`, tanpa auth).
- **Saat deploy ke hosting**: ubah `APP_URL` di `.env` menjadi domain publik (mis. `https://domainkamu.com`) — link QR otomatis ikut berubah dan bisa discan HP.
- Label QR untuk ditempel: `/master/qr-campaign/{id}/print` (route `qr-campaign.print`) — halaman A5 dengan QR besar, nama campaign, periode, instruksi scan; tombol `Ctrl+P` browser untuk print.
- Route print di group `auth`+`verified` (hanya admin yang bisa akses), sedangkan route `/register/qr/{token}` di group `guest` (siapa saja bisa scan).
- Model `App\Models\QrCampaign` otomatis generate `token = Str::random(40)` & `slug` saat create.

## 9. File Penting Lain

| File | Fungsi |
|------|--------|
| `app/Helpers/NumberHelper.php` | Helper format angka (terdaftar di `composer.json` autoload files) |
| `app/Imports/PersonelsImport.php` | Logika import Excel personel (Maatwebsite) |
| `app/Imports/DepartmentsImport.php` | Import departemen |
| `app/Imports/PositionsImport.php` | Import posisi |
| `resources/views/components/layouts/app.blade.php` | Layout utama (sidebar, header, footer) |
| `resources/views/livewire/auth/login.blade.php` | Halaman login |
| `database/seeders/*.php` | 10 seeder master data |

---

## 10. Catatan untuk Agen Berikutnya

- **Jangan jalankan `migrate:fresh`/`db:wipe` tanpa izin** — data master sudah ada, personel bisa berisi data asli.
- **PDF tidak jalan?** Cek `wkhtmltopdf` terinstall & di PATH. Test: `wkhtmltopdf --version`.
- **Import Excel error?** Cek header file Excel cocok dengan `PersonelsImport` mapping kolom.
- **Position `taken` tidak update?** Cek `Personel::save()` baris 199–206.
- **Relasi `actual_department` vs `position.department`** — `actual_department` = departemen tempat personel fisik bekerja; `position.department` = departemen pemilik posisi (bisa beda).
- **Monthly reports** — belum saya telusuri detail logikanya, tapi pola sama: query → view PDF/Excel.

---

## 11. Changelog / Fixes
> Lihat `CHANGELOG_FIXES.md` (jika ada) untuk riwayat perbaikan bug. Jika belum ada, buat saat fix pertama terverifikasi.

---

**File ini dibuat otomatis oleh Susan (AI Chief of Staff) pada sesi handoff.**  
**Update file ini setiap kali ada perubahan arsitektur/ бизнес-logic signifikan.**