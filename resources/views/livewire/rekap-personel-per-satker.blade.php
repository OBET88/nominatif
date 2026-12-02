<div>
    <div class="row page-titles mx-0">
        <div class="col">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">{{ $reportTitle }}</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $reportHeading }}</h4>
                <p class="text-muted">Definitif · {{ $period }}</p>
                @include('livewire.partials.report-strength-filter')
                <fieldset class="mb-3">
                    <legend class="h6">Departemen yang ditampilkan</legend>
                    <div class="mb-2">
                        <button type="button" class="btn btn-sm btn-outline-primary" wire:click="selectAllDepartments">Pilih Semua</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="clearDepartments">Kosongkan</button>
                        <span class="small text-muted ml-2">{{ $selectedDepartments->count() }} dipilih</span>
                    </div>
                    <div class="row">
                        @foreach ($departments as $department)
                            <div class="col-12 col-sm-6 col-lg-3 mb-1" wire:key="satker-filter-{{ $department->id }}">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="satker-{{ $department->id }}"
                                           value="{{ $department->id }}" wire:model.live="departmentIds">
                                    <label class="form-check-label" for="satker-{{ $department->id }}">{{ $department->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
                <div wire:loading wire:target="strengthTypes,departmentIds,selectAllDepartments,clearDepartments" class="small text-muted mb-2" role="status">
                    Memuat rekap…
                </div>

                @if ($selectedDepartments->isEmpty())
                    <p class="text-muted mb-0">Pilih departemen untuk menampilkan rekap.</p>
                @else
                    <div class="mb-3">
                        <button type="button" class="btn btn-danger" wire:click="download"
                                wire:loading.attr="disabled" wire:target="download,exportExcel,strengthTypes,departmentIds,selectAllDepartments,clearDepartments">
                            <span wire:loading.remove wire:target="download">
                                <i class="fa fa-file-pdf-o mr-1" aria-hidden="true"></i> Download PDF
                            </span>
                            <span wire:loading wire:target="download" role="status">
                                <i class="fa fa-spinner fa-spin mr-1" aria-hidden="true"></i> Memproses PDF...
                            </span>
                        </button>
                        <button type="button" class="btn btn-success" wire:click="exportExcel"
                                wire:loading.attr="disabled" wire:target="download,exportExcel,strengthTypes,departmentIds,selectAllDepartments,clearDepartments">
                            <span wire:loading.remove wire:target="exportExcel">
                                <i class="fa fa-file-excel-o mr-1" aria-hidden="true"></i> Export Excel
                            </span>
                            <span wire:loading wire:target="exportExcel" role="status">
                                <i class="fa fa-spinner fa-spin mr-1" aria-hidden="true"></i> Memproses Excel...
                            </span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        @include('livewire.partials.rekap-per-satker-table')
                    </div>
                    <p class="small text-muted mb-0">Satker mengikuti departemen jabatan definitif. DSP menggunakan formasi PMPP dan Nyata menggunakan personel aktif di satker yang dipilih.</p>
                @endif
            </div>
        </div>
    </div>
</div>
