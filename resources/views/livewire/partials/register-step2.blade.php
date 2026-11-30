<form wire:submit.prevent="savePersonal">
    <h6 class="fw-bold text-dark mb-3">Data Pribadi</h6>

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
                <label class="col-form-label col-md-5" for="name">Nama <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" placeholder="Nama lengkap" wire:model="name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="email">Email <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" placeholder="email@domain.com" wire:model="email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="nik">NIK <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('nik') is-invalid @enderror"
                           id="nik" placeholder="16 digit NIK"
                           wire:model="nik" maxlength="16"
                           x-data="nikValidator"
                           x-on:input="checkNik($event.target.value)"
                           :class="{ 'is-invalid': showError }">
                    <div x-show="showError" class="invalid-feedback d-block" x-text="errorMsg"></div>
                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="phone">No. HP</label>
                <div class="col-md-7">
                    <input type="text" class="form-control" id="phone" placeholder="08xxxxxxxxxx" wire:model="phone">
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="npwp">No. NPWP</label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('npwp') is-invalid @enderror"
                           id="npwp" placeholder="Nomor NPWP" wire:model="npwp" maxlength="30">
                    @error('npwp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="no_bpjs">No. BPJS</label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('no_bpjs') is-invalid @enderror"
                           id="no_bpjs" placeholder="Nomor BPJS" wire:model="no_bpjs" maxlength="30">
                    @error('no_bpjs') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="place_of_birth">Tempat Lahir <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror"
                           id="place_of_birth" placeholder="Kota/Kabupaten" wire:model="place_of_birth">
                    @error('place_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="date_of_birth">Tgl Lahir <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                           id="date_of_birth" wire:model="date_of_birth">
                    @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="form-group row">
                <label class="col-form-label col-md-2" for="address">Alamat</label>
                <div class="col-md-10">
                    <textarea class="form-control" id="address" rows="2" wire:model="address" placeholder="Alamat lengkap"></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="religion_id">Agama <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control @error('religion_id') is-invalid @enderror" id="religion_id" wire:model="religion_id">
                        <option value="">Pilih</option>
                        @foreach ($religions as $religion)
                            <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                        @endforeach
                    </select>
                    @error('religion_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="gender_id">Jenis Kelamin <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control @error('gender_id') is-invalid @enderror" id="gender_id" wire:model="gender_id">
                        <option value="">Pilih</option>
                        @foreach ($genders as $gender)
                            <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                        @endforeach
                    </select>
                    @error('gender_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="marital_status">Status Nikah <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control @error('marital_status') is-invalid @enderror" id="marital_status" wire:model="marital_status">
                        <option value="">Pilih</option>
                        @foreach ($maritalStatuses as $ms)
                            <option value="{{ $ms->id }}">{{ $ms->status }}</option>
                        @endforeach
                    </select>
                    @error('marital_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="children">Jml Anak</label>
                <div class="col-md-7">
                    <input type="number" class="form-control" id="children" min="0" wire:model="children" placeholder="0">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="korps">Korps</label>
                <div class="col-md-7">
                    <input type="text" class="form-control" id="korps" placeholder="Korps/Divisi" wire:model="korps">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="branch_id">Cabang <span class="text-danger">*</span></label>
                <div class="col-md-7">
                    <select class="form-control @error('branch_id') is-invalid @enderror" id="branch_id" wire:model="branch_id">
                        <option value="">Pilih</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}{{ $branch->category ? ' (' . $branch->category->name . ')' : '' }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="blood_type">Gol. Darah</label>
                <div class="col-md-7">
                    <select class="form-control @error('blood_type') is-invalid @enderror" id="blood_type" wire:model="blood_type">
                        <option value="">Pilih</option>
                        @foreach (['A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                            <option value="{{ $bt }}">{{ $bt }}</option>
                        @endforeach
                    </select>
                    @error('blood_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="spouse_name">Nama Istri</label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('spouse_name') is-invalid @enderror"
                           id="spouse_name" placeholder="Nama lengkap istri" wire:model="spouse_name">
                    @error('spouse_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="marriage_certificate_number">No. Surat Nikah</label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('marriage_certificate_number') is-invalid @enderror"
                           id="marriage_certificate_number" placeholder="Nomor surat nikah" wire:model="marriage_certificate_number" maxlength="100">
                    @error('marriage_certificate_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="father_name">Nama Ayah</label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('father_name') is-invalid @enderror"
                           id="father_name" placeholder="Nama ayah kandung" wire:model="father_name">
                    @error('father_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-form-label col-md-5" for="mother_name">Nama Ibu</label>
                <div class="col-md-7">
                    <input type="text" class="form-control @error('mother_name') is-invalid @enderror"
                           id="mother_name" placeholder="Nama ibu kandung" wire:model="mother_name">
                    @error('mother_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
