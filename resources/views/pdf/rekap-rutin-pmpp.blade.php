<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $reportTitle }}</title>
    <style>
        @page { margin: 11mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8pt; }
        h1 { font-size: 13pt; margin: 0; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #444; padding: 3px; text-align: center; }
        tr { page-break-inside: avoid; }
        .text-left { text-align: left; }
        .text-nowrap { white-space: nowrap; }
        .align-middle { vertical-align: middle; }
        .bg-light { background-color: #eee; }
        .table-warning { background-color: #fff3bf; }
        .table-danger { background-color: #f8d7da; }
        .table-success { background-color: #d4edda; }
    </style>
</head>
<body>
    <h1>Rekapitulasi Kekuatan Prajurit Satker PMPP TNI{{ $civilSections->isNotEmpty() ? " (Pangkat)" : "" }}</h1>
    <p>Dihitung: {{ $filterLabel }}</p>
    @include('livewire.partials.rekap-rutin-pmpp-table')
    <p>* Jumlah anak mengikuti data personel. Status penerima tunjangan belum tercatat.</p>
</body>
</html>
