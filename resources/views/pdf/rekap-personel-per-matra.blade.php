<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $reportTitle }}</title>
    <style>
        @page { margin: 11mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 7pt; }
        h1 { font-size: 13pt; margin: 0; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #444; padding: 2px; text-align: center; }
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
    <h1>{{ $heading }}</h1>
    <p>Definitif · {{ $period }}</p>
    <p>Dihitung: {{ $filterLabel }}</p>
    @include('livewire.partials.rekap-per-matra-table')
    <p>Angka pegawai sipil ditampilkan pada blok kolom pertama sesuai format rekap.</p>
</body>
</html>
