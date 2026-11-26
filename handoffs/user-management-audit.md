# User Management & Roles/Permissions — Temuan Audit + Rencana Fitur
Status: BERJALAN · Service: user-management · Diperbarui: 2026-11-24 (Fix #3 preloader + Fix #4 paksa reload + Fix #5 skrip duplikat + Fix #6 login putih + Fix #7 dropdown notifikasi + Fix #8 link notifikasi + Fix #9 preloader kembali + Fix #10 dropdown eksklusif + Fix #11 role permission checkbox + Fix #12 qr-registration preloader + Fix #13 qr-registration data/download + Fix #14 edit-personel data-loss + Fix #15 step-1 data orang sebelumnya + Fix #15b step-3 tak ambil DB + Fix #16 data step-3 tak tersimpan ke DB + Fix #17 step-4→5 file upload tak tampil di review + Fix #18 step-4 UI edit-mode preview file tersimpan)

Batch pekerjaan ini = perubahan uncommitted di working tree (User/Role/Permission models,
middleware, Livewire Users & RolePermissionManager, 2 migrasi 2026_11_19, seeders, layouts).
Audit oleh susan 2026-11-24; **P0 & P1 di-fix & diverifikasi sesi ini**.

## ✅ Sudah dikerjakan & terverifikasi (sesi 2026-11-24)
- ✅ User model: kolom `username` (nullable unique), `role` (enum admin/user), `is_active`
  (migrasi `2026_11_19_120000`)
- ✅ Tabel `roles`, `permissions`, pivot `role_user`, `permission_role`, `permission_user`
  (migrasi `2026_11_19_130000`)
- ✅ Model `Role`, `Permission` + Trait `HasRoles` + `RolePermissionSeeder`
- ✅ Middleware `role:` & `permission:` didaftarkan di `bootstrap/app.php`
- ✅ Livewire `Users` (CRUD user, filter, aktif/nonaktif) + `users.blade.php`
- ✅ Livewire `RolePermissionManager` + `roles-permissions.blade.php`
- ✅ Login menolak user `is_active=false`; Register set `is_active=false` (tunggu approve)
- ✅ Route `/users` & `/roles-permissions` di-guard `role:admin`
- ✅ Layouts (app/header/nav-header/public/sidebar) di-update
- ✅ Seeder master data di-guard `count()>0`
- ✅ Preloader fix (Fix #3): `pointer-events:none` + `setTimeout` fallback — preloader tak lagi blokir halaman
- ✅ Fix #4 (regresi Fix #3): hapus blok paksa `location.reload` di `app.blade.php` yang dibandingkan dengan `now()->timestamp` tiap render; hard refresh browser diperlukan agar klik header/nav tidak terganggu
- ✅ Fix #5: hapus skrip `jquery.min.js` dan `bootstrap.bundle.min.js` duplikat dari `app.blade.php`; `common.min.js` sudah bundel keduanya, sehingga dropdown header kanan atas (email/bell/profil) dapat dibuka kembali
- ✅ Fix #6: hapus div `#preloader` dari `auth.blade.php` + tambah cache-busting pada `style.css`; halaman login (`/login`) tidak lagi tampil putih kosong setelah redirect dari logout
- ✅ Fix #7: pasang skrip standalone `jquery.min.js` + `bootstrap.bundle.min.js` setelah `common.min.js` (mengatasi konflik dua versi jQuery di dalam `common.min.js`) dan tambah inline JS toggle class `.active` pada `.icons`; dropdown header kanan atas (email/bell/profil) serta item pemberitahuan (personel daftar baru) dapat dibuka dan diklik kembali
- ✅ Fix #8: ganti link pemberitahuan registrasi baru di `header.blade.php` dari `/dashboard#qr-campaign` ke `route('personelactivation')` (`/personel/activation`) agar admin dapat melakukan aktivasi personel saat klik notifikasi
- ✅ Fix #9: kembalikan preloader/loading animation pada `app.blade.php` dan `auth.blade.php` dengan CSS `pointer-events: none` dan JS `fadeOut` setelah `window.load` + fallback 3 detik, sehingga ikon loading muncul saat refresh tanpa menutupi atau memblokir klik
- ✅ Fix #10: perbaiki inline JS dropdown header agar saling eksklusif — klik satu dropdown menutup dropdown lain yang sedang aktif; klik di luar `.icons` menutup semua dropdown; mencegah overlapping antara notifikasi, bell, dan profil
- ✅ Fix #11: ubah `wire:key` checkbox permission menjadi `perm-item-{{ $selectedRoleId }}-{{ $perm->id }}` di `roles-permissions.blade.php`, sehingga saat klik role, panel kanan otomatis menampilkan checkbox yang tercentang sesuai permission yang dimiliki role tersebut (admin = semua, role lain = sesuai)
- ✅ Fix #12: tambah JS hide preloader (`fadeOut` + fallback 3 detik) dan cache-busting `style.css?v=` di `public.blade.php`; halaman `/register/qr/{token}` tidak lagi layar putih terus-menerus, form registrasi QR muncul dengan benar
- ✅ Fix #13: (1) `buildPdf()` ganti `Pdf::loadView($view)` dengan `Pdf::loadView('pdfs.formulir-inti', [...])` agar download PDF tidak error `View not found`; (2) `sessionFieldMap` ditambah `rank`, `position`, `actual_department` agar data pangkat/dept/jabatan tersimpan ke DB; (3) `PublicRegister::mount()` panggil `loadFromSession()` agar data session tersedia di setiap step dan tidak perlu input ulang di langkah 4
- ✅ Fix #14: `submitRegistration()` sekarang gabungkan data eksisting dari DB dengan session data non-null, jadi edit personel tidak menghapus Pangkat/Jabatan/Departemen yang sudah ada
- ✅ Fix #15/15b/16: `mount()` load session conditional (hanya jika ada NRP di session); `checkNrp()` clear session jika NRP berbeda; `saveToSession()` pakai nama property, `submitRegistration()` mapping `$sessionToDb` convert property → kolom DB; `updatedBranchId()` tak reset data saat hydrate
- ✅ Fix #17: `saveUpload()` cek session `_photo` & `_documents` — jika sudah ada, `required` di-skip; tambah `photoFromSession` / `documentsFromSession` sebagai public props Livewire; step 4 & 5 blade tampilkan status "sudah diupload" berdasarkan flag ini; `loadFromSession()` isi kedua flag saat mount
- ✅ Fix #18: `mount()` selalu load kedua flag upload (tidak hanya jika NRP di session); `previousStep()` saat step→4 isi flag dari session; `saveUpload()` baca flag dari session **setelah** simpan file baru; blade step 4 rewrite: file di session → panel "Tersimpan" + preview thumbnail foto / nama file dokumen + input "Ganti [label]" opsional; user bisa klik "Lanjut" langsung tanpa upload ulang

## 🟢 P0 — SEMUA SUDAH DIFIX & DIVERIFIKASI
- [x] **#1 Cascade delete** — migrasi koreksi `2026_11_24_000001_fix_role_user_cascade.php`
  membersihkan pivot yatim; `RolePermissionManager` tidak punya delete method (aman).
- [x] **#2 Guest PII + rate limit** — `PersonelFormController::download()` sekarang cek
  `campaign->isActive()`; route group `throttle:10,1` untuk `/register/qr/*` & `/download/formulir-inti/*`.
- [x] **#3 Session mass-assignment** — `PersonelFormController::$sessionFieldMap` allow-list
  (13 field) menggantikan `property_exists()` yang selalu `true` di Eloquent.
- [x] **#4 Resend verifikasi** — `VerifyEmail` sekarang cek `register_email_at` (expiry 1 jam);
  rate limit 2 lapis: per-user 1/menit + per-IP 3/hari.
- [x] **#5 Gap authorization** — semua route master/personel/campaign/report kini pakai
  `permission:manage-master`, `manage-personel`, `manage-campaign`, `view-reports`.
  Permission `manage-master` ditambahkan ke `RolePermissionSeeder`.
- [x] **#6 Key mismatch marital_status** — `PersonelFormController` kini baca
  `marital_status_id` (bukan `marital_status`) → PDF menampilkan status pernikahan beneran.

## 🟢 P1 — SUDAH DIFIX
- [x] Username: `Str::slug()` di `Users.php` & `Register.php` + loop uniqueness
  (collision → `_2`, `_3`, ...). User self-register kini punya username valid.
- [x] **Dua sumber kebenaran role**: `RolePermissionSeeder` sinkronkan user eksisting
  (kolom `users.role`) ke pivot `role_user` — pivot jadi satu-satunya sumber; kolom legacy
  tetap dipakai `HasRoles::hasRole()` sebagai fallback.
- [x] `role` dihapus dari `User::$fillable` → self-elevation via mass-assignment tak mungkin.
  Method `guardAssignRole()` (forceFill) dipakai `Users.php` sebagai satu-satunya jalur set role.
- [x] `QrCampaignManager::setStatus()` validasi `in:active,inactive`.
- [x] `cookies.txt` + `storage/database.sqlite` ditambahkan ke `.gitignore`.
- [x] `Users.php`: hapus `wire:poll.10s` (N query per 10 detik tanpa tujuan); listener
  `refresh-users` tetap ada tapi tak di-dispatch (dead code, tak merusak).
- [x] `UserFactory`: hapus `Hash::make()` (cast `hashed` otomatis hash); set default
  `is_active=true`, `role='user'` — factory kini konsisten dgn model.
- [x] `HasRoles::removeRole()` bersihkan orphan permission (hapus role → detak permission
  yang hanya datang via role tsb, jangan biarkan `permission_user` yatim).
- [x] Login: `session()->invalidate()` sebelum `Auth::logout()` di 2 cabang (unverified/inactive)
  — session lama tak tertinggal.
- [x] `Register.php`: hapus `use Hash` tak terpakai.

## 🔵 P2 — belum dikerjakan (nit, boleh sesempatan)
- [ ] `VerifyEmail.php` double-check `hasVerifiedEmail()` di 2 cabang (L69 & L79) — redundan.
- [ ] `register-success.blade.php` `$nrp`/`$name` — **klaim susan salah**: Livewire public
  properties otomatis tersedia di semua `@include` → sudah benar, tak perlu fix.
- [ ] `PersonelFormController::print()` admin: `firstOrFail` tanpa batasan campaign
  (admin bisa cetak NRP apa pun) — acceptable utk admin, catat saja.
- [ ] Select2 hanya di public layout; step 3 bila di-render di app layout tak jalan.

## Fitur tambahan (belum dikerjakan, untuk sesi berikutnya)
- [ ] **Sidebar hide menu per permission**: `sidebar.blade.php` sembunyikan link
  `master/*`, `personel/*`, `report/*`, `monthly/*` sesuai `hasPermission()`.
- [ ] **Audit log user management**: log aksi (create/deactivate/reset password)
  ke tabel baru `activity_logs` (bukan `registration_logs` — itu untuk QR campaign).
- [ ] **Reset password oleh admin**: tombol di `Users.php` (generate link
  `Password::createToken`, email ke user) — belum ada.
- [ ] **Dashboard permission-aware**: `Dashboard::render` sesuaikan kartu/aksi
  sesuai permission user, bukan cuma role `admin`.
- [ ] **Bulk action di `Users`**: active/deactive/assign-role beberapa user sekali.
- [ ] **Export user list (CSV/XLSX)** di `Users.php`.

## Verifikasi
- `php artisan migrate` → 2026_11_24_000001 DONE
- `php artisan db:seed --class=RolePermissionSeeder` → user admin kini punya pivot
  role `admin` + 8 permission (manage-master ✓)
- `hasRole('admin')` = yes via pivot, `hasPermission('manage-master')` = yes
- `php artisan test` → 1 pass, 1 fail (test bawaan `GET /` expect 200, tapi app redirect
  ke login — perilaku benar, test lama tak relevan)

## Jangan lakukan (jebakan yang sudah ditemukan)
- ❌ Jangan ubah migrasi lama (120000/130000) — bikin migrasi koreksi baru
  (ubah migrasi lama + sudah run di DB lain = rusak).
- ❌ Jangan `migrate:fresh` utk ngehapus cascade — data user/role hilang.
- ❌ Jangan hapus kolom `users.role` sebelum pivot benar-benar jadi satu-satunya
  sumber (pindah gradual: tulis kedua, baca pivot, lalu hapus kolom).
- ❌ `cookies.txt` & `storage/database.sqlite` JANGAN di-commit (sudah di-gitignore,
  tapi tetap waspada bila commit via `git add -f`).
- ❌ Jangan tambah permission baru tanpa update `RolePermissionSeeder`
  (permission tak muncul di UI RolePermissionManager, admin tak bisa assign).
- ❌ Jangan tambah `Hash::make()` di `UserFactory` — cast `hashed` otomatis hash,
  factory dengan `Hash::make` → double-hash → login factory user gagal.
