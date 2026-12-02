<div>
<div class="container-fluid">
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/">Dashboard</a> / <a href="/">{{ $headSlot }}</a>
                </li>
            </ol>
        </div>
    </div>

    {{-- Tombol Download PDF --}}
    <div class="col-lg-12">
        <div class="card mb-3">
            <div class="card-body">
                @include('livewire.partials.report-strength-filter')

                <button 
                    wire:click="download"
                    class="btn btn-danger"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="download">
                        <i class="fa fa-file-pdf"></i> Download PDF {{ $headSlot }}
                    </span>
                    <span wire:loading wire:target="download">
                        <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
                    </span>
                </button>

                <button wire:click="exportExcel" class="btn btn-success" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="exportExcel">
                                        <i class="bi bi-file-earmark-excel"></i> Export Excel
                                    </span>

                                    <span wire:loading wire:target="exportExcel">
                                        <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
                                    </span>

                                        
                                </button>
                                
            </div>
        </div>
    </div>

    {{-- Tabel Rekap Branch < 3 --}}
    <div class="col-lg-12">
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title">Rekap Branch TNI</h4>
               @include('partials/_rekap-tabel', [
                    'title' => 'Rekap TNI',
                    'branches' => $branchTNI,
                    'ranks' => $ranksTNI,
                    'rekap' => $rekap
                ])
            </div>
        </div>
    </div>

    {{-- Tabel Rekap Branch >= 3 --}}
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Rekap Branch PNS</h4>
                @include('partials/_rekap-tabel', [
                    'title' => 'Rekap PNS',
                    'branches' => $branchPNS,
                    'ranks' => $ranksPNS,
                    'rekap' => $rekap
                ])
            </div>
        </div>
    </div>
</div>

<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
    th, td { border: 1px solid #000; padding: 6px; }
    th { background: #f0f0f0; }
    .fw-bold { font-weight: bold; }
</style>

</div>