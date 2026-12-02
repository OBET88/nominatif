<table>
    <tr><th colspan="14">Rekapitulasi Kekuatan Prajurit Satker PMPP TNI{{ $civilSections->isNotEmpty() ? " (Pangkat)" : "" }}</th></tr>
    <tr><td colspan="14">Dihitung: {{ $filterLabel }}</td></tr>
</table>
@include('livewire.partials.rekap-rutin-pmpp-table')
<table>
    <tr><td colspan="14">* Jumlah anak mengikuti data personel. Status penerima tunjangan belum tercatat.</td></tr>
</table>
