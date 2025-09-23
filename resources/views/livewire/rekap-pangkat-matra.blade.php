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
        </tr>
        <tr>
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
            <td style="text-align: center">-</td>
            <td style="text-align: center">{{ $rank->male1 ?? '-' }}</td>
            <td style="text-align: center">{{ $rank->female1 ?? '-' }}</td>
            <td style="text-align: center">{{ $rank->total1 ?? '-'}}</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">-</td>

            <td style="text-align: center">-</td>
            <td style="text-align: center">{{ $rank->male2 ?? '-' }}</td>
            <td style="text-align: center">{{ $rank->female2 ?? '-' }}</td>
            <td style="text-align: center">{{ $rank->total2 ?: '' }}</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">-</td>

            
        </tr>
        @endforeach

        {{-- Total per kategori --}}
        <tr style="font-weight: bold; background-color: #f0f0f0;">
            <td colspan="3">Jumlah {{ $ranks->first()->category_name }}</td>
            <td style="text-align: center">{{ $ranks->sum('male1') }}</td>
            <td style="text-align: center">{{ $ranks->sum('female1') }}</td>
            <td style="text-align: center">{{ $ranks->sum('total1') }}</td>
            <td style="text-align: center">-</td>
            <td style="text-align: center">-</td>
        </tr>
    @endforeach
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