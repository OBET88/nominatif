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
                                <h4 class="card-title">Search Form</h4>
                                <div class="basic-form">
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
                                </div>
                                <button 
    wire:click="download" 
    class="btn btn-danger" 
    wire:loading.attr="disabled"
>
    <span wire:loading.remove wire:target="download">
        <i class="fa fa-file-pdf"></i> Download PDF Nominatif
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
            <th rowspan="3" style="text-align: center">NO</th>
            <th rowspan="3" style="text-align: center">PANGKAT</th>
            <th rowspan="3" style="text-align: center">DSP</th>
            <th colspan="3" style="text-align: center">NYATA</th>
            <th colspan="3" style="text-align: center">WARAKAWURI</th>
            <th rowspan="3" style="text-align: center">ISTRI</th>
            <th rowspan="3" style="text-align: center">JUMLAH</th>
            <th rowspan="3" style="text-align: center">
                ANAK MENDAPAT <br> TUNJANGAN
            </th>
        </tr>
        <tr>
            <th rowspan="2" style="text-align: center">PRIA</th>
            <th rowspan="2" style="text-align: center">WANITA</th>
            <th rowspan="2" style="text-align: center">JUMLAH</th>
            <th rowspan="2" style="text-align: center">JANDA</th>
            <th rowspan="2" style="text-align: center">DUDA</th>
            <th rowspan="2" style="text-align: center">JUMLAH</th>
        </tr>
    </thead>

    <tbody>
        @php $no = 1; @endphp
        @forelse($rekapRanks as $rank)
        
            <tr>
                <td style="text-align: center">{{ $no++ }}</td>
                <td>{{ $rank->name }}</td>
                <td style="text-align: center">{{ $rank->total ?? '-'}}  </td>
                <td style="text-align: center">{{ $rank->male}}</td>
                <td style="text-align: center">{{ $rank->female}}</td>
                <td style="text-align: center">{{ $rank->total}}</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
                <td style="text-align: center">-</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align: center">(Belum ada data rank)</td>
            </tr>
        @endforelse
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
