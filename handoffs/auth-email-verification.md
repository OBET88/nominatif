# Auth: Email Verification
Status: SELESAI · Service: auth · Diperbarui: 2026-11-16

## Sedang dikerjakan
- [x] User model implement `MustVerifyEmail` interface
- [x] Buat `App\Livewire\Auth\VerifyEmail.php` component (notice halaman verifikasi)
- [x] Buat `resources/views/livewire/auth/verify-email.blade.php` view
- [x] Tambah route `GET /email/verify` (name: `verification.notice`) dan `GET /email/verify/{id}/{hash}` (name: `verification.verify`)
- [x] Update `Register::register()` kirim email verifikasi setelah register
- [x] Tambah middleware `verified` ke route yang butuh verifikasi (dashboard, dll)
- [x] Test flow end-to-end (pakai log mail driver) — **BERHASIL**

## Status terakhir (apa yang sudah terbukti / sudah deploy)
- ✅ **User model** — implements `MustVerifyEmail`, cast `email_verified_at` ke datetime
- ✅ **VerifyEmail component** — `App\Livewire\Auth\VerifyEmail.php` + view `verify-email.blade.php`
  - Handle verification link `/email/verify/{id}/{hash}` dengan signed middleware
  - Auto verify & mark `email_verified_at` saat link diklik
  - Tampilkan email user (dari link atau dari Auth::user())
  - Tombol "Kirim Ulang Link" dengan rate limit 1 req/menit
- ✅ **Routes** (grup `guest`):
  - `GET /email/verify` → `verification.notice` (halaman notice)
  - `GET /email/verify/{id}/{hash}` → `verification.verify` (signed middleware)
- ✅ **Register updated** — kirim `sendEmailVerificationNotification()` setelah create user, redirect ke `verification.notice`
- ✅ **Protected routes** — middleware `['auth', 'verified']` pada semua route grup `auth`
- ✅ **Flow end-to-end tested**:
  1. Register user baru → verification email terkirim (log ke `storage/logs/laravel.log`)
  2. Klik link verifikasi dari email → halaman load 200 OK → email diverifikasi (`email_verified_at` terisi)
  3. Login dengan user terverifikasi → akses dashboard → **BERHASIL**
- ✅ **Mail driver**: `MAIL_MAILER=log` (development) — production ganti ke SMTP

## Keputusan penting
- **Gunakan Livewire 3** untuk komponen verifikasi
- **Pakai Laravel Email Verification** bawaan (`MustVerifyEmail`, `VerifyEmail` notification)
- **Register → auto kirim verifikasi email** (via `user->sendEmailVerificationNotification()`)
- **Middleware `verified`** pada route protected area (dashboard, master, personel, report, monthly)
- **Halaman verifikasi** (`/email/verify`) menunggu user cek email, ada tombol "Kirim Ulang"
- **Link verifikasi** dari email: `/email/verify/{id}/{hash}` → auto verify & redirect ke dashboard

## Langkah berikutnya
1. Update `User.php` implement `MustVerifyEmail`
2. Buat component `VerifyEmail` (notice) + view
3. Buat component `EmailVerificationPrompt` (untuk redirect dari middleware)
4. Tambah route verifikasi di `routes/web.php`
5. Update `Register::register()` kirim notifikasi verifikasi
6. Tambah middleware `verified` ke route group `auth`
7. Test: register → cek log → klik link verifikasi → login → akses dashboard

## Jangan lakukan (jebakan yang sudah ditemukan)
- ❌ Jangan lupa import `Illuminate\Contracts\Auth\MustVerifyEmail` di User model
- ❌ Jangan lupa `user->sendEmailVerificationNotification()` setelah create user
- ❌ Jangan lupa middleware `verified` pada route group auth
- ❌ Jangan lupa route `verification.notice` & `verification.verify` naming standar Laravel
- ❌ Jangan lupa `@livewireScripts` di layout auth (sudah ada)
- ❌ Jangan lupa rate limiting pada "Kirim Ulang" verifikasi