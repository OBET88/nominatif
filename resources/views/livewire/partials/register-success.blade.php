<div class="text-center py-5">
    <div class="mb-4">
        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
            <i class="fa fa-check fa-3x text-white"></i>
        </div>
    </div>
    
    <h3 class="fw-bold text-success mb-2">Registrasi Berhasil!</h3>
    <p class="text-muted mb-4">Data Anda telah disimpan ke sistem.</p>

    <div class="card bg-light border-0 mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-6">
                    <p class="fw-bold text-primary mb-0">{{ $nrp }}</p>
                    <small class="text-muted">NRP/NIP</small>
                </div>
                <div class="col-6">
                    <p class="fw-bold text-primary mb-0">{{ $name }}</p>
                    <small class="text-muted">Nama</small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2">
        @if($nrp)
            <a href="{{ route('formulir-inti.download', ['token' => $campaign->token, 'nrp' => $nrp]) }}"
               target="_blank" class="btn btn-success">
                <i class="fa fa-download me-1"></i> Download Formulir Inti
            </a>
        @endif
        <a href="{{ route('qr.register', $campaign->token) }}" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i> Registrasi Lain
        </a>
    </div>
</div>
