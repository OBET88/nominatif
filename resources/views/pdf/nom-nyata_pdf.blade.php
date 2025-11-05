<div>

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

        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>  
</div>
