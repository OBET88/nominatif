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

                                 <button wire:click="exportExcel" class="btn btn-success" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="exportExcel">
                                        <i class="bi bi-file-earmark-excel"></i> Export Excel
                                    </span>

                                    <span wire:loading wire:target="exportExcel">
                                        <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
                                    </span>

                                        
                                    </button>

                                <details class="mt-3">
                                    <summary class="font-weight-bold"><i class="fa fa-qrcode" aria-hidden="true"></i> QR Unduh Nominatif Terisi</summary>
                                    <p class="small text-muted mt-2 mb-2">Pindai untuk mengunduh PDF atau Excel terbaru. Login dan izin Nominatif diperlukan.</p>
                                    <div id="nominatif-filled-qr" wire:ignore data-url="{{ route('nominatif.download-filled') }}"
                                         role="img" aria-label="QR unduh nominatif terisi"></div>
                                    <a class="d-inline-block mt-2" href="{{ route('nominatif.download-filled') }}">{{ route('nominatif.download-filled') }}</a>
                                </details>


                                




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
                                    <div class="text-center mb-4">
    <h3 style="font-weight: bold; margin-bottom: 4px;">DAFTAR NOMINATIF PERSONEL</h3>
    <h5 style="margin-bottom: 2px;">PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI</h5>
    <p style="font-size: 12px;">Dicetak pada: {{ now()->format('d F Y') }}</p>
</div>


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
                                                                    @forelse($department->position ?? [] as $position)
                                                                        <tr>
                                                                            <td style="text-align: center">{{$no++}}</td>
                                                                            <td style="text-align: center">{{ $loop->iteration }}</td>
                                                                            <td>{{ $position->name }}</td>
                                                                            <td>{{ $position->personel->name ?? '(Belum diisi personel)' }}</td>
                                                                            <td>{{ $position->personel->rank->name ?? '(error jabatan)' }} {{ $position->personel->korps ?? '(error korps)' }}</td>
                                                                            <td style="text-align: center">{{ $position->status ?? '(error status)' }}</td>
                                                                            <td style="text-align: center">{{ $position->personel->Branch->name ?? '(error Matra)' }} / {{$position->personel->rank->category->name ?? '(error kategori)'}}</td>
                                                                            <td>{{ $position->personel->nrp ?? '(error nrp)' }}</td>
                                                                            <td>{{ $position->personel->date_of_joining ?? '(error joining)' }}</td>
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
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>  
@pushOnce('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const target = document.getElementById('nominatif-filled-qr');
        if (target && window.QRCode) {
            new window.QRCode(target, { text: target.dataset.url, width: 180, height: 180 });
        }
    });
</script>
@endPushOnce
</div>
