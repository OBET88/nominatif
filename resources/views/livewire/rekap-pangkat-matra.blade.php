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
            <th rowspan="2" style="text-align: center">NO</th>
            <th rowspan="2" style="text-align: center">PANGKAT</th>
            <th rowspan="2" style="text-align: center">DSP</th>
            <th colspan="2" style="text-align: center">TNI AD</th>
            <th rowspan="2" style="text-align: center">NYATA</th>
            <th rowspan="2" style="text-align: center">(+/-)</th>
            <th rowspan="2" style="text-align: center">KET</th>

            <th rowspan="2" style="text-align: center">DSP</th>
            <th colspan="2" style="text-align: center; background-color:rgb(133, 196, 204)">TNI AL</th>
            <th rowspan="2" style="text-align: center">NYATA</th>
            <th rowspan="2" style="text-align: center">(+/-)</th>
            <th rowspan="2" style="text-align: center">KET</th>

            <th rowspan="2" style="text-align: center">DSP</th>
            <th colspan="2" style="text-align: center ; background-color:rgb(0, 247, 247)">TNI AU</th>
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

        {{------------------------------------------------- Kolom AD -----------------------------------}}
        {{-- DSP kolom (rowspan gabung Lettu & Letda) --}}
        @if($rank->name == 'Lettu')
            @php $dspValue1 = $rank->dsp_ad; @endphp
            <td style="text-align: center" rowspan="2">{{ $dspValue1 }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung Serma & Peltu) --}}
        @elseif($rank->name == 'Peltu')
            @php $dspValue2 = $rank->dsp_ad; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue2 }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung serda & serka) --}}
        @elseif($rank->name == 'Serka')
            @php $dspValue3 = $rank->dsp_ad; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue3 }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung kopda & kopka) --}}
        @elseif($rank->name == 'Kopka')
            @php $dspValue4 = $rank->dsp_ad; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue4 }}</td>
        @elseif($rank->name == 'Koptu' || $rank->name == 'Kopda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung Prada & praka) --}}
        @elseif($rank->name == 'Praka')
            @php $dspValue5 = $rank->dsp_ad; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue5 }}</td>
        @elseif($rank->name == 'Pratu' || $rank->name == 'Prada')
            {{-- kosong karena sudah digabung --}}


             {{-- DSP kolom (rowspan gabung iiid dan iiic) --}}
        @elseif($rank->name == 'III/d')
            @php $dspValuepns1 = $rank->group_dsp_pns; @endphp
            <td style="text-align: center" rowspan="2">{{ $dspValuepns1 }}</td>
        @elseif($rank->name == 'III/c')
            {{-- kosong karena sudah digabung --}}

             {{-- DSP kolom (rowspan gabung iid dan iic) --}}
        @elseif($rank->name == 'II/d')
            @php $dspValuepns2 = $rank->group_dsp_pns; @endphp
            <td style="text-align: center" rowspan="2">{{ $dspValuepns2 }}</td>
        @elseif($rank->name == 'II/c')
            {{-- kosong karena sudah digabung --}}

        @else
            <td style="text-align: center">{{ $rank->dsp_ad }}</td>
        @endif

        {{-- P & W --}}
        <td style="text-align: center">{{ $rank->male1 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->female1 ?: '-' }}</td> 

        {{-- Hitung total = DSP - (male1 + female1) khusus untuk Lettu & Letda --}}
       

        
        {{-- NYATA kolom --}}
        @if($rank->name == 'Lettu')
            <td style="text-align: center" rowspan="2">{{ $rank->nyata1letnan ?? '-' }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}


        @elseif($rank->name == 'Peltu')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata1peltuserma ?? '-' }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
             {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Serka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata1serdaserka ?? '-' }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
             {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Kopka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata1kopdakopka ?? '-' }}</td>
        @elseif($rank->name == 'Koptu' || $rank->name == 'Kopda')
             {{-- kosong karena sudah digabung --}}
             

        @elseif($rank->name == 'Praka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata1pradapraka ?? '-' }}</td>
        @elseif($rank->name == 'Pratu' || $rank->name == 'Prada')
             {{-- kosong karena sudah digabung --}}

         @elseif($rank->name == 'III/d')
            <td style="text-align: center" rowspan="2">{{ $rank->nyata1pns ?? '-' }}</td>
        @elseif($rank->name == 'III/c' )
             {{-- kosong karena sudah digabung --}}

         @elseif($rank->name == 'II/d')
            <td style="text-align: center" rowspan="2">{{ $rank->nyata2pns ?? '-' }}</td>
        @elseif($rank->name == 'II/c' )
             {{-- kosong karena sudah digabung --}}

        @else
            <td style="text-align: center">{{ $rank->nyata1 ?? '-' }}</td>
        @endif



        {{------------------------------- (+/-) kolom -------------------------------------------}}
        @if($rank->name == 'Lettu')
            <td style="text-align: center" rowspan="2">{{ $rank->plusminus1letnan ?? '-' }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}
        
        @elseif($rank->name == 'Peltu')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus1peltuserma ?? '-' }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Serka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus1serdaserka ?? '-' }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Kopka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus1kopdakopka ?? '-' }}</td>
        @elseif($rank->name == 'Kopda' || $rank->name == 'Koptu')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Praka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus1pradapraka ?? '-' }}</td>
        @elseif($rank->name == 'Prada' || $rank->name == 'Pratu')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'III/d')
            <td style="text-align: center" rowspan="2">{{ $rank->plusminus1pns ?? '-' }}</td>
        @elseif($rank->name == 'III/c')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'II/d')
            <td style="text-align: center" rowspan="2">{{ $rank->plusminus2pns ?? '-' }}</td>
        @elseif($rank->name == 'II/c')
            {{-- kosong karena sudah digabung --}}


        @else
            <td style="text-align: center">{{ $rank->plusminus1 ?? '-' }}</td>
        @endif



        {{-- Kolom lainnya --}}
        
        <td style="text-align: center"></td> 





        
        {{------------------------------------------------- Kolom TNI AL -----------------------------------}}
        {{-- DSP kolom --}}
         {{-- DSP kolom (rowspan gabung Lettu & Letda) --}}
        @if($rank->name == 'Lettu')
            @php $dspValue1al = $rank->dsp_al; @endphp
            <td style="text-align: center" rowspan="2">{{ $dspValue1al }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung Serma & Peltu) --}}
        @elseif($rank->name == 'Peltu')
            @php $dspValue2al = $rank->dsp_al; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue2al }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung serda & serka) --}}
        @elseif($rank->name == 'Serka')
            @php $dspValue3al = $rank->dsp_al; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue3al }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung kopda & kopka) --}}
        @elseif($rank->name == 'Kopka')
            @php $dspValue4al = $rank->dsp_al; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue4al }}</td>
        @elseif($rank->name == 'Koptu' || $rank->name == 'Kopda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung Prada & praka) --}}
        @elseif($rank->name == 'Praka')
            @php $dspValue5al = $rank->dsp_al; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue5al }}</td>
        @elseif($rank->name == 'Pratu' || $rank->name == 'Prada')
            {{-- kosong karena sudah digabung --}}


        @else
            <td style="text-align: center">{{ $rank->dsp_al }}</td>
        @endif

        {{-- P & W --}}
        <td style="text-align: center">{{ $rank->male2 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->female2 ?: '-' }}</td> 

        {{-- Hitung total = DSP - (male1 + female1) khusus untuk Lettu & Letda --}}
       

        
        {{-- NYATA kolom --}}
        @if($rank->name == 'Lettu')
            <td style="text-align: center" rowspan="2">{{ $rank->nyata2letnan ?? '-' }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}


        @elseif($rank->name == 'Peltu')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata2peltuserma ?? '-' }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
             {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Serka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata2serdaserka ?? '-' }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
             {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Kopka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata2kopdakopka ?? '-' }}</td>
        @elseif($rank->name == 'Koptu' || $rank->name == 'Kopda')
             {{-- kosong karena sudah digabung --}}
             

        @elseif($rank->name == 'Praka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata2pradapraka ?? '-' }}</td>
        @elseif($rank->name == 'Pratu' || $rank->name == 'Prada')
             {{-- kosong karena sudah digabung --}}

        @else
            <td style="text-align: center">{{ $rank->nyata2 ?? '-' }}</td>
        @endif



        {{------------------------------- (+/-) kolom -------------------------------------------}}
        @if($rank->name == 'Lettu')
            <td style="text-align: center" rowspan="2">{{ $rank->plusminus2letnan ?? '-' }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}
        
        @elseif($rank->name == 'Peltu')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus2peltuserma ?? '-' }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Serka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus2serdaserka ?? '-' }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Kopka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus2kopdakopka ?? '-' }}</td>
        @elseif($rank->name == 'Kopda' || $rank->name == 'Koptu')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Praka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus2pradapraka ?? '-' }}</td>
        @elseif($rank->name == 'Prada' || $rank->name == 'Pratu')
            {{-- kosong karena sudah digabung --}}


        @else
            <td style="text-align: center">{{ $rank->plusminus2 ?? '-' }}</td>
        @endif



        {{-- Kolom lainnya --}}
        
        <td style="text-align: center"></td> 

 

        {{------------------------------------------------- Kolom TNI AU -----------------------------------}}
        {{-- DSP kolom --}}
         {{-- DSP kolom (rowspan gabung Lettu & Letda) --}}
        @if($rank->name == 'Lettu')
            @php $dspValue1au = $rank->dsp_au; @endphp
            <td style="text-align: center" rowspan="2">{{ $dspValue1au }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung Serma & Peltu) --}}
        @elseif($rank->name == 'Peltu')
            @php $dspValue2au = $rank->dsp_au; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue2au }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung serda & serka) --}}
        @elseif($rank->name == 'Serka')
            @php $dspValue3au = $rank->dsp_au; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue3au }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung kopda & kopka) --}}
        @elseif($rank->name == 'Kopka')
            @php $dspValue4au = $rank->dsp_au; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue4au }}</td>
        @elseif($rank->name == 'Koptu' || $rank->name == 'Kopda')
            {{-- kosong karena sudah digabung --}}

        {{-- DSP kolom (rowspan gabung Prada & praka) --}}
        @elseif($rank->name == 'Praka')
            @php $dspValue5au = $rank->dsp_au; @endphp
            <td style="text-align: center" rowspan="3">{{ $dspValue5au }}</td>
        @elseif($rank->name == 'Pratu' || $rank->name == 'Prada')
            {{-- kosong karena sudah digabung --}}


        @else
            <td style="text-align: center">{{ $rank->dsp_au }}</td>
        @endif

        {{-- P & W --}}
        <td style="text-align: center">{{ $rank->male3 ?: '-' }}</td> 
        <td style="text-align: center">{{ $rank->female3 ?: '-' }}</td> 

        {{-- Hitung total = DSP - (male1 + female1) khusus untuk Lettu & Letda --}}
       

        
        {{-- NYATA kolom --}}
        @if($rank->name == 'Lettu')
            <td style="text-align: center" rowspan="2">{{ $rank->nyata3letnan ?? '-' }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}


        @elseif($rank->name == 'Peltu')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata3peltuserma ?? '-' }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
             {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Serka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata3serdaserka ?? '-' }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
             {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Kopka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata3kopdakopka ?? '-' }}</td>
        @elseif($rank->name == 'Koptu' || $rank->name == 'Kopda')
             {{-- kosong karena sudah digabung --}}
             

        @elseif($rank->name == 'Praka')
            <td style="text-align: center" rowspan="3">{{ $rank->nyata3pradapraka ?? '-' }}</td>
        @elseif($rank->name == 'Pratu' || $rank->name == 'Prada')
             {{-- kosong karena sudah digabung --}}

        @else
            <td style="text-align: center">{{ $rank->nyata3 ?? '-' }}</td>
        @endif



        {{------------------------------- (+/-) kolom -------------------------------------------}}
        @if($rank->name == 'Lettu')
            <td style="text-align: center" rowspan="2">{{ $rank->plusminus3letnan ?? '-' }}</td>
        @elseif($rank->name == 'Letda')
            {{-- kosong karena sudah digabung --}}
        
        @elseif($rank->name == 'Peltu')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus3peltuserma ?? '-' }}</td>
        @elseif($rank->name == 'Pelda' || $rank->name == 'Serma')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Serka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus3serdaserka ?? '-' }}</td>
        @elseif($rank->name == 'Sertu' || $rank->name == 'Serda')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Kopka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus3kopdakopka ?? '-' }}</td>
        @elseif($rank->name == 'Kopda' || $rank->name == 'Koptu')
            {{-- kosong karena sudah digabung --}}

        @elseif($rank->name == 'Praka')
            <td style="text-align: center" rowspan="3">{{ $rank->plusminus3pradapraka ?? '-' }}</td>
        @elseif($rank->name == 'Prada' || $rank->name == 'Pratu')
            {{-- kosong karena sudah digabung --}}


        @else
            <td style="text-align: center">{{ $rank->plusminus3 ?? '-' }}</td>
        @endif



        {{-- Kolom lainnya --}}
        
        <td style="text-align: center"></td> 

        {{----------------- NYATA JUMLAH ---------------------}}
        <td style="text-align: center">{{ $rank->totalper ?? '-' }}</td>
    </tr> 
