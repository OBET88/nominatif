# Project Overview Documentation
Status: SELESAI · Service: docs · Diperbarui: 2026-11-16

## Sedang dikerjakan
- [x] Baca & paham struktur project Nominatif (Laravel 12 + Livewire 3)
- [x] Buat `PROJECT_OVERVIEW.md` di root project sebagai handoff document
- [x] Buat `CHANGELOG_FIXES.md` dengan format standar
- [x] Buat folder `handoffs/` dan file ini

## Status terakhir (apa yang sudah terbukti / sudah deploy)
- `PROJECT_OVERVIEW.md` terbuat lengkap: tech stack, schema DB, route map, 17 Livewire components, 11 export classes, business logic kunci (positions.taken, unique constraints, PDF via wkhtmltopdf), setup guide, catatan untuk agen berikutnya.
- `CHANGELOG_FIXES.md` terbuat dengan penanda `<!-- ENTRI BARU DI BAWAH BARIS INI -->`.
- Folder `handoffs/` siap untuk pekerjaan mendatang.

## Keputusan penting
- Gunakan `PROJECT_OVERVIEW.md` sebagai **single source of truth** untuk onboarding agen/sesi baru.
- Semua fix/perbaikan **wajib** catat di `CHANGELOG_FIXES.md` setelah terverifikasi.
- Setiap pekerjaan lintas-sesi **wajib** buat/update file di `handoffs/`.

## Langkah berikutnya
- Menunggu instruksi Bos Robert untuk pekerjaan baru (bug fix, fitur baru, refactor, dll).
- Saat kerja baru dimulai: buat file handoff baru di `handoffs/<topik>.md`, update tiap milestone.

## Jangan lakukan (jebakan yang sudah ditemukan)
- ❌ Jangan jalankan `migrate:fresh` / `db:wipe` / `migrate:reset` tanpa izin eksplisit + backup.
- ❌ Jangan hapus `wkhtmltopdf` binary — PDF akan gagal total.
- ❌ Jangan lupa `php artisan storage:link` setelah deploy baru (foto personel hilang).
- ❌ Jangan komen/uncomment seeder `PositionSeeder` & `PersonelSeeder` tanpa alasan jelas — data dummy bisa tumpang tindih data asli.