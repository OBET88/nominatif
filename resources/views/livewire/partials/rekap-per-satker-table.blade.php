<table class="table table-sm table-bordered text-center mb-2">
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
        @if ($civilSections->isNotEmpty())
            @foreach ($civilSections as $branch => $section)
                <tr class="bg-light">
                    <th colspan="{{ 3 + 7 * $selectedDepartments->count() }}" class="text-left">{{ $branch }}</th>
                </tr>
                @foreach ($section['rows'] as $row)
                    @include('livewire.partials.rekap-per-satker-row', ['number' => $rowNumber++])
                @endforeach
                @include('livewire.partials.rekap-per-satker-row', ['row' => $section['subtotal'], 'number' => null, 'style' => 'bg-light'])
            @endforeach
            @include('livewire.partials.rekap-per-satker-row', ['row' => $civilTotal, 'number' => null, 'style' => 'table-warning'])
        @else
            @foreach ($civilRows as $row)
                @include('livewire.partials.rekap-per-satker-row', ['number' => $rowNumber++])
            @endforeach
        @endif
        @include('livewire.partials.rekap-per-satker-row', ['row' => $grandTotal, 'number' => null, 'style' => 'table-success'])
    </tbody>
</table>
