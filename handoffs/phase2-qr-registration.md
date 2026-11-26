# Phase 2: QR Self-Registration
Status: BERJALAN · Service: qr-registration · Diperbarui: 2026-11-16

## Sedang dikerjakan
- [ ] Database migration untuk QR Campaign & Registration Log
- [ ] Component `QrCampaign` (CRUD kampanye QR)
- [ ] Component `PublicRegister` (halaman publik scan QR)
- [ ] View `public/register.blade.php` (multi-step form)
- [ ] Route `/register/qr/{token}` (public, no auth)
- [ ] Logic: NRP check → create vs edit mode
- [ ] Multi-step wizard: Pribadi → Organisasi → Upload → Review
- [ ] Foto upload dengan preview
- [ ] Validasi NIK realtime (reuse pattern dari Personel)
- [ ] Success page & email notification

## Status terakhir (apa yang sudah terbukti / sudah deploy)
- Phase 1 selesai: Loading spinner, Chart.js Monthly110, Personel UX
- Auth system lengkap
- Dashboard real data
- 17 Livewire components fungsional

## Keputusan penting
- **Public access**: Route `/register/qr/{token}` tanpa middleware auth
- **Token di QR** = identifikasi kampanye (QrCampaign model)
- **NRP/NIP** = unique key untuk deteksi create vs edit
- **Multi-step** = Livewire wizard pattern (step property + validation per step)
- **Reuse patterns**: NIK validation (Alpine.js), Foto preview, Loading spinner, Fieldset grouping
- **Session/Temp storage**: Simpan draft di session antara step
- **Final submit** → create/update Personel + log ke RegistrationLog

## Langkah berikutnya
1. Migration: `qr_campaigns`, `registration_logs` tables
2. Model: `QrCampaign`, `RegistrationLog`
3. Component: `QrCampaign` (admin CRUD)
4. Component: `PublicRegister` (public wizard)
5. Views: `public/register.blade.php` (multi-step)
6. Routes: public registration + admin QR management
7. Test end-to-end

## Jangan lakukan (jebakan yang sudah ditemukan)
- ❌ Jangan expose data sensitif di public page
- ❌ Jangan simpan password di registration log
- ❌ Jangan lupa rate limiting di public endpoint
- ❌ Validasi NIK format 16 digit di client & server
- ❌ Cek NRP unique di server side (bukan hanya client)
- ❌ Foto upload simpan ke storage/app/public/photos/
- ❌ Log semua aktivitas registrasi untuk audit trail