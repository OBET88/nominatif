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
                                <div class="mb-3">
                                    <div class="font-weight-bold mb-2">Jenis kekuatan yang dihitung</div>
                                    @foreach ($strengthOptions as $value => $label)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox"
                                                   id="strength-{{ $value }}"
                                                   value="{{ $value }}"
                                                   wire:model.live="strengthTypes">
                                            <label class="form-check-label" for="strength-{{ $value }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                    <small class="text-muted d-block mt-2">Sedang dihitung: {{ $filterLabel }}.</small>
                                    @if ($unclassifiedCount > 0)
                                        <small class="text-warning d-block">{{ $unclassifiedCount }} personel aktif belum punya jenis kekuatan, jadi tidak masuk hitungan.</small>
                                    @endif
                                </div>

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
            <th rowspan="3" style="text-align: center">PANGKAT</th>
            <th rowspan="3" style="text-align: center">DSP</th>
            <th colspan="3" style="text-align: center">NYATA</th>
            <th colspan="3" style="text-align: center">WARAKAWURI</th>
            <th rowspan="3" style="text-align: center">SUAMI</th>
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
                <td style="text-align: center">333</td>
                <td style="text-align: center">{{ $rank->male}}</td>
                <td style="text-align: center">{{ $rank->female}}</td>
                <td style="text-align: center">{{ $rank->total_all}}</td>
                <td style="text-align: center">{{ $rank->janda}}</td>
                <td style="text-align: center">{{ $rank->duda}}</td>
                <td style="text-align: center">{{ $rank->total_duda_janda}}</td>
                <td style="text-align: center">{{ $rank->suami}}</td>
                <td style="text-align: center">{{ $rank->istri}}</td>
                <td style="text-align: center">{{ $rank->total_suami_istri}}</td>
                <td style="text-align: center">{{ $rank->anak }}</td> 
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align: center">(Belum ada data rank)</td>
            </tr>
        @endforelse
        <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td colspan="2" style="text-align: center"><b>Total</b></td>
                <td></td>
                
                <td style="text-align: center">{{ $totalKeseluruhan->male}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->female}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_all}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->janda}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->duda}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_duda_janda}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->suami}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->istri}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->total_suami_istri}}</td>
                <td style="text-align: center">{{ $totalKeseluruhan->anak }}</td>
            </tr>
    </tbody>
</table>

                                <!-- CHARTS SECTION -->
                                <div class="row mt-4">
                                    <!-- Gender Distribution per Rank -->
                                    <div class="col-xl-6 col-lg-6 mb-4">
                                        <div class="card shadow mb-4">
                                            <div class="card-header py-3">
                                                <h6 class="m-0 font-weight-bold text-primary">Distribusi Gender per Pangkat</h6>
                                            </div>
                                            <div class="card-body">
                                                <canvas id="genderChart" style="height: 300px;"></canvas>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Marital Status Distribution -->
                                    <div class="col-xl-6 col-lg-6 mb-4">
                                        <div class="card shadow mb-4">
                                            <div class="card-header py-3">
                                                <h6 class="m-0 font-weight-bold text-primary">Distribusi Status Pernikahan</h6>
                                            </div>
                                            <div class="card-body">
                                                <canvas id="maritalChart" style="height: 300px;"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <!-- Total Personnel per Rank -->
                                    <div class="col-xl-12 mb-4">
                                        <div class="card shadow mb-4">
                                            <div class="card-header py-3">
                                                <h6 class="m-0 font-weight-bold text-primary">Total Personel per Pangkat</h6>
                                            </div>
                                            <div class="card-body">
                                                <canvas id="totalRankChart" style="height: 350px;"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- END CHARTS -->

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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gender Distribution per Rank (Bar Chart)
        const genderCtx = document.getElementById('genderChart');
        if (genderCtx) {
            const ranks = @json($rekapRanks->pluck('name')->toArray());
            const maleData = @json($rekapRanks->pluck('male')->toArray());
            const femaleData = @json($rekapRanks->pluck('female')->toArray());

            new Chart(genderCtx, {
                type: 'bar',
                data: {
                    labels: ranks,
                    datasets: [
                        {
                            label: 'Pria',
                            data: maleData,
                            backgroundColor: 'rgba(78, 115, 223, 0.8)',
                            borderColor: 'rgba(78, 115, 223, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Wanita',
                            data: femaleData,
                            backgroundColor: 'rgba(231, 74, 59, 0.8)',
                            borderColor: 'rgba(231, 74, 59, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 11 } } },
                        tooltip: { callbacks: { label: ctx => ctx.dataset.label + ': ' + ctx.raw + ' orang' } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // Marital Status Distribution (Doughnut Chart)
        const maritalCtx = document.getElementById('maritalChart');
        if (maritalCtx) {
            // Aggregate across all ranks
            const ranks = @json($rekapRanks);
            const maritalData = {
                suami: ranks.sum('suami'),
                istri: ranks.sum('istri'),
                janda: ranks.sum('janda'),
                duda: ranks.sum('duda'),
            };

            new Chart(maritalCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Suami', 'Istri', 'Janda', 'Duda'],
                    datasets: [{
                        data: [maritalData.suami, maritalData.istri, maritalData.janda, maritalData.duda],
                        backgroundColor: ['rgba(78, 115, 223, 0.8)', 'rgba(231, 74, 59, 0.8)', 'rgba(246, 194, 62, 0.8)', 'rgba(54, 185, 204, 0.8)'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 11 } } },
                        tooltip: { callbacks: { label: ctx => ctx.label + ': ' + ctx.raw + ' orang' } }
                    }
                }
            });
        }

        // Total Personnel per Rank (Horizontal Bar Chart)
        const totalRankCtx = document.getElementById('totalRankChart');
        if (totalRankCtx) {
            const ranks = @json($rekapRanks->pluck('name')->toArray());
            const totalData = @json($rekapRanks->pluck('total_all')->toArray());

            new Chart(totalRankCtx, {
                type: 'bar',
                data: {
                    labels: ranks,
                    datasets: [{
                        label: 'Total Personel',
                        data: totalData,
                        backgroundColor: 'rgba(78, 115, 223, 0.8)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: ctx => ctx.dataset.label + ': ' + ctx.raw + ' orang' } }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }
    });
</script>
@endpush
</div>
