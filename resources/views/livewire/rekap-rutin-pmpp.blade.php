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
                <div class="table-responsive">
                    <table class="table table-sm table-bordered text-center">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="2">No.</th>
                                <th rowspan="2" class="text-left">Pangkat / Pegawai</th>
                                <th rowspan="2">DSP</th>
                                <th colspan="3" scope="colgroup">Nyata</th>
                                <th colspan="3" scope="colgroup">Warakawuri</th>
                                <th rowspan="2">Istri</th>
                                <th rowspan="2">Suami</th>
                                <th rowspan="2">Jumlah</th>
                                <th rowspan="2">Jumlah Anak*</th>
                                <th rowspan="2">Ket.</th>
                            </tr>
                            <tr>
                                <th>Pria</th><th>Wanita</th><th>Jumlah</th>
                                <th>Janda</th><th>Duda</th><th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-light"><th colspan="14" scope="rowgroup" class="text-left">TNI</th></tr>
                            @php($officerGroups = ['Pati', 'Pamen', 'Pama'])
                            @php($lastOfficerGroup = $militarySections->keys()->intersect($officerGroups)->last())
                            @php($rowNumber = 1)
                            @foreach ($militarySections as $group => $section)
                                @foreach ($section['rows'] as $row)
                                    @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $row, 'number' => $rowNumber++])
                                @endforeach
                                @include('livewire.partials.rekap-rutin-pmpp-row', [
                                    'row' => $section['subtotal'],
                                    'rowClass' => in_array($group, $officerGroups, true) ? 'bg-light' : 'table-warning',
                                ])
                                @if ($group === $lastOfficerGroup)
                                    @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $officerTotal, 'rowClass' => 'table-warning'])
                                @endif
                            @endforeach
                            @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $militaryTotal, 'rowClass' => 'table-danger'])
                            <tr class="bg-light"><th colspan="14" scope="rowgroup" class="text-left">Pegawai Sipil</th></tr>
                            @foreach ($civilRows as $row)
                                @include('livewire.partials.rekap-rutin-pmpp-row', [
                                    'row' => $row + ['dspRows' => $loop->first ? $civilRows->count() : 0],
                                    'number' => $rowNumber++,
                                ])
                            @endforeach
                            @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $grandTotal, 'rowClass' => 'table-success'])
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted mb-0">* Jumlah anak mengikuti data personel. Status penerima tunjangan belum tercatat.</p>
            </div>
        </div>
    </div>
</div>
