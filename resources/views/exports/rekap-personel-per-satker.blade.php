<table>
    <tr><th colspan="{{ 3 + 7 * $selectedDepartments->count() }}">{{ $reportHeading }}</th></tr>
    <tr><td colspan="{{ 3 + 7 * $selectedDepartments->count() }}">Definitif · {{ $period }}</td></tr>
</table>
@include('livewire.partials.rekap-per-satker-table')
