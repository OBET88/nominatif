<form wire:submit.prevent="saveOrganizational">
    <h6 class="fw-bold text-dark mb-3">Data Organisasi</h6>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" wire:ignore>
            <h6 class="fw-bold"><i class="fa fa-exclamation-triangle me-2"></i> Mohon lengkapi semua field wajib</h6>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="rank">Pangkat <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control @error('rank') is-invalid @enderror" id="rank" wire:model="rank">
                        <option value="">Pilih</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->selectionLabel() }}</option>
                        @endforeach
                    </select>
                    @error('rank') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="temporary-position">Jabatan <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('temporaryPosition') is-invalid @enderror"
                           id="temporary-position" wire:model="temporaryPosition" maxlength="255" required>
                    <small class="form-text text-muted">Ketik jabatan Anda. Admin akan menetapkan jabatan resmi.</small>
                    @error('temporaryPosition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach ([
            'kep_pangkat' => ['Nomor KEP Pangkat Terakhir', 'text'],
            'tmt_pangkat' => ['TMT Pangkat Terakhir', 'date'],
            'kep_jabatan' => ['Nomor KEP Jabatan Terakhir', 'text'],
            'tmt_jabatan' => ['TMT Jabatan Terakhir', 'date'],
        ] as $field => [$label, $type])
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-form-label col-md-5" for="qr-{{ $field }}">{{ $label }}</label>
                    <div class="col-md-7">
                        <input id="qr-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}"
                               class="form-control @error($field) is-invalid @enderror" @if ($type === 'text') maxlength="255" @endif>
                        @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="actual_department">Departemen/Satker <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control select2-searchable @error('actual_department') is-invalid @enderror" id="actual_department" wire:model="actual_department">
                        <option value="">Pilih</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ collect([$dept->name, $dept->alias1, $dept->alias2, $dept->alias3])->filter(fn ($part) => filled($part))->implode(' - ') }}</option>
                        @endforeach
                    </select>
                    @error('actual_department') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="date_of_joining">Tgl Bergabung <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="date" class="form-control @error('date_of_joining') is-invalid @enderror"
                           id="date_of_joining" wire:model="date_of_joining">
                    @error('date_of_joining') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="qr-register-actions d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-secondary" wire:click="previousStep">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </button>
        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
            <span wire:loading.remove.delay class="d-inline-flex">Lanjut <i class="fa fa-arrow-right ml-1"></i></span>
            <span wire:loading class="d-none" wire:loading.remove.delay>
                <i class="fa fa-spinner fa-spin me-1"></i>
            </span>
        </button>
    </div>
</form>
