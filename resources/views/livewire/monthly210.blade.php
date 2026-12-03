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
                                @include('livewire.partials.report-strength-filter')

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

                                <button wire:click="exportExcel" class="btn btn-success" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="exportExcel">
                                        <i class="bi bi-file-earmark-excel"></i> Export Excel
                                    </span>

                                    <span wire:loading wire:target="exportExcel">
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
            <th rowspan="3" style="text-align: center">GOLONGAN <br> RUANG</th>
            <th rowspan="3" style="text-align: center">DSP</th>
            <th colspan="3" style="text-align: center">NYATA</th>
            <th colspan="3" style="text-align: center">WARAKAWURI</th>
            <th colspan="3" style="text-align: center">TOTAL</th>
            <th rowspan="3" style="text-align: center">SUAMI</th>
            <th rowspan="3" style="text-align: center">ISTRI</th>
            <th rowspan="3" style="text-align: center">JUMLAH</th>
            <th rowspan="3" style="text-align: center">
                ANAK MENDAPAT <br> TUNJANGAN
            </th>
            <th rowspan="3" style="text-align: center">
                KET
            </th>
        </tr>
        <tr>
            <th rowspan="2" style="text-align: center">PRIA</th>
            <th rowspan="2" style="text-align: center">WANITA</th>
            <th rowspan="2" style="text-align: center">JUMLAH</th>
            <th rowspan="2" style="text-align: center">PRIA</th>
            <th rowspan="2" style="text-align: center">WANITA</th>
            <th rowspan="2" style="text-align: center">JUMLAH</th>
            <th rowspan="2" style="text-align: center">PRIA</th>
            <th rowspan="2" style="text-align: center">WANITA</th>
            <th rowspan="2" style="text-align: center">JUMLAH</th>
        </tr>
    </thead>

    <tbody>
        @php $no = 1; @endphp
        @forelse($rekapRanks as $rank)
        
            <tr>
                <td style="text-align: center">{{ $no++ }}</td>
                <td>{{ $rank->name }}</td>
                @include('livewire.partials.rekap-dsp-cell', ['row' => (array) $rank])
                <td style="text-align: center">{{ $rank->male}}</td>
                <td style="text-align: center">{{ $rank->female}}</td>
                <td style="text-align: center">{{ $rank->total_all}}</td>                
                <td style="text-align: center">{{ $rank->duda}}</td>
                <td style="text-align: center">{{ $rank->janda}}</td>
                <td style="text-align: center">{{ $rank->total_duda_janda}}</td>
                <td style="text-align: center">{{ $rank->total_male}}</td>
                <td style="text-align: center">{{ $rank->total_female}}</td>
                <td style="text-align: center">{{ $rank->total_all_fm}}</td>
                <td style="text-align: center">{{ $rank->suami}}</td>
                <td style="text-align: center">{{ $rank->istri}}</td>
                <td style="text-align: center">{{ $rank->total_suami_istri}}</td>
                
                
                <td style="text-align: center">{{ $rank->anak }}</td> 
                <td></td>
            </tr>
        @empty
            <tr>
                <td colspan="17" style="text-align: center">(Belum ada data rank)</td>
            </tr>
        @endforelse
        <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td colspan="2" style="text-align: center"><b>Total</b></td>
                <td style="text-align: center">{{ $totalKeseluruhan->dsp }}</td>
                
                <td style="text-align: center">{{ $totalKeseluruhan->male}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->female}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_all}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->duda}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->janda}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_duda_janda}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_male}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_female}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_all_fm}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->suami}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->istri}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_suami_istri}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->anak }}</td>
                <td></td>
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
