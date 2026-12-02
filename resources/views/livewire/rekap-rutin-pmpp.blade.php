<div>
    <div class="row page-titles mx-0">
        <div class="col">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Rekap Rutin PMPP</li>
            </ol>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Rekapitulasi Kekuatan Prajurit Satker PMPP TNI</h4>
                @include('livewire.partials.report-strength-filter')
                <div class="mb-3">
                    <button type="button" class="btn btn-danger" wire:click="download"
                            wire:loading.attr="disabled" wire:target="download,exportExcel,strengthTypes">
                        Download PDF
                    </button>
                    <button type="button" class="btn btn-success" wire:click="exportExcel"
                            wire:loading.attr="disabled" wire:target="download,exportExcel,strengthTypes">
                        Export Excel
                    </button>
                </div>
                <div class="table-responsive">
                    @include('livewire.partials.rekap-rutin-pmpp-table')
                </div>
                <p class="small text-muted mb-0">* Jumlah anak mengikuti data personel. Status penerima tunjangan belum tercatat.</p>
            </div>
        </div>
    </div>
</div>
