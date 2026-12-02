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
                <label class="col-form-label col-md-5" for="position">Jabatan <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control select2-searchable @error('position') is-invalid @enderror" id="position" wire:model="position">
                        <option value="">Pilih</option>
                        @foreach ($positions as $pos)
                            <option value="{{ $pos->id }}">{{ $pos->name }}{{ $pos->department ? ' — ' . $pos->department->name : '' }}{{ $pos->level ? ' (' . $pos->level->name . ')' : '' }}</option>
                        @endforeach
                    </select>
                    @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="actual_department">Departemen <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control select2-searchable @error('actual_department') is-invalid @enderror" id="actual_department" wire:model="actual_department">
                        <option value="">Pilih</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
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
