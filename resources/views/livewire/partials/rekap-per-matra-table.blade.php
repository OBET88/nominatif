<table class="table table-sm table-bordered text-center">
    <thead class="bg-light">
        <tr>
            <th rowspan="2" scope="col">No.</th>
            <th rowspan="2" scope="col" class="text-left">Pangkat / Pegawai</th>
            <th rowspan="2" scope="col">DSP</th>
            @foreach (['TNI AD' => ['AD', '#9ad15c'], 'TNI AL' => ['AL', '#9dd0df'], 'TNI AU' => ['AU', '#4cc1eb']] as $name => [$abbr, $color])
                <th rowspan="2" style="background: {{ $color }}">DSP {{ $abbr }}</th>
                <th colspan="2" scope="colgroup" style="background: {{ $color }}">{{ $name }}</th>
                <th rowspan="2" style="background: {{ $color }}">Nyata</th>
                <th rowspan="2" style="background: {{ $color }}">(+/-)</th>
                <th rowspan="2" style="background: {{ $color }}">Ket.</th>
            @endforeach
            <th rowspan="2">Jml. Nyata</th>
            <th rowspan="2">(+/-)</th>
            <th rowspan="2">Ket.</th>
        </tr>
        <tr>
            <th style="background: #9ad15c">Pria</th><th style="background: #9ad15c">Wanita</th>
            <th style="background: #9dd0df">Pria</th><th style="background: #9dd0df">Wanita</th>
            <th style="background: #4cc1eb">Pria</th><th style="background: #4cc1eb">Wanita</th>
        </tr>
    </thead>
    <tbody>
        @php($rowNumber = 1)
        @foreach ($militaryRows as $row)
            @include('livewire.partials.rekap-per-matra-row', ['number' => $rowNumber++])
        @endforeach
        @include('livewire.partials.rekap-per-matra-row', ['row' => $militarySummary, 'rowClass' => 'table-warning'])
        <tr class="bg-light"><th colspan="24" class="text-left">Pegawai Sipil</th></tr>
        @foreach ($civilSections as $section)
            @if ($showCivilRanks)
                <tr class="bg-light"><th colspan="24" class="text-left">{{ $section['label'] }}</th></tr>
                @foreach ($section['rows'] as $row)
                    @include('livewire.partials.rekap-per-matra-row', ['number' => $rowNumber++])
                @endforeach
                @include('livewire.partials.rekap-per-matra-row', ['row' => $section['subtotal'], 'rowClass' => 'bg-light'])
            @else
                @include('livewire.partials.rekap-per-matra-row', ['row' => $section['subtotal'], 'number' => $rowNumber++])
            @endif
        @endforeach
        @include('livewire.partials.rekap-per-matra-row', ['row' => $civilSummary, 'rowClass' => 'table-warning'])
        @include('livewire.partials.rekap-per-matra-row', ['row' => $grandTotal, 'rowClass' => 'table-success'])
    </tbody>
</table>
