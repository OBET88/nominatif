<div>

        <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a>/<a href="/">{{ $headSlot }}</a></li>
                        {{-- <li class="breadcrumb-item active"><a href="javascript:void(0)">Home</a></li> --}}
                    </ol>
                </div>
            </div>
            <!-- row -->




                    <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">
                                {{-- <h4 class="card-title">Download</h4> --}}
                                {{-- <div class="basic-form">
                                    <form >
                                        <div class="form-row">
                                         
                                            <div class="form-group col-md-2">
                                                <label>Filters</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordFilter">
                                                    <option value="">All</option>
                                                    <option value="filled">Filled</option>
                                                    <option value="empty">Empty</option>
                                                </select>
                                                   
                                            </div>
                                        </div>

                                       
                                    </form>
                                </div> --}}
                                <button 
    wire:click="download" 
    class="btn btn-danger" 
    wire:loading.attr="disabled"
>
    <span wire:loading.remove wire:target="download">
        <i class="fa fa-file-pdf"></i> Download PDF {{ $headSlot}}
    </span>

    <span wire:loading wire:target="download">
        <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
    </span>
</button>

                            </div> 
                        </div>
            </div>
            {{-- end search --}}
    </div>

                    <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">{{ $headSlot }}</h4>
                                <div class="basic-form">
                                            <table>
    <thead>
        <tr>
            <th rowspan="2" style="text-align: center">NO</th>
            <th rowspan="2" style="text-align: center">PANGKAT</th>
            <th rowspan="2" style="text-align: center">DSP</th>
            <th colspan="2" style="text-align: center">TNI AD</th>
            <th rowspan="2" style="text-align: center">NYATA</th>
            <th rowspan="2" style="text-align: center">(+/-)</th>
            <th rowspan="2" style="text-align: center">KET</th>

            <th rowspan="2" style="text-align: center">DSP</th>
            <th colspan="2" style="text-align: center; background-color:rgb(40, 52, 104)">TNI AL</th>
            <th rowspan="2" style="text-align: center">NYATA</th>
            <th rowspan="2" style="text-align: center">(+/-)</th>
            <th rowspan="2" style="text-align: center">KET</th>

            <th rowspan="2" style="text-align: center">DSP</th>
            <th colspan="2" style="text-align: center ; background-color:rgb(62, 241, 241)">TNI AU</th>
            <th rowspan="2" style="text-align: center">NYATA</th>
            <th rowspan="2" style="text-align: center">(+/-)</th>
            <th rowspan="2" style="text-align: center">KET</th>
            <th rowspan="2" style="text-align: center">JUMLAH <br>NYATA</th>
        </tr>
        <tr>
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
            
            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>

            <th style="text-align: center">P</th>
            <th style="text-align: center">W</th>
        </tr>
    </thead>

   <tbody>
    @php $no = 1; @endphp

    {{-- Group by category --}}
    @foreach($rekapRanks->groupBy('category_id') as $categoryId => $ranks)
        {{-- Header kategori --}}
        {{-- <tr class="department-row">
            <td colspan="8">
                {{ $ranks->first()->category_name }}
            </td>
        </tr> --}}

      {{-- Data rank per kategori --}}
      @foreach($ranks as $rank) 
    <tr> 
        <td style="text-align: center">{{ $no++ }}</td> 
        <td>{{ $rank->name }}</td> 

        {{-- DSP kolom (rowspan gabung Lettu & Letda) --}}
        @if($rank->name == 'Lettu')
            @php $dspValue = 50; @endphp
            <td style="text-align: center" rowspan="2">{{ $dspValue }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}
        @else
            <td style="text-align: center">-</td>
        @endif

        {{-- P & W --}}
        <td style="text-align: center">{{ $rank->male1 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->female1 ?: '-' }}</td> 

        {{-- Hitung total = DSP - (male1 + female1) khusus untuk Lettu & Letda --}}
       

{{-- NYATA kolom --}}
@if($rank->name == 'Lettu')
    <td style="text-align: center" rowspan="2">{{ $rank->nyata1 }}</td>
@elseif($rank->name == 'Letda')
    {{-- kosong karena sudah digabung --}}
@else
    <td style="text-align: center">{{ $rank->nyata1 }}</td>
@endif

{{-- (+/-) kolom --}}
@if($rank->name == 'Lettu')
    <td style="text-align: center" rowspan="2">{{ $rank->plusminus1 }}</td>
@elseif($rank->name == 'Letda')
    {{-- kosong --}}
@else
    <td style="text-align: center">-</td>
@endif

        {{-- Kolom lainnya --}}
        
        <td style="text-align: center">-</td> 
        <td style="text-align: center">-</td> 
        <td style="text-align: center">{{ $rank->male2 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->female2 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->total2 ?: '' }}</td> 
        <td style="text-align: center">-</td> 
        <td style="text-align: center">-</td> 
        <td style="text-align: center">-</td> 
        <td style="text-align: center">{{ $rank->male3 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->female3 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->total3 ?: '' }}</td> 
        <td style="text-align: center">-</td> 
        <td style="text-align: center">-</td> 
        <td style="text-align: center">{{ $rank->totalall ?: '' }}</td>
    </tr> 
@endforeach



        {{-- Total per kategori --}}
        <tr style="font-weight: bold; background-color: #f0f0f0;">
            <td colspan="3">Jumlah {{ $ranks->first()->category_name }}</td>
            <td style="text-align: center">{{ $ranks->sum('male1') ?: '-'}}</td>
            <td style="text-align: center">{{ $ranks->sum('female1') ?: '-'}}</td>
            <td style="text-align: center">{{ $ranks->sum('total1') ?: '-'}}</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">-</td>

            <td style="text-align: center">-</td>
            <td style="text-align: center">{{ $ranks->sum('male2')?: '-' }}</td>
            <td style="text-align: center">{{ $ranks->sum('female2') ?: '-'}}</td>
            <td style="text-align: center">{{ $ranks->sum('total2') ?: '-'}}</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">-</td>

             <td style="text-align: center">-</td>
            <td style="text-align: center">{{ $ranks->sum('male3') ?: '-' }}</td>
            <td style="text-align: center">{{ $ranks->sum('female3') ?: '-' }}</td>
            <td style="text-align: center">{{ $ranks->sum('total3') ?: '-' }}</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">{{ $ranks->sum('totalall') ?: '-' }}</td>

        </tr>
    @endforeach


    <tr style="font-weight: bold; background-color: #f0f0f0;">
    <td colspan="2" style="text-align: center"><b>Total Keseluruhan</b></td>
    <td style="text-align: center">-</td>
    <td style="text-align: center">{{ $grandTotals->male1 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->female1 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->total1 ?: '-'}}</td>

    <td style="text-align: center">-</td>
    <td style="text-align: center">-</td>
    <td style="text-align: center">-</td>

    <td style="text-align: center">{{ $grandTotals->male2 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->female2 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->total2 ?: '-'}}</td>

    <td style="text-align: center">-</td>
    <td style="text-align: center">-</td>
    <td style="text-align: center">-</td>

    <td style="text-align: center">{{ $grandTotals->male3 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->female3 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->total3 ?: '-'}}</td>

    <td style="text-align: center"><b></b></td>
    <td style="text-align: center">-</td>
    <td style="text-align: center"><b>{{ $grandTotals->tall ?: '-'}}</td>
</tr>


    {{-- Total per kategori --}}
        {{-- <tr style="font-weight: bold; background-color: #f0f0f0;">
    <td colspan="20" style="text-align: right">Total Semua</td>
    <td style="text-align: center">{{ $grandTotals->totalmale }}</td> --}}
   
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