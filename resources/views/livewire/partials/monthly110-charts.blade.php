<section class="mt-4" aria-label="Grafik personel">
    <style>
        .report110-chart-row { display: grid; grid-template-columns: minmax(6.5rem, 1fr) minmax(4rem, 3fr) 4.25rem; gap: .5rem; align-items: center; margin-bottom: .5rem; }
        .report110-chart-track { display: flex; height: .65rem; background: #edf2f7; border-radius: .3rem; overflow: hidden; }
        .report110-chart-bar { height: 100%; background: #2458a6; }
        .report110-chart-bar-women { background: #078078; }
        .report110-chart-values { text-align: right; font-variant-numeric: tabular-nums; }
        .report110-chart-legend { display: inline-block; width: .65rem; height: .65rem; border-radius: .15rem; margin-right: .2rem; }
    </style>

    @if ($totalKeseluruhan->total_all === 0)
        <p class="text-muted" role="status">Tidak ada personel untuk ditampilkan pada grafik dengan pilihan ini.</p>
    @else
        @php($visibleRanks = $rekapRanks->filter(fn ($rank) => $rank->total_all > 0))
        @php($maxRankTotal = $visibleRanks->max('total_all'))
        <div class="row">
            <div class="col-lg-6 mb-3">
                <div class="card h-100 border">
                    <div class="card-body">
                        <h5 class="card-title">Total Personel per Pangkat</h5>
                        @foreach ($visibleRanks as $rank)
                            <div class="report110-chart-row">
                                <span>{{ $rank->name }}</span>
                                <span class="report110-chart-track" aria-hidden="true">
                                    <span class="report110-chart-bar" style="width: {{ $rank->total_all / $maxRankTotal * 100 }}%"></span>
                                </span>
                                <span class="report110-chart-values">{{ $rank->total_all }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card h-100 border">
                    <div class="card-body">
                        <h5 class="card-title">Distribusi Gender per Pangkat</h5>
                        <p class="small text-muted mb-3">
                            <span class="report110-chart-legend report110-chart-bar" aria-hidden="true"></span> Pria
                            <span class="report110-chart-legend report110-chart-bar-women ml-2" aria-hidden="true"></span> Wanita
                        </p>
                        @foreach ($visibleRanks as $rank)
                            <div class="report110-chart-row">
                                <span>{{ $rank->name }}</span>
                                <span class="report110-chart-track" aria-hidden="true">
                                    <span class="report110-chart-bar" style="width: {{ $rank->male / $maxRankTotal * 100 }}%"></span>
                                    <span class="report110-chart-bar report110-chart-bar-women" style="width: {{ $rank->female / $maxRankTotal * 100 }}%"></span>
                                </span>
                                <span class="report110-chart-values" aria-label="{{ $rank->male }} pria, {{ $rank->female }} wanita">{{ $rank->male }} / {{ $rank->female }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card h-100 border">
                    <div class="card-body">
                        <h5 class="card-title">Distribusi Status Pernikahan</h5>
                        @foreach ($maritalDistribution as $label => $count)
                            <div class="report110-chart-row">
                                <span>{{ $label }}</span>
                                <span class="report110-chart-track" aria-hidden="true">
                                    <span class="report110-chart-bar" style="width: {{ $count / $totalKeseluruhan->total_all * 100 }}%"></span>
                                </span>
                                <span class="report110-chart-values">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>
