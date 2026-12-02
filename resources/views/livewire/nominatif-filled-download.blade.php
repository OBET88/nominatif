<div class="container-fluid pt-4">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Unduh Nominatif Terisi</h4>
            <p>Laporan terbaru untuk jabatan yang sudah terisi.</p>
            <button type="button" class="btn btn-danger mb-2" wire:click="download" wire:loading.attr="disabled" wire:target="download,exportExcel">
                <span wire:loading.remove wire:target="download">Download PDF</span>
                <span role="status" wire:loading wire:target="download"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Memproses PDF...</span>
            </button>
            <button type="button" class="btn btn-success mb-2" wire:click="exportExcel" wire:loading.attr="disabled" wire:target="download,exportExcel">
                <span wire:loading.remove wire:target="exportExcel">Export Excel</span>
                <span role="status" wire:loading wire:target="exportExcel"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Memproses Excel...</span>
            </button>
            <div><a href="{{ route('nominatif') }}">Buka laporan Nominatif</a></div>
        </div>
    </div>
</div>
