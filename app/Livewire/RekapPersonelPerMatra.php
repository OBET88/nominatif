<?php

namespace App\Livewire;

use App\Exports\RekapPersonelPerMatraExport;
use App\Livewire\Concerns\DownloadsReportPdf;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use App\Models\Rank;
use App\Support\RekapDsp;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('components.layouts.app', ['title' => 'Rekap Personel per Matra'])]
class RekapPersonelPerMatra extends Component
{
    use DownloadsReportPdf, FiltersReportStrengthTypes;

    protected const TITLE = 'Rekap Personel per Matra';
    protected const FILE_BASENAME = 'rekap-personel-per-matra';
    protected const SHOW_CIVIL_RANKS = false;

    private const MATRA = ['TNI AD' => 'dsp_ad', 'TNI AL' => 'dsp_al', 'TNI AU' => 'dsp_au'];
    private const CIVIL = ['PNS', 'CPNS', 'PPPK'];

    public function boot(): void
    {
        abort_unless(auth()->user()?->hasPermission('view-' . static::FILE_BASENAME), 403);
    }

    public function render()
    {
        return view('livewire.rekap-personel-per-matra', $this->report() + $this->strengthFilterData());
    }

    public function download()
    {
        return $this->downloadReportPdf(
            'pdf.rekap-personel-per-matra',
            $this->report() + ['filterLabel' => $this->filterLabel()],
            static::FILE_BASENAME . '.pdf',
        );
    }

    public function exportExcel()
    {
        return Excel::download(
            new RekapPersonelPerMatraExport($this->report() + ['filterLabel' => $this->filterLabel()]),
            static::FILE_BASENAME . '.xlsx',
        );
    }

    private function report(): array
    {
        $ranks = Rank::with('category')->whereHas('category', fn ($query) => $query->whereIn('name', ['TNI', 'PNS']))
            ->orderBy('id')->get();
        $militaryRanks = $ranks->filter(fn (Rank $rank) => $rank->category->name === 'TNI')
            ->sortBy(fn (Rank $rank) => preg_match('/^bintang\s+([1-4])$/i', trim($rank->name), $match)
                ? 4 - (int) $match[1]
                : 4)->values();
        $civilRanks = $ranks->filter(fn (Rank $rank) => $rank->category->name === 'PNS');
        $counts = $this->countedPersonel(includePppk: true)
            ->join('branches', 'branches.id', '=', 'personels.branch_id')
            ->whereIn('branches.name', [...array_keys(self::MATRA), ...self::CIVIL])
            ->select('branches.name as branch', 'personels.rank_id')
            ->selectRaw('COUNT(*) AS actual, SUM(CASE WHEN personels.gender_id = 1 THEN 1 ELSE 0 END) AS male, SUM(CASE WHEN personels.gender_id = 2 THEN 1 ELSE 0 END) AS female')
            ->groupBy('branches.name', 'personels.rank_id')->get()->toBase();

        $militaryCounts = $counts->whereIn('branch', array_keys(self::MATRA));
        $byRank = $militaryCounts->groupBy('rank_id');
        $militaryRows = $militaryRanks->map(fn (Rank $rank) => $this->row(
            $rank->name,
            $byRank->get($rank->id, collect()),
            self::MATRA,
            array_map(fn ($column) => (int) $rank->{$column}, self::MATRA),
        ));
        $unknown = $militaryCounts->whereNotIn('rank_id', $militaryRanks->modelKeys());
        if ($unknown->isNotEmpty()) {
            $militaryRows->push($this->row('Pangkat TNI belum sesuai', $unknown, self::MATRA));
        }

        $civilCounts = $counts->whereIn('branch', self::CIVIL);
        $civilDsp = (int) $civilRanks->reject(fn (Rank $rank) => str_starts_with($rank->code, 'PPPK-'))->sum('dsp_pns');
        $civilSections = collect(self::CIVIL)->map(fn ($branch) => $this->civilSection($branch, $civilRanks, $civilCounts->where('branch', $branch), $civilDsp));
        $civilSummary = $this->row('Jumlah Pegawai Sipil', $civilCounts, ['TNI AD' => null], ['TNI AD' => $civilDsp]);
        $militarySummary = $this->row(
            'Jumlah TNI',
            $militaryCounts,
            self::MATRA,
            array_map(fn ($column) => (int) $militaryRanks->sum($column), self::MATRA),
        );
        $grandCounts = $counts->map(function ($count) {
            return in_array($count->branch, self::CIVIL, true)
                ? (object) ['branch' => 'TNI AD', 'male' => $count->male, 'female' => $count->female, 'actual' => $count->actual]
                : $count;
        });
        $dspByMatra = array_column($militarySummary['matra'], 'dsp');
        $grandDsp = array_combine(array_keys(self::MATRA), $dspByMatra);
        $grandDsp['TNI AD'] += $civilDsp;

        return [
            'reportTitle' => static::TITLE,
            'heading' => 'Rekapitulasi Personel Militer dan PNS PMPP TNI per Matra' . (static::SHOW_CIVIL_RANKS ? ' (Pangkat)' : ''),
            'period' => now('Asia/Jakarta')->locale('id')->translatedFormat('F Y'),
            'militaryRows' => $this->mergeMatraDsp($militaryRows),
            'militarySummary' => $militarySummary,
            'civilSections' => $civilSections,
            'showCivilRanks' => static::SHOW_CIVIL_RANKS,
            'civilSummary' => $civilSummary,
            'grandTotal' => $this->row('Jumlah Besar', $grandCounts, self::MATRA, $grandDsp),
        ];
    }

