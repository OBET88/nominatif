<div>
    <!-- Breadcrumb -->
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/">Dashboard</a> /
                    <a href="/">{{ $headSlot }}</a>
                </li>
            </ol>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Tombol Download -->
    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <button 
                        wire:click="download" 
                        class="btn btn-danger" 
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="download">
                            <i class="fa fa-file-pdf"></i> Download PDF {{ $headSlot }}
                        </span>
                        <span wire:loading wire:target="download">
                            <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
                        </span>
                    </button>
                </div> 
            </div>
        </div>
    </div>
    <!-- End Tombol Download -->

    <!-- Tabel Rekap -->
    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{ $headSlot }}</h4>
                    <div class="basic-form">
                        <table>
                            <thead>
                                <tr>
                                    <th rowspan="2" class="text-center">NO</th>
                                    <th rowspan="2" class="text-center">KATEGORI</th>
                                    @foreach($ranks as $rank)
                                        <th colspan="2" class="text-center">{{ $rank->name }}</th>
                                    @endforeach
                                    <th rowspan="2" class="text-center">JUMLAH</th>
                                    <th rowspan="2" class="text-center">KET</th>
                                </tr>
                                <tr>
                                    @foreach($ranks as $rank)
                                        <th class="text-center">L</th>
                                        <th class="text-center">P</th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @php 
                                    $grandMale = [];
                                    $grandFemale = [];
                                    $grandTotal = 0;
                                    $no = 1; 
                                @endphp

                                @forelse($branch as $branch)
                                    <tr>
                                        <td class="text-center">{{ $no++ }}</td>
                                        <td>{{ $branch->name }}</td>

                                        @php $totalBranch = 0; @endphp

                                        @foreach($ranks as $rank)
                                            @php
                                                $male = $rekap->where('branch_id', $branch->id)
                                                              ->where('rank_id', $rank->id)
                                                              ->where('gender_id', 1)
                                                              ->first()->total ?? 0;

                                                $female = $rekap->where('branch_id', $branch->id)
                                                                ->where('rank_id', $rank->id)
                                                                ->where('gender_id', 2)
                                                                ->first()->total ?? 0;

                                                $total = $male + $female;
                                                $totalBranch += $total;

                                                // simpan untuk grand total
                                                $grandMale[$rank->id] = ($grandMale[$rank->id] ?? 0) + $male;
                                                $grandFemale[$rank->id] = ($grandFemale[$rank->id] ?? 0) + $female;
                                                $grandTotal += $total;
                                            @endphp

                                            <td class="text-center">{{ $male }}</td>
                                            <td class="text-center">{{ $female }}</td>
                                        @endforeach

                                        <td class="fw-bold text-center">{{ $totalBranch }}</td>
                                        <td class="fw-bold text-center"></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center">(Belum ada data rank)</td>
                                    </tr>
                                @endforelse

                                {{-- Baris Grand Total --}}
                                <tr class="table-secondary fw-bold">
                                    <td colspan="2" class="text-center">Grand Total</td>
                                    @foreach($ranks as $rank)
                                        @php
                                            $male = $grandMale[$rank->id] ?? 0;
                                            $female = $grandFemale[$rank->id] ?? 0;
                                            $total = $male + $female;
                                        @endphp
                                        <td class="text-center">{{ $male }}</td>
                                        <td class="text-center">{{ $female }}</td>
                                    @endforeach
                                    <td class="text-center">{{ $grandTotal }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    <!-- End Tabel Rekap -->

    <!-- Styling khusus cetak -->
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>
</div>
