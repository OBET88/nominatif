<table>
    <tr><th colspan="{{ min(12, 3 + count($metrics) * $selectedDepartments->count()) }}">{{ $reportHeading }}</th></tr>
    <tr><td colspan="{{ min(12, 3 + count($metrics) * $selectedDepartments->count()) }}">Definitif · {{ $period }}</td></tr>
    <tr><td colspan="{{ min(12, 3 + count($metrics) * $selectedDepartments->count()) }}">Dihitung: {{ $filterLabel }}</td></tr>
</table>
@include('livewire.partials.rekap-per-satker-table')
