<div>
           <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">{{ $headSlot }}</h4>
                                <p>Dihitung: {{ $filterLabel }}</p>
                                <div class="basic-form">
                                            <table>
    <thead>
        <tr>
            <th rowspan="3" style="text-align: center">NO</th>
            <th rowspan="3" style="text-align: center">GOLONGAN <br> RUANG</th>
            <th colspan="22" style="text-align: center">KATEGORI</th>
            <th colspan="2" rowspan="3" style="text-align: center">PNS TNI</th>
            <th rowspan="3" style="text-align: center">JUMLAH</th>
            <th rowspan="3" style="text-align: center">KET</th>
        </tr>
        <tr>
            <th colspan="8" style="text-align: center">AKTIF ORGANIK SATUAN</th>
            <th colspan="14" style="text-align: center">NON AKTIF ORGANIK SATUAN</th>
        </tr>
        <tr>
            <th colspan="2" style="text-align: center">PNS</th>
            <th colspan="2" style="text-align: center">CPNS</th>
            <th colspan="2" style="text-align: center">MILTIT</th>
            <th colspan="2" style="text-align: center">JUMLAH</th>
            <th colspan="2" style="text-align: center">BEBAS TUGAS</th>
            <th colspan="2" style="text-align: center">DIPEKERJAKAN</th>
            <th colspan="2" style="text-align: center">DIPERBANTUKAN</th>
            <th colspan="2" style="text-align: center">LF</th>
            <th colspan="2" style="text-align: center">SBG PJB NGR</th>
            <th colspan="2" style="text-align: center">SKORSING</th>
            <th colspan="2" style="text-align: center">JUMLAH</th>
        </tr>
        <tr>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            <th style="text-align: center"></th>
            <th style="text-align: center"></th>
        </tr>
    </thead>

    <tbody>
        @php $no = 1; @endphp
        @forelse($rekapRanks as $rank)
        
            <tr>
                <td style="text-align: center">{{ $no++ }}</td>
                <td>{{ $rank->name }}</td>
                
                <td style="text-align: center">{{ $rank->male4 }}</td>
                <td style="text-align: center">{{ $rank->female4 }}</td>
                <td style="text-align: center">{{ $rank->male5 }}</td>
                <td style="text-align: center">{{ $rank->female5 }}</td>        
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">{{ $rank->organicMale }}</td>
                <td style="text-align: center">{{ $rank->organicFemale }}</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">{{ $rank->bpMale }}</td>
                <td style="text-align: center">{{ $rank->bpFemale }}</td>
                <td style="text-align: center">{{ $rank->lfMale }}</td>
                <td style="text-align: center">{{ $rank->lfFemale }}</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">{{ $rank->nonOrganicMale }}</td>
                <td style="text-align: center">{{ $rank->nonOrganicFemale }}</td>
                <td style="text-align: center">{{ $rank->totalmale }}</td>
                <td style="text-align: center">{{ $rank->totalfemale }}</td>
                <td style="text-align: center">{{ $rank->alltotal }}</td>
                <td style="text-align: center"></td>
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align: center">(Belum ada data rank)</td>
            </tr>
        @endforelse
        <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td colspan="2" style="text-align: center"><b>Total</b></td>            
                <td style="text-align: center">{{ $grandTotals->male4}}</td>
                <td style="text-align: center">{{ $grandTotals->female4}}</td>
                <td style="text-align: center">{{ $grandTotals->male5}}</td>
                <td style="text-align: center">{{ $grandTotals->female5}}</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">{{ $grandTotals->organicMale }}</td>
                <td style="text-align: center">{{ $grandTotals->organicFemale }}</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">{{ $grandTotals->bpMale }}</td>
                <td style="text-align: center">{{ $grandTotals->bpFemale }}</td>
                <td style="text-align: center">{{ $grandTotals->lfMale }}</td>
                <td style="text-align: center">{{ $grandTotals->lfFemale }}</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">{{ $grandTotals->nonOrganicMale }}</td>
                <td style="text-align: center">{{ $grandTotals->nonOrganicFemale }}</td>
                <td style="text-align: center">{{ $grandTotals->totalmale }}</td>
                <td style="text-align: center">{{ $grandTotals->totalfemale }}</td>
                <td style="text-align: center">{{ $grandTotals->alltotal }}</td>
                <td style="text-align: center">-</td>
            </tr>
    </tbody>
</table>

                                </div>
                            </div> 
                        </div>
            </div>
    
            <!-- #/ container -->

 <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>  
</div>