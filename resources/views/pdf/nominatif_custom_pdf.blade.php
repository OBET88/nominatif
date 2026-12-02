<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Nominatif Personel (Custom)</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 12px; }
        .header h2, .header h4 { margin: 2px 0; }
        .header p { margin: 2px 0; font-size: 10px; color: #555; }
        table { border-collapse: separate; border-spacing: 0; border-top: 1px solid #000; border-left: 1px solid #000; width: 100%; margin-bottom: 20px; }
        th, td { border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 5px; text-align: left; }
        th { background: #f0f0f0; text-align: center; }
        .text-center { text-align: center; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR NOMINATIF PERSONEL (CUSTOM)</h2>
        <h4>PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI</h4>
        <p>Dicetak pada: {{ now()->format('d F Y') }}</p>
    </div>

    @php
        $extraCount = count($selectedColumns);
        $totalCols = 8 + $extraCount;
        $deptColspan = 6 + $extraCount;
        $no = 1;
        $nou = 1;
        $no2 = 1;
    @endphp

    <table>
        <thead>
            <tr>
                <th colspan="2">Nomor</th>
                <th rowspan="2">Jabatan</th>
                <th rowspan="2">Nama</th>
                <th rowspan="2">Pangkat</th>
                <th rowspan="2">M/P</th>
                <th rowspan="2">Matra</th>
                <th rowspan="2">NRP/NIP</th>
                @foreach ($selectedColumns as $colKey)
                    <th rowspan="2">{{ $columnOptions[$colKey] ?? $colKey }}</th>
                @endforeach
            </tr>
            <tr>
                <th>Urut</th>
                <th>Bag</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departments as $department)
                @if ($department->alias1)
                    <tr class="department-row">
                        <td></td>
                        <td class="text-center">{{ App\Helpers\NumberHelper::toRoman($nou++) }}</td>
                        <td colspan="{{ $deptColspan }}">{{ $department->alias1 }}</td>
                    </tr>
                @endif

                @if ($department->alias2)
                    <tr class="department-row">
                        <td></td>
                        <td class="text-center">{{ App\Helpers\NumberHelper::toAlphabet($no2++) }}</td>
                        <td colspan="{{ $deptColspan }}">{{ $department->alias2 }}</td>
                    </tr>
                @endif

                @if ($department->alias3)
                    <tr class="department-row">
                        <td></td>
                        <td></td>
                        <td colspan="{{ $deptColspan }}">{{ $department->alias3 }}</td>
                    </tr>
                @endif

                @forelse ($department->position ?? [] as $position)
                    @php $p = $position->personel; @endphp
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $position->name }}</td>
                        <td>{{ $p->name ?? '(Belum diisi personel)' }}</td>
                        <td>{{ trim(($p?->rank?->name ?? '-') . ' ' . ($p?->korps ?? '')) }}</td>
                        <td class="text-center">{{ $position->status ?? '-' }}</td>
                        <td class="text-center">
                            {{ $p?->branch?->name ?? '-' }}{{ $p?->rank?->category?->name ? ' / ' . $p->rank->category->name : '' }}
                        </td>
                        <td>{{ $p->nrp ?? '-' }}</td>
                        @foreach ($selectedColumns as $colKey)
                            <td>{{ \App\Livewire\NominatifCustom::formatColumnValue($p, $colKey) }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $totalCols }}" class="text-center">(Belum diisi jabatan)</td>
                    </tr>
                @endforelse
                <tr>
                    <td colspan="{{ $totalCols }}"></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $totalCols }}" class="text-center">(Belum ada department)</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
