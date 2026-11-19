<form wire:submit.prevent="checkNrp">
    <div class="text-center mb-4">
        <div class="mb-3">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-primary mx-auto d-block">
                <rect x="3" y="4" width="18" height="16" rx="2" ry="2"></rect>
                <line x1="9" y1="9" x2="15" y2="15"></line>
                <line x1="15" y1="9" x2="9" y2="15"></line>
            </svg>
        </div>
        <h5 class="fw-medium text-dark mb-2">Masukkan NRP/NIP</h5>
        <p class="text-muted small mb-0">Masukkan NRP/NIP untuk memulai registrasi</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-floating mb-4">
                <input type="text" 
                       class="form-control form-control-lg @error('nrp') is-invalid @enderror" 
                       id="nrp" 
                       placeholder="NRP/NIP" 
                       wire:model="nrp"
                       autocomplete="username">
                <label for="nrp">NRP / NIP</label>
                @error('nrp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg py-3" wire:loading.attr="disabled">
            <span wire:loading.remove.delay class="d-inline-flex">
                <i class="fa fa-search me-2"></i> Cek NRP
            </span>
            <span wire:loading class="d-none" style="display: none;" wire:loading.remove.delay>
                <i class="fa fa-spinner fa-spin fa-lg me-2"></i> Mencari...
            </span>
        </button>
    </div>

    @if ($nrpExists && $existingPersonel)
        <div class="alert alert-info mt-4">
            <h6 class="fw-bold">NRP Ditemukan - Mode Edit</h6>
            <p class="mb-1"><strong>Nama:</strong> {{ $existingPersonel->name }}</p>
            <p class="mb-1"><strong>NRP:</strong> {{ $existingPersonel->nrp }}</p>
            <p class="mb-1"><strong>Pangkat:</strong> {{ $existingPersonel->rank->name ?? '-' }}</p>
            <p class="mb-1"><strong>Jabatan:</strong> {{ $existingPersonel->position->name ?? '-' }}</p>
            @if ($canEditExisting)
                <p class="mb-1"><span class="badge bg-success">Bisa Edit</span> {{ $editInfoMessage }}</p>
            @else
                <p class="mb-1"><span class="badge bg-danger">Tidak Bisa Edit</span> {{ $editInfoMessage }}</p>
            @endif
        </div>
    @endif
</form>