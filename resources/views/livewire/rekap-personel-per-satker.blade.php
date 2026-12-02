<div>
    <div class="row page-titles mx-0">
        <div class="col">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Rekap Personel per Satker</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Rekapitulasi Personel Militer dan PNS PMPP TNI per Satker</h4>
                <p class="text-muted">Definitif · {{ $period }}</p>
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
                <div wire:loading wire:target="departmentIds,selectAllDepartments,clearDepartments" class="small text-muted mb-2" role="status">
                    Memuat rekap…
                </div>

                @if ($selectedDepartments->isEmpty())
                    <p class="text-muted mb-0">Pilih departemen untuk menampilkan rekap.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered text-center mb-2" style="width: max-content; min-width: 100%;">
                            <thead class="bg-light">
                                <tr>
                                    <th rowspan="2" scope="col">No.</th>
                                    <th rowspan="2" scope="col" class="text-left">Pangkat</th>
                                    <th rowspan="2" scope="col">DSP</th>
                                    @foreach ($selectedDepartments as $department)
                                        <th colspan="7" scope="colgroup">{{ $department->name }}</th>
                                    @endforeach
                                </tr>
                                <tr>
                                    @foreach ($selectedDepartments as $department)
                                        <th scope="col">Pria</th>
                                        <th scope="col">Wanita</th>
                                        <th scope="col">Istri</th>
                                        <th scope="col">Suami</th>
                                        <th scope="col" class="text-nowrap">Bujangan / Duda / Janda</th>
                                        <th scope="col">Anak</th>
                                        <th scope="col">Nyata</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php($rowNumber = 1)
                                @foreach ($militaryRows as $row)
                                    @include('livewire.partials.rekap-per-satker-row', ['number' => $rowNumber++])
                                @endforeach
                                @include('livewire.partials.rekap-per-satker-row', ['row' => $militaryTotal, 'number' => null, 'style' => 'table-warning'])
                                @foreach ($civilRows as $row)
                                    @include('livewire.partials.rekap-per-satker-row', ['number' => $rowNumber++])
                                @endforeach
                                @include('livewire.partials.rekap-per-satker-row', ['row' => $grandTotal, 'number' => null, 'style' => 'table-success'])
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-muted mb-0">Satker mengikuti departemen jabatan definitif. DSP menggunakan formasi PMPP dan Nyata menggunakan personel aktif di satker yang dipilih.</p>
                @endif
            </div>
        </div>
    </div>
</div>
