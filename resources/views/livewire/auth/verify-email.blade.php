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
                        <p class="text-muted small mb-0">Kami telah mengirim link verifikasi ke email Anda</p>
                    </div>

                    <div class="card-body px-4 py-4">
                        <!-- Success from Register -->
                        @if (session('register_success'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                <svg class="me-2 flex-shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <span>{{ session('register_success') }}</span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        @endif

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

                        <!-- Success Alert -->
                        @if ($success)
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" wire:ignore>
                                <svg class="me-2 flex-shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <span>{{ $success }}</span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        @endif

                        @if ($verified)
                            <div class="text-center mb-4">
                                <div class="mb-3">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-success mx-auto d-block">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M8 12l3 3 5-5"></path>
                                    </svg>
                                </div>
                                <h5 class="fw-medium text-dark mb-2">Email Terverifikasi!</h5>
                                <p class="text-muted small mb-1">
                                    Email <strong>{{ $email }}</strong> berhasil diverifikasi.
                                </p>
                            </div>
                            <div class="text-center mb-4">
                                <p class="text-muted small mb-2">
                                    Mengarahkan ke halaman login dalam <strong id="countdown">5</strong> detik...
                                </p>
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg fw-medium py-3 rounded-pill w-100">
                                    Lanjut ke Login Sekarang
                                </a>
                            </div>
                        @else
                            <div class="text-center mb-4">
                                <div class="mb-3">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-primary mx-auto d-block">
                                        <path d="M22 6C22 4.89543 21.1046 4 20 4H4C2.89543 4 2 4.89543 2 6V18C2 19.1046 2.89543 20 4 20H20C21.1046 20 22 19.1046 22 18V6Z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                </div>
                                <h5 class="fw-medium text-dark mb-2">Cek Email Anda</h5>
                                <p class="text-muted small mb-1">
                                    Kami telah mengirim link verifikasi ke <strong>{{ $email }}</strong>.<br>
                                    Silakan buka email dan klik link verifikasi untuk mengaktifkan akun.
                                </p>
                                <div class="alert alert-warning small mb-0 py-2">
                                    <strong>Tidak menerima email?</strong> Cek folder <strong>Spam/Junk</strong>.
                                </div>
                            </div>
                            <div class="d-grid gap-2 text-center">
                                <button
                                    type="button"
                                    class="btn btn-primary btn-lg fw-medium py-3 rounded-pill"
                                    wire:click="resendVerification"
                                    wire:loading.attr="disabled"
                                >
                                    <span wire:loading.remove wire:target="resendVerification" class="d-flex align-items-center justify-content-center gap-2">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        Kirim Ulang Link
                                    </span>
                                    <span wire:loading wire:target="resendVerification" class="d-none align-items-center justify-content-center gap-2" style="display: none;">
                                        <i class="fa fa-spinner fa-spin fa-lg" role="status" aria-hidden="true"></i>
                                        <span class="sr-only">Mengirim...</span>
                                    </span>
                                </button>

                                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg fw-medium py-3 rounded-pill">
                                    <i class="fa fa-sign-in-alt me-1"></i> Login
                                </a>
                            </div>
                        @endif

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

<script>
    (function() {
        function updateClientTime() {
            const el = document.getElementById('clientTime');
            if (el) el.innerText = new Date().toLocaleString('id-ID');
        }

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

        (function() {
            let countdown = 5;
            const countdownEl = document.getElementById('countdown');
            if (!countdownEl) return;
            const timer = setInterval(function() {
                countdown--;
                countdownEl.innerText = countdown;
                if (countdown <= 0) {
                    clearInterval(timer);
                    window.location.href = "{{ route('login') }}";
                }
            }, 1000);
        })();
    })();
</script>