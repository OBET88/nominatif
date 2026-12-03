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
                                {{-- <h4 class="card-title">Search Form</h4>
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
                                </div> --}}
                                @include('livewire.partials.report-strength-filter')

                                <button 
                                    wire:click="download" 
                                    class="btn btn-danger" 
                                    wire:loading.attr="disabled"
                                >
                                    <span wire:loading.remove wire:target="download">
                                        <i class="fa fa-file-pdf"></i> Download PDF form {{ $headSlot}}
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
                    <td>{{ $row->organicMale }}</td>
                    <td>{{ $row->organicFemale }}</td>
                    <td>{{ $row->organicTotal }}</td>
                    <td>{{ $row->lfMale }}</td>
                    <td>{{ $row->lfFemale }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $row->nonOrganicMale }}</td>
                    <td>{{ $row->nonOrganicFemale }}</td>
                    <td>{{ $row->male }}</td>
                    <td>{{ $row->female }}</td>
                    <td>{{ $row->total }}</td>
                    <td></td>
                </tr>
            @endforeach

            {{-- total per branch --}}
            <tr class="fw-bold">
                <td colspan="2">Total {{ $branchData['branch'] }}</td>
                <td>{{ $branchData['total']->organicMale }}</td>
                <td>{{ $branchData['total']->organicFemale }}</td>
                <td>{{ $branchData['total']->organicTotal }}</td>
                <td>{{ $branchData['total']->lfMale }}</td>
                    <td>{{ $branchData['total']->lfFemale }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $branchData['total']->nonOrganicMale }}</td>
                    <td>{{ $branchData['total']->nonOrganicFemale }}</td>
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
        <td colspan="2">GRAND TOTAL</td>
        <td>{{ $grandTotal->organicMale }}</td>
        <td>{{ $grandTotal->organicFemale }}</td>
        <td>{{ $grandTotal->organicTotal }}</td>
        <td>{{ $grandTotal->lfMale }}</td>
        <td>{{ $grandTotal->lfFemale }}</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>{{ $grandTotal->nonOrganicMale }}</td>
        <td>{{ $grandTotal->nonOrganicFemale }}</td>
        <td>{{ $grandTotal->male }}</td>
        <td>{{ $grandTotal->female }}</td>
        <td>{{ $grandTotal->total_person }}</td>
        <td></td>
    </tr>
</table>


                                           {{-- looping per branch --}}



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