@endforeach



        {{-- Total per kategori --}}
        <tr style="font-weight: bold; background-color: #f0f0f0;">
            <td colspan="2">Jumlah {{ $ranks->first()->category_name }}</td>
            <td style="text-align: center">{{ $ranks->sum('dsp_ad') ?: '-'}}</td>
            <td style="text-align: center">{{ $ranks->sum('male1') ?: '-'}}</td>
            <td style="text-align: center">{{ $ranks->sum('female1') ?? 0}}</td>
            <td style="text-align: center">{{ $ranks->sum('nyata1') ?? 0}}</td>
            <td style="text-align: center">{{ $ranks->sum('plusminus1') ?? 0}}</td>
            <td style="text-align: center"></td>

            <td style="text-align: center">{{ $ranks->sum('dsp_al') ?? 0}}</td>
            <td style="text-align: center">{{ $ranks->sum('male2')?? 0 }}</td>
            <td style="text-align: center">{{ $ranks->sum('female2') ?? 0}}</td>
            <td style="text-align: center">{{ $ranks->sum('nyata2') ?? 0}}</td>
            <td style="text-align: center">{{ $ranks->sum('plusminus2') ?? 0}}</td>
            <td style="text-align: center"></td>

             <td style="text-align: center">{{ $ranks->sum('dsp_au') ?? 0}}</td>
            <td style="text-align: center">{{ $ranks->sum('male3') ?? 0 }}</td>
            <td style="text-align: center">{{ $ranks->sum('female3') ?? 0 }}</td>
            <td style="text-align: center">{{ $ranks->sum('nyata3') ?? 0 }}</td>
            <td style="text-align: center">{{ $ranks->sum('plusminus3') ?? 0}}</td>
            <td style="text-align: center"></td>
            <td style="text-align: center">{{ ($ranks->sum('nyata1') ?? 0) + ($ranks->sum('nyata2') ?? 0) + ($ranks->sum('nyata3') ?? 0) }}</td>

        </tr>
    @endforeach


    <tr style="font-weight: bold; background-color: #b6a0f1;">
    <td colspan="2" style="text-align: center"><b>Total Keseluruhan</b></td>
    <td style="text-align: center">{{ $grandTotals->dsp_ad ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->male1 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->female1 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->nyata1 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->plusminus1 ?: '-'}}</td>
    <td style="text-align: center"></td>

    <td style="text-align: center">{{ $grandTotals->dsp_al ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->male2 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->female2 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->nyata2 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->plusminus2 ?: '-'}}</td>
    <td style="text-align: center">-</td>

    <td style="text-align: center">{{ $grandTotals->dsp_au ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->male3 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->female3 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->nyata3 ?: '-'}}</td>
    <td style="text-align: center">{{ $grandTotals->plusminus3 ?: '-'}}</td>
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