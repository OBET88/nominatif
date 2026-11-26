# Auth: Forgot & Reset Password
Status: SELESAI · Service: auth · Diperbarui: 2026-11-16

## Sedang dikerjakan
- [x] Buat `App\Livewire\Auth\ForgotPassword.php` component
- [x] Buat `resources/views/livewire/auth/forgot-password.blade.php` view
- [x] Buat `App\Livewire\Auth\ResetPassword.php` component
- [x] Buat `resources/views/livewire/auth/reset-password.blade.php` view
- [x] Tambah route `GET/POST /forgot-password` dan `GET/POST /reset-password/{token}`
- [x] Update link "Lupa password?" di login view ke route forgot password
- [x] Test flow end-to-end (pakai log mail driver) — **BERHASIL**

## Status terakhir (apa yang sudah terbukti / sudah deploy)
- ✅ **ForgotPassword component** — `App\Livewire\Auth\ForgotPassword.php` + view `forgot-password.blade.php`
  - Validasi email, rate limiting (3 req/menit), kirim link via `Password::sendResetLink()`
  - Success/error flash message
- ✅ **ResetPassword component** — `App\Livewire\Auth\ResetPassword.php` + view `reset-password.blade.php`
  - Terima token dari URL, validasi password + konfirmasi (min 8 char), reset via `Password::reset()`
  - Show/hide password toggle, auto-redirect ke login setelah 2 detik
- ✅ **Routes** (grup `guest`):
  - `GET/POST /forgot-password` → `password.request` / `password.email`
  - `GET/POST /reset-password/{token}` → `password.reset` / `password.update`
- ✅ **Login view updated** — link "Lupa password?" → `route('password.request')`
- ✅ **Flow end-to-end tested**:
  1. Request reset untuk `test@example.com` → `Password::RESET_LINK_SENT`
  2. Email logged ke `storage/logs/laravel.log` dengan link reset + token
  3. Akses `/reset-password/{token}?email=...` → halaman load 200 OK
  4. Submit password baru `newpassword123` → `Password::PASSWORD_RESET`
  5. Verifikasi login dengan password baru → **BERHASIL**
- ✅ **Mail driver**: `MAIL_MAILER=log` (development) — production ganti ke SMTP

## Keputusan penting
- **Gunakan Livewire 3** untuk komponen (konsisten dengan login/register)
- **Pakai Laravel Password Broker** (`Illuminate\Support\Facades\Password`) — standar Laravel
- **Rate limiting** pada forgot password (max 3 permintaan/menit per email/IP)
- **Token expiry** 60 menit (default Laravel)
- **Redirect setelah reset**: ke login dengan flash success "Password berhasil direset, silakan login"
- **Layout**: pakai `components.layouts.auth` (sama login/register)

## Langkah berikutnya
1. Buat component `ForgotPassword` — validasi email, kirim reset link via `Password::sendResetLink()`
2. Buat view `forgot-password.blade.php` — konsisten style login
3. Buat component `ResetPassword` — terima token, validasi password + konfirmasi, reset via `Password::reset()`
4. Buat view `reset-password.blade.php` — konsisten style login
5. Tambah route di `routes/web.php` (grup guest)
6. Update login view: link "Lupa password?" → `route('password.request')`
7. Test: request reset → cek log → klik link → reset password → login

## Jangan lakukan (jebakan yang sudah ditemukan)
- ❌ Jangan lupa `wire:loading`/`wire:loading.remove` di button submit (pola standar project)
- ❌ Jangan lupa `@error` blade directive untuk validasi server-side
- ❌ Jangan hardcode URL — pakai `route()` helper
- ❌ Jangan lupa rate limiting pada forgot password (prevent abuse)
- ❌ Jangan lupa `password_confirmation` field di reset password
- ❌ Jangan lupa update `password` hidden + cast di User model (sudah benar)