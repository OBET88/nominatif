<div wire:updated="initSelect2()" class="qr-register-container min-vh-100 d-flex align-items-center justify-content-center py-4" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card qr-register-card shadow-lg border-0 rounded-lg overflow-hidden">
                    <!-- Campaign Header -->
                    <div class="card-header bg-white border-0 pt-4 pb-3 text-center">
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
                        <h3 class="mb-1 fw-bold text-dark">{{ $campaign->name }}</h3>
                        <p class="text-muted small mb-0">{{ $campaign->description }}</p>
                    </div>

                    <div class="card-body px-4 py-4">
                        <!-- Error/Success Alerts -->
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

                        <!-- Progress Bar -->
                        <div class="progress mb-4" style="height: 8px; border-radius: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" 
                                 style="width: {{ $progressPercent }}%; transition: width 0.3s ease;"
                                 aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        <div class="qr-register-steps text-muted small mb-4" aria-label="Tahapan registrasi">
                            <span>1. NRP</span>
                            <span>2. Pribadi</span>
                            <span>3. Organisasi</span>
                            <span>4. Upload</span>
                            <span>5. Review</span>
                        </div>

                        <!-- Step Content -->
                        @php
                            \Log::info('View render step', ['step' => $step]);
                        @endphp
                        <div wire:key="step-{{ $step }}">
                            @if ($step === 1)
                                @include('livewire.partials.register-step1')
                            @elseif ($step === 2)
                                @include('livewire.partials.register-step2')
                            @elseif ($step === 3)
                                @include('livewire.partials.register-step3')
                            @elseif ($step === 4)
                                @include('livewire.partials.register-step4')
                            @elseif ($step === 5)
                                @include('livewire.partials.register-step5')
                            @elseif ($step === 6)
                                @include('livewire.partials.register-success')
                            @endif
                        </div>

                        <!-- Semua step punya tombol navigasi sendiri di dalam partial-nya -->
                    </div>
                </div>

                <!-- Footer -->
                <p class="text-center text-muted small mt-3 mb-0">
                    Powered by Nominatif &copy; {{ date('Y') }}
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    // Alpine.js for NIK validation
    document.addEventListener('alpine:init', () => {
        Alpine.data('nikValidator', () => ({
            valid: true,
            showError: false,
            errorMsg: '',
            checkNik(value) {
                this.valid = /^\d{16}$/.test(value);
                if (!this.valid && value.length > 0) {
                    this.showError = true;
                    this.errorMsg = 'NIK harus 16 digit angka';
                } else {
                    this.showError = false;
                }
            }
        }));
    });

    // Select2 init — runs on initial load + after every Livewire update.
    // :not(.select2) ensures only uninitialized selects get Select2.
    // After Livewire updates <select> values, Select2 widget needs to be
    // told to sync its display — re-init handles this.
    function initSelect2() {
        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;
        // Uninit existing widgets first (Livewire replaces DOM, old jQuery handles die)
        jQuery('.select2-searchable.select2').each(function() {
            jQuery(this).select2('destroy');
        });
        jQuery('.select2-searchable').each(function() {
            jQuery(this).select2({ placeholder: 'Pilih...', allowClear: true, width: '100%' });
        });
    }
    initSelect2();
    // wire:updated on the component root div calls initSelect2() after every
    // Livewire AJAX update (wire:model, wire:submit, etc.) — keeps Select2
    // in sync with pre-filled values from DB.
</script>
