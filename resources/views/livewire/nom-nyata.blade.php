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
                                                <label>NRP/NIP</label>
                                                <input type="text" class="form-control" placeholder="NRP/NIP" wire:model.live.debounce.500ms="keywordNrp">
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Name</label>
                                                <input type="text" class="form-control" placeholder="Name" wire:model.live.debounce.500ms="keywordName">
                                            </div>
                                             <div class="form-group col-md-2">
                                                <label>Religion</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordReligion">
                                                    <option value="">Select Religion</option>
                                                    @foreach ($religions as $religion)
                                                        <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Rank</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordRankId">
                                                    <option value="">Select Ranks</option>
                                                    @foreach ($ranks as $rank)
                                                        <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>BRANCH</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordBranchId">
                                                    <option value="">Select Branch</option>
                                                    @foreach ($branches as $branch)
                                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('keywordBranchId')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror 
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
                                <h4 class="card-title">Nominatif View</h4>
                                <div class="basic-form">
                                            <table>
                                                <!-- Header Kolom -->
                                                <tr>
                                                    <th style="text-align: center" colspan="2">Nomor</th>
                                                    <th rowspan="2" style="text-align: center">Jabatan</th>
                                                    <th rowspan="2" style="text-align: center">Nama</th>
                                                    <th rowspan="2" style="text-align: center">Pangkat</th>
                                                    <th rowspan="2" style="text-align: center">M/P</th>
                                                    <th rowspan="2" style="text-align: center">Matra</th>
                                                    <th rowspan="2" style="text-align: center">NRP/NIP</th>
                                                    <th rowspan="2" style="text-align: center">Masuk</th>
                                                </tr>
                                                <tr>
                                                    <th style="text-align: center">Urut</th>
                                                    <th style="text-align: center">Bag</th>
                                                    
                                                    
                                                </tr>
                                                @php
                                                    $no = 1;  // Inisialisasi nomor urut sebelum looping
                                                    $nou = 1;  
                                                    $no2 = 1;  
                                                @endphp
                                                @forelse($departments as $department)
                                                    
                                                    
                                                        <!-- Menampilkan Kode Department hanya jika ada -->
                                                        @if($department->alias1)
                                                            <tr class="department-row">
                                                                <td></td>
                                                                <td style="text-align: center">{{App\Helpers\NumberHelper::toRoman($nou++)}}</td>
                                                                <td colspan="7">{{ $department->alias1 }}</td>
                                                            </tr>
                                                        @endif

                                                        <!-- Judul Department -->
                                                        @if($department->alias2)
                                                        <tr class="department-row">
                                                            <td></td>
                                                            <td style="text-align: center">{{ App\Helpers\NumberHelper::toAlphabet($no2++)}}</td>
                                                            <td colspan="7">{{ $department->alias2 }}</td>
                                                        </tr>
                                                        @endif

                                                        <!-- Menampilkan Alias 3 jika ada -->
                                                        @if($department->alias3)
                                                            <tr class="department-row">
                                                                <td></td>
                                                                <td></td>
                                                                <td colspan="7">{{ $department->alias3 }}</td>
                                                            </tr>
                                                        @endif



                                                                    <!-- Isi: posisi & personel -->
                                                                    @forelse($department->personels_actual  as $department) <!---(nama model->nama relasi di model department)-->
                                                                        <tr>
                                                                            <td style="text-align: center">{{$no++}}</td>
                                                                            <td style="text-align: center">{{ $loop->iteration }}</td>
                                                                            <td>{{ $department->position->name }}</td>
                                                                            <td>{{ $department->name ?? '(Belum diisi personel)' }}</td>
                                                                            <td>{{ $department->rank->name ?? '(error jabatan)' }} {{ $department->korps ?? '(error korps)' }}</td>
                                                                            <td style="text-align: center">{{ $department->position->status ?? '(error status)' }}</td>
                                                                            <td style="text-align: center">{{ $department->Branch->name ?? '(error Matra)' }} / {{$department->rank->category->name ?? '(error kategori)'}}</td>
                                                                            <td>{{ $department->nrp ?? '(error nrp)' }}</td>
                                                                            <td>{{ $department->date_of_joining ?? '(error joining)' }}</td>
                                                                        </tr>
                                                                        
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="9">(Belum diisi jabatan)</td>
                                                                        </tr>
                                                                    @endforelse
                                                                    <tr>
                                                                            <td colspan="9"></td>
                                                                     </tr>
                                                
                                                @empty
                                                    <p>(Belum ada department)</p>
                                                @endforelse
                                            </table>
                                </div>
                            </div> 
                        </div>
            </div>
    
            <!-- #/ container -->

 <style>

     @font-face {
        font-family: 'Roboto';
        src: url('{{ public_path('fonts/Roboto-Regular.ttf') }}') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

        body { font-family: Roboto, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>  
</div>
