<div>
            <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">{{ $headSlot }}</h4>
                                <p>Dihitung: {{ $filterLabel }}</p>
                                <div class="basic-form">
                                           {{-- looping per branch --}}
                                            {{-- looping per branch --}}
@foreach ($rekapBranches as $branchData)
    <h3>{{ $branchData['branch'] }}</h3>
    <table>
        <thead>
        <tr>
            <th rowspan="4" style="text-align: center">NO</th>
            <th rowspan="4" style="text-align: center">PANGKAT</th>
            <th colspan="11" style="text-align: center">KATEGORI</th>
            <th rowspan="3" colspan="3" style="text-align: center">JUMLAH BESAR</th>
            <th rowspan="4" style="text-align: center">KET</th>
       </tr>
        <tr>
            <th rowspan="2" colspan="3" style="text-align: center">AKTIF ORGANIK SATUAN</th>
            <th colspan="8" style="text-align: center">NON AKTIF ORGANIK SATUAN</th>
        </tr>
         <tr>
            <th colspan="2" style="text-align: center">LF</th>
            <th colspan="2" style="text-align: center">SKORSING</th>
            <th colspan="2" style="text-align: center">MPP</th>
            <th colspan="2" style="text-align: center">JUMLAH</th>
        </tr>
        <tr>
            <th style="text-align: center">PRIA</th>
            <th style="text-align: center">WANITA</th>
            <th style="text-align: center">JUMLAH</th>
            <th style="text-align: center">PRIA</th>
            <th style="text-align: center">WANITA</th>
            <th style="text-align: center">PRIA</th>
            <th style="text-align: center">WANITA</th>
            <th style="text-align: center">PRIA</th>
            <th style="text-align: center">WANITA</th>
            <th style="text-align: center">PRIA</th>
            <th style="text-align: center">WANITA</th>
            <th style="text-align: center">PRIA</th>
            <th style="text-align: center">WANITA</th>
            <th style="text-align: center">JUMLAH</th>
        </tr>
        </thead>
        <tbody>
            @foreach($branchData['rows'] as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->male }}</td>
                    <td>{{ $row->female }}</td>
                    <td>{{ $row->total }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $row->male }}</td>
                    <td>{{ $row->female }}</td>
                    <td>{{ $row->total }}</td>
                    <td></td>
                </tr>
            @endforeach

            {{-- total per branch --}}
            <tr class="fw-bold">
                <td colspan="2">Total {{ $branchData['branch'] }}</td>
                <td>{{ $branchData['total']->male }}</td>
                <td>{{ $branchData['total']->female }}</td>
                <td>{{ $branchData['total']->total }}</td>
                <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $branchData['total']->male }}</td>
                    <td>{{ $branchData['total']->female }}</td>
                    <td>{{ $branchData['total']->total }}</td>
                    <td></td>
            </tr>
        </tbody>
    </table>
@endforeach

{{-- grand total --}}
<table>
    <tr class="fw-bold table-primary">
        <td style="width: 26cm">GRAND TOTAL</td>
        <td style="width: 1.5cm">{{ $grandTotal->male }}</td>
        <td>{{ $grandTotal->female }}</td>
        <td>{{ $grandTotal->total_person }}</td>
        <td style="width: 30px"></td>
        
    </tr>
</table>


                                           {{-- looping per branch --}}



                                </div>
                            </div> 
                        </div>
            </div>
    
            <!-- #/ container -->

<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        margin: 10px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 20px;
    }

    th, td {
        border: 1px solid #000;
        padding: 4px;
    }

    th {
        background-color: #f0f0f0;
        text-align: center;
    }

    /* Ini yang bikin tiap kategori ke halaman baru */
    .page-break {
        page-break-after: always;
    }

    .page-break:last-child {
        page-break-after: auto;
    }
</style> 
</div>
