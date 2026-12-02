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
        @if ($civilSections->isNotEmpty())
            @foreach ($civilSections as $section)
                <tr class="bg-light"><th colspan="14" scope="rowgroup" class="text-left">{{ $section['label'] }}</th></tr>
                @foreach ($section['rows'] as $row)
                    @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $row, 'number' => $rowNumber++])
                @endforeach
                @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $section['subtotal'], 'rowClass' => 'bg-light'])
            @endforeach
        @else
            @foreach ($civilRows as $row)
                @include('livewire.partials.rekap-rutin-pmpp-row', [
                    'row' => $row + ['dspRows' => $loop->first ? $civilRows->count() : 0],
                    'number' => $rowNumber++,
                ])
            @endforeach
        @endif
        @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $civilTotal, 'rowClass' => 'table-warning'])
        @include('livewire.partials.rekap-rutin-pmpp-row', ['row' => $grandTotal, 'rowClass' => 'table-success'])
    </tbody>
</table>
