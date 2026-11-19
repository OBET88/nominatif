<form wire:submit.prevent="savePersonal">
    <h6 class="fw-bold text-dark mb-3">Data Pribadi</h6>
    
    <div class="row g-3">
        <!-- Nama -->
        <div class="col-md-6">
            <label for="name" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                   id="name" placeholder="Nama lengkap" wire:model="name">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Email -->
        <div class="col-md-6">
            <label for="email" class="form-label fw-medium">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" placeholder="email@domain.com" wire:model="email">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- NIK -->
        <div class="col-md-6">
            <label for="nik" class="form-label fw-medium">NIK <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="text" 
                       class="form-control @error('nik') is-invalid @enderror" 
                       id="nik" placeholder="16 digit NIK" 
                       wire:model="nik" maxlength="16"
                       x-data="nikValidator"
                       x-on:input="checkNik($event.target.value)"
                       :class="{ 'is-invalid': showError }">
                <span class="input-group-text bg-light"><small>16 digit</small></span>
            </div>
            <div x-show="showError" class="invalid-feedback d-block" x-text="errorMsg"></div>
            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- No HP -->
        <div class="col-md-6">
            <label for="phone" class="form-label fw-medium">No. HP</label>
            <input type="text" class="form-control" id="phone" placeholder="08xxxxxxxxxx" wire:model="phone">
        </div>

        <!-- Tempat Lahir -->
        <div class="col-md-6">
            <label for="place_of_birth" class="form-label fw-medium">Tempat Lahir <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" 
                   id="place_of_birth" placeholder="Kota/Kabupaten" wire:model="place_of_birth">
            @error('place_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Tanggal Lahir -->
        <div class="col-md-6">
            <label for="date_of_birth" class="form-label fw-medium">Tanggal Lahir <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                   id="date_of_birth" wire:model="date_of_birth">
            @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Alamat -->
        <div class="col-12">
            <label for="address" class="form-label fw-medium">Alamat</label>
            <textarea class="form-control" id="address" rows="2" wire:model="address" placeholder="Alamat lengkap"></textarea>
        </div>

        <!-- Agama -->
        <div class="col-md-4">
            <label for="religion_id" class="form-label fw-medium">Agama <span class="text-danger">*</span></label>
            <select class="form-select @error('religion_id') is-invalid @enderror" id="religion_id" wire:model="religion_id">
                <option value="">Pilih Agama</option>
                @foreach ($religions as $religion)
                    <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                @endforeach
            </select>
            @error('religion_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Jenis Kelamin -->
        <div class="col-md-4">
            <label for="gender_id" class="form-label fw-medium">Jenis Kelamin <span class="text-danger">*</span></label>
            <select class="form-select @error('gender_id') is-invalid @enderror" id="gender_id" wire:model="gender_id">
                <option value="">Pilih Jenis Kelamin</option>
                @foreach ($genders as $gender)
                    <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                @endforeach
            </select>
            @error('gender_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Status Pernikahan -->
        <div class="col-md-4">
            <label for="marital_status" class="form-label fw-medium">Status Pernikahan <span class="text-danger">*</span></label>
            <select class="form-select @error('marital_status') is-invalid @enderror" id="marital_status" wire:model="marital_status">
                <option value="">Pilih Status</option>
                @foreach ($maritalStatuses as $ms)
                    <option value="{{ $ms->id }}">{{ $ms->status }}</option>
                @endforeach
            </select>
            @error('marital_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Jumlah Anak -->
        <div class="col-md-4">
            <label for="children" class="form-label fw-medium">Jumlah Anak</label>
            <input type="number" class="form-control" id="children" min="0" wire:model="children" placeholder="0">
        </div>

        <!-- Korp -->
        <div class="col-md-4">
            <label for="korps" class="form-label fw-medium">Korps</label>
            <input type="text" class="form-control" id="korps" placeholder="Korps/Divisi" wire:model="korps">
        </div>

        <!-- Cabang -->
        <div class="col-md-8">
            <label for="branch_id" class="form-label fw-medium">Cabang <span class="text-danger">*</span></label>
            <div class="position-relative" x-data="dropdownSearch" 
                 x-init="items = @json($branches); filtered = items"
                 data-key="branches"
                 @click.outside="open = false">
                <input type="text" class="form-control @error('branch_id') is-invalid @enderror" 
                       id="branch_search" placeholder="Cari cabang..." 
                       wire:model.live.debounce.300ms="branch_search"
                       x-model="search"
                       x-on:focus="open = true"
                       x-on:input="filterResults()"
                       autocomplete="off"
                       @keydown.down.prevent="focusFirst()"
                       @keydown.escape="open = false"
                       x-ref="searchInput">
                <input type="hidden" id="branch_id" wire:model="branch_id">
                <div class="dropdown-menu w-100 mt-1" style="max-height: 200px; overflow-y: auto; position: absolute; z-index: 1000; width: 100%;" 
                     x-show="open && filtered.length > 0" x-transition x-ref="dropdown">
                    <template x-for="branch in filtered" :key="branch.id">
                        <a class="dropdown-item" 
                           :class="{ active: branch.id == @json($branch_id) }"
                           wire:click="selectBranch(branch.id)" 
                           href="#" 
                           @click="open = false"
                           x-text="branch.name + (branch.category ? ' (' + branch.category.name + ')' : '')"></a>
                    </template>
                    <div x-show="filtered.length === 0" class="dropdown-item text-muted text-center py-2">
                        Tidak ditemukan
                    </div>
                </div>
            </div>
            @if ($branch_id)
                <div class="form-text text-success small mt-1">
                    <i class="fa fa-check me-1"></i> Terpilih: {{ $branches->firstWhere('id', $branch_id)?->name }} {{ $branches->firstWhere('id', $branch_id)?->category ? '(' . $branches->firstWhere('id', $branch_id)?->category->name . ')' : '' }}
                </div>
            @endif
            @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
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