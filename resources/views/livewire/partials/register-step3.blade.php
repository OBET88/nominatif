<form wire:submit.prevent="saveOrganizational">
    <h6 class="fw-bold text-dark mb-3">Data Organisasi</h6>
    
    <div class="row g-3">
        <!-- Pangkat -->
        <div class="col-md-6">
            <label for="rank" class="form-label fw-medium">Pangkat <span class="text-danger">*</span></label>
            <div class="position-relative" x-data="dropdownSearch" 
                 x-init="items = @json($ranks); filtered = items"
                 data-key="ranks"
                 @click.outside="open = false">
                <input type="text" class="form-control @error('rank') is-invalid @enderror" 
                       id="rank_search" placeholder="Cari pangkat..." 
                       wire:model.live.debounce.300ms="rank_search"
                       x-model="search"
                       x-on:focus="open = true"
                       x-on:input="filterResults()"
                       autocomplete="off"
                       @keydown.down.prevent="focusFirst()"
                       @keydown.escape="open = false"
                       x-ref="searchInput">
                <input type="hidden" id="rank" wire:model="rank">
                <div class="dropdown-menu w-100 mt-1" style="max-height: 200px; overflow-y: auto; position: absolute; z-index: 1000; width: 100%;" 
                     x-show="open && filtered.length > 0" x-transition x-ref="dropdown">
                    <template x-for="rank in filtered" :key="rank.id">
                        <a class="dropdown-item" 
                           :class="{ active: rank.id == @json($rank) }"
                           wire:click="selectRank(rank.id)" 
                           href="#" 
                           @click="open = false"
                           x-text="rank.name"></a>
                    </template>
                    <div x-show="filtered.length === 0" class="dropdown-item text-muted text-center py-2">
                        Tidak ditemukan
                    </div>
                </div>
            </div>
            @if ($rank)
                <div class="form-text text-success small mt-1">
                    <i class="fa fa-check me-1"></i> Terpilih: {{ $ranks->firstWhere('id', $rank)?->name }}
                </div>
            @endif
            @error('rank') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Jabatan -->
        <div class="col-md-6">
            <label for="position" class="form-label fw-medium">Jabatan <span class="text-danger">*</span></label>
            <div class="position-relative" x-data="dropdownSearch" 
                 x-init="items = @json($positions); filtered = items"
                 data-key="positions"
                 @click.outside="open = false">
                <input type="text" class="form-control @error('position') is-invalid @enderror" 
                       id="position_search" placeholder="Cari jabatan..." 
                       wire:model.live.debounce.300ms="position_search"
                       x-model="search"
                       x-on:focus="open = true"
                       x-on:input="filterResults()"
                       autocomplete="off"
                       @keydown.down.prevent="focusFirst()"
                       @keydown.escape="open = false"
                       x-ref="searchInput">
                <input type="hidden" id="position" wire:model="position">
                <div class="dropdown-menu w-100 mt-1" style="max-height: 200px; overflow-y: auto; position: absolute; z-index: 1000; width: 100%;" 
                     x-show="open && filtered.length > 0" x-transition x-ref="dropdown">
                    <template x-for="position in filtered" :key="position.id">
                        <a class="dropdown-item" 
                           :class="{ active: position.id == @json($position) }"
                           wire:click="selectPosition(position.id)" 
                           href="#" 
                           @click="open = false"
                           x-text="position.name + (position.level ? ' (' + position.level.name + ')' : '')"></a>
                    </template>
                    <div x-show="filtered.length === 0" class="dropdown-item text-muted text-center py-2">
                        Tidak ditemukan
                    </div>
                </div>
            </div>
            @if ($position)
                <div class="form-text text-success small mt-1">
                    <i class="fa fa-check me-1"></i> Terpilih: {{ $positions->firstWhere('id', $position)?->name }}
                </div>
            @endif
            @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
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