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
                <h4 class="card-title text-center">{{ $heading }}{{ $civilSections->isNotEmpty() ? " (Pangkat)" : "" }}</h4>
                <p class="text-muted">Definitif · {{ $period }}</p>
                @include('livewire.partials.report-strength-filter')
                <div class="mb-3">
                    <button type="button" class="btn btn-danger" wire:click="download"
                            wire:loading.attr="disabled" wire:target="download,exportExcel,strengthTypes">
                        <span wire:loading.remove wire:target="download">
                            <i class="fa fa-file-pdf-o mr-1" aria-hidden="true"></i> Download PDF
                        </span>
                        <span wire:loading wire:target="download" role="status">
                            <i class="fa fa-spinner fa-spin mr-1" aria-hidden="true"></i> Memproses PDF...
                        </span>
                    </button>
                    <button type="button" class="btn btn-success" wire:click="exportExcel"
                            wire:loading.attr="disabled" wire:target="download,exportExcel,strengthTypes">
                        <span wire:loading.remove wire:target="exportExcel">
                            <i class="fa fa-file-excel-o mr-1" aria-hidden="true"></i> Export Excel
                        </span>
                        <span wire:loading wire:target="exportExcel" role="status">
                            <i class="fa fa-spinner fa-spin mr-1" aria-hidden="true"></i> Memproses Excel...
                        </span>
                    </button>
                </div>
                <div class="table-responsive">
                    @include('livewire.partials.rekap-per-matra-table')
                </div>
                <p class="small text-muted mb-0">Angka pegawai sipil ditampilkan pada blok kolom pertama sesuai format rekap.</p>
            </div>
        </div>
    </div>
</div>
