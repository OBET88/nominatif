<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Nominatif</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Rekap Nominatif</h2>
    <table>
            <!-- Header Kolom -->
            <tr>
                <th>Urut</th>
                <th>Bag</th>
                <th>Jabatan</th>
                <th>Nama</th>
                <th>Pangkat</th>
                <th>M/P</th>
                <th>Matra</th>
                <th>NRP/NIP</th>
                <th>Masuk</th>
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
                                <td>{{ $position->personels->name ?? '(Belum ada personel)' }}</td>
                                <td>{{ $position->personels->rank->name ?? '(error jabatan)' }}</td>
                                <td>{{ $position->status ?? '(error status)' }}</td>
                                <td></td>
                                <td>{{ $position->personels->nrp ?? '(error nrp)' }}</td>
                                <td>{{ $position->personels->date_of_joining ?? '(error joining)' }}</td>
                            </tr>
                            <tr>
                                <td colspan="9"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">(Belum ada posisi)</td>
                            </tr>
                        @endforelse
       
    @empty
        <p>(Belum ada department)</p>
    @endforelse
 </table>
</body>
</html>
