<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $reportTitle }}</title>
    <style>
        @page { margin: 9mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8pt; }
        h1 { font-size: 12pt; margin: 0; }
        p { margin: 4px 0 8px; }
        table { border-collapse: separate; border-spacing: 0; width: 100%; border-top: 1px solid #555; border-left: 1px solid #555; }
        th, td { border-right: 1px solid #555; border-bottom: 1px solid #555; padding: 2px; text-align: center; }
        .text-left { text-align: left; }
        .align-middle { vertical-align: middle; }
        .bg-light { background: #efefef; }
        .table-warning { background: #fff3bf; font-weight: bold; }
        .table-success { background: #d4edda; font-weight: bold; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    @foreach ($departmentPages as $pageDepartments)
        <h1>{{ $reportHeading }}</h1>
        <p>Definitif · {{ $period }} · Kelompok satker {{ $loop->iteration }} dari {{ $loop->count }}</p>
        <p>Dihitung: {{ $filterLabel }}</p>
        @include('livewire.partials.rekap-per-satker-table', ['selectedDepartments' => $pageDepartments])
        @unless ($loop->last)
            <div class="page-break"></div>
        @endunless
    @endforeach
</body>
</html>
