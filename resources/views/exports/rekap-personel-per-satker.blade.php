<table>
    <tr><th colspan="{{ 3 + count($metrics) * $selectedDepartments->count() }}">{{ $reportHeading }}</th></tr>
    <tr><td colspan="{{ 3 + count($metrics) * $selectedDepartments->count() }}">Definitif · {{ $period }}</td></tr>
</table>
@include('livewire.partials.rekap-per-satker-table')
