<div class="login-form-bg h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; padding: 1.5rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card login-form shadow-lg border-0 rounded-lg overflow-hidden">
                    <!-- Brand Header -->
                    <div class="card-header bg-white border-0 pt-5 pb-3 text-center">
                        <div class="mb-3">
                            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mx-auto d-block">
                                <rect width="64" height="64" rx="16" fill="url(#grad)"/>
                                <path d="M20 32L28 40L44 24" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <defs>
                                    <linearGradient id="grad" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#7571f9"/>
                                        <stop offset="100%" stop-color="#4d7cff"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        <h3 class="mb-1 fw-bold text-dark">{{ $title }}</h3>
                        <p class="text-muted small mb-0">Buat akun baru untuk akses Nominatif</p>
                    </div>

                    <div class="card-body px-4 py-4">
                        <!-- Error Alert -->
                        @if ($error)
                            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert" wire:ignore>
                                <svg class="me-2 flex-shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                                <span>{{ $error }}</span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        @endif

                        <form wire:submit.prevent="register" class="register-form__form" novalidate>
                            <div class="row g-3">
                                <!-- Name -->
                                <div class="col-12">
                                    <label for="name" class="form-label fw-medium text-dark">Nama Lengkap</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0" style="border-radius: 0.5rem 0 0 0.5rem;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-muted">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </span>
                                        <input
                                            type="text"
                                            id="name"
                                            class="form-control border-start-0 @error('name') is-invalid @enderror"
                                            placeholder="Nama lengkap Anda"
                                            wire:model.defer="name"
                                            autocomplete="name"
                                            aria-describedby="nameHelp"
                                            aria-invalid="@error('name') true @else false @enderror"
                                        >
                                    </div>
                                    @error('name')
                                        <div id="nameHelp" class="form-text text-danger d-flex align-items-center gap-1 mt-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @else
                                        <div id="nameHelp" class="form-text text-muted small">Sesuai KTP/SIM</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-12">
                                    <label for="email" class="form-label fw-medium text-dark">Email</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0" style="border-radius: 0.5rem 0 0 0.5rem;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-muted">
                                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                                <polyline points="22,6 12,13 2,6"></polyline>
                                            </svg>
                                        </span>
                                        <input
                                            type="email"
                                            id="email"
                                            class="form-control border-start-0 @error('email') is-invalid @enderror"
                                            placeholder="anda@contoh.com"
                                            wire:model.defer="email"
                                            autocomplete="email"
                                            aria-describedby="emailHelp"
                                            aria-invalid="@error('email') true @else false @enderror"
                                        >
                                    </div>
                                    @error('email')
                                        <div id="emailHelp" class="form-text text-danger d-flex align-items-center gap-1 mt-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @else
                                        <div id="emailHelp" class="form-text text-muted small">Gunakan email aktif untuk verifikasi</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="col-12">
                                    <label for="password" class="form-label fw-medium text-dark">Password</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0" style="border-radius: 0.5rem 0 0 0.5rem;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-muted">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                            </svg>
                                        </span>
                                        <input
                                            type="{{ $showPassword ? 'text' : 'password' }}"
                                            id="password"
                                            class="form-control border-start-0 @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter"
                                            wire:model.defer="password"
                                            autocomplete="new-password"
                                            aria-describedby="passwordHelp"
                                            aria-invalid="@error('password') true @else false @enderror"
                                        >
                                        <button
                                            type="button"
                                            class="input-group-text bg-light border-start-0"
                                            style="border-radius: 0 0.5rem 0.5rem 0;"
                                            wire:click="togglePassword"
                                            aria-label="{{ $showPassword ? 'Sembunyikan password' : 'Tampilkan password' }}"
                                            wire:loading.attr="disabled"
                                        >
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-muted">
                                                @if ($showPassword)
                                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                                @else
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                @endif
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div id="passwordHelp" class="form-text text-danger d-flex align-items-center gap-1 mt-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @else
                                        <div id="passwordHelp" class="form-text text-muted small">Minimal 8 karakter, kombinasikan huruf & angka</div>
                                    @enderror
                                </div>

                                <!-- Password Confirmation -->
                                <div class="col-12">
                                    <label for="password_confirmation" class="form-label fw-medium text-dark">Konfirmasi Password</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0" style="border-radius: 0.5rem 0 0 0.5rem;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-muted">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                            </svg>
                                        </span>
                                        <input
                                            type="{{ $showPassword ? 'text' : 'password' }}"
                                            id="password_confirmation"
                                            class="form-control border-start-0 @error('password_confirmation') is-invalid @enderror"
                                            placeholder="Ulangi password"
                                            wire:model.defer="password_confirmation"
                                            autocomplete="new-password"
                                            aria-describedby="passwordConfirmHelp"
                                            aria-invalid="@error('password_confirmation') true @else false @enderror"
                                        >
                                    </div>
                                    @error('password_confirmation')
                                        <div id="passwordConfirmHelp" class="form-text text-danger d-flex align-items-center gap-1 mt-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @else
                                        <div id="passwordConfirmHelp" class="form-text text-muted small">Harus sama dengan password di atas</div>
                                    @enderror
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" wire:model.defer="terms" aria-describedby="termsHelp">
                                        <label class="form-check-label text-muted small" for="terms">
                                            Saya menyetujui <a href="#" class="text-primary text-decoration-none" wire:ignore>Syarat & Ketentuan</a> dan <a href="#" class="text-primary text-decoration-none" wire:ignore>Kebijakan Privasi</a>
                                        </label>
                                    </div>
                                    @error('terms')
                                        <div id="termsHelp" class="form-text text-danger d-flex align-items-center gap-1 mt-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 fw-medium py-3 rounded-pill"
                                    wire:loading.attr="disabled"
                                    wire:target="register"
                                >
                                    <!-- Default state: visible, HIDE during loading -->
                                    <span wire:loading.remove wire:target="register" class="d-flex align-items-center justify-content-center gap-2">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <line x1="19" y1="8" x2="19" y2="14"></line>
                                            <line x1="22" y1="11" x2="16" y2="11"></line>
                                        </svg>
                                        Daftar
                                    </span>
                                    <!-- Loading state: hidden by default, SHOW during loading (only spinner) -->
                                    <span wire:loading wire:target="register" class="d-none align-items-center justify-content-center" style="display: none;">
                                        <i class="fa fa-spinner fa-spin fa-lg" role="status" aria-hidden="true"></i>
                                        <span class="sr-only">Memproses...</span>
                                    </span>
                                </button>
                            </div>
                        </form>

                        <!-- Divider -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex align-items-center text-muted small">
                                    <hr class="flex-grow-1 border-secondary opacity-25">
                                    <span class="px-3">sudah punya akun?</span>
                                    <hr class="flex-grow-1 border-secondary opacity-25">
                                </div>
                            </div>
                        </div>

                        <!-- Login Link -->
                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p class="text-muted small mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-medium text-primary text-decoration-none">Masuk di sini</a></p>
                            </div>
                        </div>

                        <!-- Server/Client Time -->
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <small class="text-muted d-block">Server: <span id="serverTime" class="fw-monospace">{{ $jam }}</span></small>
                                <small class="text-muted d-block">Client: <span id="clientTime" class="fw-monospace">-</span></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Note -->
                <p class="text-center text-muted small mt-3 mb-0">
                    &copy; {{ date('Y') }} Nominatif. Hak cipta dilindungi.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Client time
    function updateClientTime() {
        const el = document.getElementById('clientTime');
        if (el) el.innerText = new Date().toLocaleString('id-ID');
    }

    // Server time
    function updateServerTime() {
        const el = document.getElementById('serverTime');
        if (!el) return;
        fetch("{{ route('server.time') }}")
            .then(res => res.ok ? res.text() : '{{ $jam }}')
            .then(time => { el.innerText = time; })
            .catch(() => { el.innerText = '{{ $jam }}'; });
    }

    updateClientTime();
    updateServerTime();
    setInterval(updateClientTime, 1000);
    setInterval(updateServerTime, 1000);
</script>
@endpush