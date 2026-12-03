<div>
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        {{-- STATISTIK CARDS --}}
        <div class="row mb-4">
            <!-- Total Personel -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Personel</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPersonel }}</div>
                                <div class="small mt-2">
                                    <span class="d-inline-block mr-2">BP <strong>{{ $totalPersonelBp }}</strong></span>
                                    <span class="d-inline-block" title="Luar Formasi">LF <strong>{{ $totalPersonelLf }}</strong></span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-users fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personel Aktif -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Personel Aktif</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $aktifPersonel }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-user-plus fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personel Non-Aktif -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Personel Non-Aktif</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $nonaktifPersonel }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-user-times fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Posisi Kosong -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Posisi Kosong</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $posisiKosong }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-square-o fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 2: Posisi, Departemen, Pangkat, Cabang -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Posisi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPosisi }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-briefcase fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Departemen</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalDepartemen }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-building fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Pangkat Aktif</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPangkat }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-star fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Cabang</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCabang }}</div>
                            </div>
                            <div class="col-auto">
                                <i aria-hidden="true" class="fa fa-map-marker fa-2x text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS & RECENT PERSONEL -->
        <div class="row">
            <!-- Personel per Departemen -->
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Personel per Departemen</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2" style="height: 300px;">
                            <canvas id="departemenChart"></canvas>
                        </div>
                        <div class="mt-3">
                            <div class="row">
                                @foreach ($personelPerDepartemen as $item)
                                    <div class="col-6 col-md-4 mb-2">
                                        <small class="text-muted">{{ $item['name'] }}</small>
                                        <div class="fw-bold">{{ $item['count'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personel per Pangkat -->
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Personel per Pangkat</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2" style="height: 300px;">
                            <canvas id="pangkatChart"></canvas>
                        </div>
                        <div class="mt-3">
                            <div class="row">
                                @foreach ($personelPerPangkat as $item)
                                    <div class="col-6 col-md-4 mb-2">
                                        <small class="text-muted">{{ $item['name'] }}</small>
                                        <div class="fw-bold">{{ $item['count'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personel per Cabang & Recent Personel -->
        <div class="row">
            <!-- Personel per Cabang -->
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Personel per Cabang</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-bar pt-4 pb-2" style="height: 300px;">
                            <canvas id="cabangChart"></canvas>
                        </div>
                        <div class="mt-3">
                            <div class="row">
                                @foreach ($personelPerCabang as $item)
                                    <div class="col-6 col-md-4 mb-2">
                                        <small class="text-muted">{{ $item['name'] }}</small>
                                        <div class="fw-bold">{{ $item['count'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Personel -->
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Personel Terbaru (5)</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>NRP</th>
                                        <th>Nama</th>
                                        <th>Posisi</th>
                                        <th>Departemen</th>
                                        <th>Pangkat</th>
                                        <th>Cabang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentPersonel as $p)
                                        <tr>
                                            <td>{{ $p->nrp }}</td>
                                            <td>{{ $p->name }}</td>
                                            <td>{{ $p->position->name ?? '-' }}</td>
                                            <td>{{ $p->actual_department->name ?? '-' }}</td>
                                            <td>{{ $p->rank->name ?? '-' }}</td>
                                            <td>{{ $p->branch->name ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Tidak ada data personel</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Waktu Server/Client --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <p class="mb-1"><strong>Waktu Server:</strong> <span id="serverTime">{{ $jam }}</span></p>
                        <p class="mb-0"><strong>Waktu Client:</strong> <span id="clientTime">--:--:--</span></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <p class="mb-1"><strong>User:</strong> {{ Auth::user()->name }}</p>
                        <p class="mb-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Client time
    function updateClientTime() {
        const el = document.getElementById('clientTime');
        if (el) el.innerText = new Date().toLocaleString('id-ID');
    }

    // Server time
    function updateServerTime() {
        const el = document.getElementById('serverTime');
        if (!el) return;
        fetch("{{ route('server.time') }}")
            .then(res => res.ok ? res.text() : '{{ $jam }}')
            .then(time => { el.innerText = time; })
            .catch(() => { el.innerText = '{{ $jam }}'; });
    }

    // Initialize Charts
    document.addEventListener('DOMContentLoaded', function() {
        // Departemen Chart (Doughnut)
        const deptCtx = document.getElementById('departemenChart');
        if (deptCtx) {
            const deptData = @json($personelPerDepartemen);
            new Chart(deptCtx, {
                type: 'doughnut',
                data: {
                    labels: deptData.map(d => d.name),
                    datasets: [{
                        data: deptData.map(d => d.count),
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e',
                            '#e74a3b', '#858796', '#5a5c69', '#6f42c1'
                        ],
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

        // Pangkat Chart (Doughnut)
        const pangkatCtx = document.getElementById('pangkatChart');
        if (pangkatCtx) {
            const pangkatData = @json($personelPerPangkat);
            new Chart(pangkatCtx, {
                type: 'doughnut',
                data: {
                    labels: pangkatData.map(p => p.name),
                    datasets: [{
                        data: pangkatData.map(p => p.count),
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e',
                            '#e74a3b', '#858796', '#5a5c69', '#6f42c1'
                        ],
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

        // Cabang Chart (Bar)
        const cabangCtx = document.getElementById('cabangChart');
        if (cabangCtx) {
            const cabangData = @json($personelPerCabang);
            new Chart(cabangCtx, {
                type: 'bar',
                data: {
                    labels: cabangData.map(c => c.name),
                    datasets: [{
                        label: 'Jumlah Personel',
                        data: cabangData.map(c => c.count),
                        backgroundColor: '#4e73df',
                        borderColor: '#2e59d9',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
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

    updateClientTime();
    updateServerTime();
    setInterval(updateClientTime, 1000);
    setInterval(updateServerTime, 1000);
</script>
@endpush