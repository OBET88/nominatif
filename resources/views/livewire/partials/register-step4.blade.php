<form wire:submit.prevent="saveUpload" enctype="multipart/form-data">
    <h6 class="fw-bold text-dark mb-3">Upload Dokumen</h6>
    
    <div class="row g-3">
        <!-- Foto -->
        <div class="col-md-4">
            <fieldset class="border p-3 rounded h-100">
                <legend class="w-auto px-2 fw-bold">📸 Foto Profil <span class="text-danger">*</span></legend>
                
                <div class="text-center mb-3">
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                    @else
                        <div class="bg-light rounded d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                            <i class="fa fa-user fa-3x text-muted"></i>
                        </div>
                    @endif
                </div>
                
                <div class="mb-2">
                    <input type="file" class="form-control @error('photo') is-invalid @enderror" wire:model="photo" accept="image/*">
                    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-text text-muted small">JPG/PNG, max 2MB</div>
            </fieldset>
        </div>

        <!-- Dokumen Pendukung -->
        <div class="col-md-8">
            <fieldset class="border p-3 rounded h-100">
                <legend class="w-auto px-2 fw-bold">📄 Dokumen Pendukung</legend>
                
                <!-- 1. Riwayat Hidup (Wajib) -->
                <div class="mb-3">
                    <label class="form-label fw-medium">
                        1. Riwayat Hidup <span class="text-danger">*</span>
                    </label>
                    <input type="file" class="form-control @error('riwayat_hidup') is-invalid @enderror" 
                           wire:model="riwayat_hidup" accept=".pdf,.jpg,.jpeg,.png">
                    @error('riwayat_hidup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($riwayat_hidup)
                        <div class="form-text text-success small">
                            <i class="fa fa-check me-1"></i> {{ $riwayat_hidup->getClientOriginalName() }} ({{ number_format($riwayat_hidup->getSize()/1024, 1) }} KB)
                        </div>
                    @endif
                </div>

                <!-- 2. KEP -->
                <div class="mb-3">
                    <label class="form-label fw-medium">2. KEP</label>
                    <input type="file" class="form-control @error('kep') is-invalid @enderror" 
                           wire:model="kep" accept=".pdf,.jpg,.jpeg,.png">
                    @error('kep') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($kep)
                        <div class="form-text text-success small">
                            <i class="fa fa-check me-1"></i> {{ $kep->getClientOriginalName() }} ({{ number_format($kep->getSize()/1024, 1) }} KB)
                        </div>
                    @endif
                </div>

                <!-- 3. SKP -->
                <div class="mb-3">
                    <label class="form-label fw-medium">3. SKP</label>
                    <input type="file" class="form-control @error('skp') is-invalid @enderror" 
                           wire:model="skp" accept=".pdf,.jpg,.jpeg,.png">
                    @error('skp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($skp)
                        <div class="form-text text-success small">
                            <i class="fa fa-check me-1"></i> {{ $skp->getClientOriginalName() }} ({{ number_format($skp->getSize()/1024, 1) }} KB)
                        </div>
                    @endif
                </div>

                <!-- 4. KK -->
                <div class="mb-3">
                    <label class="form-label fw-medium">4. KK</label>
                    <input type="file" class="form-control @error('kk') is-invalid @enderror" 
                           wire:model="kk" accept=".pdf,.jpg,.jpeg,.png">
                    @error('kk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($kk)
                        <div class="form-text text-success small">
                            <i class="fa fa-check me-1"></i> {{ $kk->getClientOriginalName() }} ({{ number_format($kk->getSize()/1024, 1) }} KB)
                        </div>
                    @endif
                </div>

                <!-- 5. BPJS -->
                <div class="mb-3">
                    <label class="form-label fw-medium">5. BPJS</label>
                    <input type="file" class="form-control @error('bpjs') is-invalid @enderror" 
                           wire:model="bpjs" accept=".pdf,.jpg,.jpeg,.png">
                    @error('bpjs') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($bpjs)
                        <div class="form-text text-success small">
                            <i class="fa fa-check me-1"></i> {{ $bpjs->getClientOriginalName() }} ({{ number_format($bpjs->getSize()/1024, 1) }} KB)
                        </div>
                    @endif
                </div>

                <div class="form-text text-muted small">Format: PDF/JPG/PNG, max 5MB per file</div>
            </fieldset>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-outline-secondary" wire:click="previousStep">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </button>
        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
            <span wire:loading.remove.delay class="d-inline-flex">Lanjutkan <i class="fa fa-arrow-right ms-1"></i></span>
            <span wire:loading class="d-none" style="display: none;" wire:loading.remove.delay>
                <i class="fa fa-spinner fa-spin fa-lg me-2"></i>
            </span>
        </button>
    </div>
</form>