    private function civilSection(string $branch, Collection $ranks, Collection $counts, int $civilDsp): array
    {
        $firstBlock = ['TNI AD' => null];
        $subtotal = $this->row(static::SHOW_CIVIL_RANKS ? "Jumlah $branch" : $branch, $counts, $firstBlock, [
            'TNI AD' => $branch === 'PNS' ? $civilDsp : 0,
        ]);
        $rows = collect();

        if (static::SHOW_CIVIL_RANKS) {
            $branchRanks = $ranks->filter(function (Rank $rank) use ($branch) {
                $isPppk = str_starts_with($rank->code, 'PPPK-');

                return match ($branch) {
                    'PPPK' => $isPppk,
                    'CPNS' => ! $isPppk && in_array($rank->name, Rank::CPNS_RANKS, true),
                    default => ! $isPppk,
                };
            });
            $byRank = $counts->groupBy('rank_id');
            $rows = $branchRanks->map(fn (Rank $rank) => $this->row(
                $rank->name,
                $byRank->get($rank->id, collect()),
                $firstBlock,
                ['TNI AD' => $branch === 'PNS' ? (int) $rank->dsp_pns : 0],
            ));
            $unknown = $counts->whereNotIn('rank_id', $branchRanks->modelKeys());
            if ($unknown->isNotEmpty()) {
                $rows->push($this->row('Pangkat belum sesuai', $unknown, $firstBlock));
            }
        }

        return ['label' => $branch, 'rows' => $this->mergeMatraDsp($rows), 'subtotal' => $subtotal];
    }

    private function row(string $label, Collection $counts, array $columns, array $dsp = []): array
    {
        $matra = [];
        foreach ($columns as $branch => $column) {
            $branchCounts = $column === null ? $counts : $counts->where('branch', $branch);
            $matra[$branch] = ['dsp' => $dsp[$branch] ?? 0] + $this->counts($branchCounts);
        }

        return ['label' => $label, 'dsp' => array_sum($dsp), 'matra' => $matra] + $this->counts($counts);
    }

    private function counts(Collection $rows): array
    {
        return ['male' => (int) $rows->sum('male'), 'female' => (int) $rows->sum('female'), 'actual' => (int) $rows->sum('actual')];
    }

    private function mergeMatraDsp(Collection $rows): Collection
    {
        $rows = RekapDsp::mergeRankCells($rows)->values();

        return $rows->map(function (array $row, int $index) use ($rows) {
            $span = $row['dspRows'] ?? 1;

            if ($span > 1) {
                $group = $rows->slice($index, $span);
                $row['groupActual'] = $group->sum('actual');
                $row['groupMatra'] = collect($row['matra'])->map(function ($values, $branch) use ($group) {
                    return [
                        'dsp' => $group->sum(fn ($member) => $member['matra'][$branch]['dsp']),
                        'actual' => $group->sum(fn ($member) => $member['matra'][$branch]['actual']),
                    ];
                })->all();
            }

            return $row;
        });
    }
}
