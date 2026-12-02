<?php

namespace App\Livewire;

use App\Exports\RekapPersonelPerSatkerExport;
use App\Livewire\Concerns\DownloadsReportPdf;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use App\Models\Department;
use App\Models\Rank;
use App\Support\RekapDsp;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('components.layouts.app', ['title' => 'Rekap Personel per Satker'])]
class RekapPersonelPerSatker extends Component
{
    use DownloadsReportPdf, FiltersReportStrengthTypes;

    protected const TITLE = 'Rekap Personel per Satker';

    protected const FILE_BASENAME = 'rekap-personel-per-satker';

    protected const SHOW_CIVIL_BRANCHES = false;

    private const MILITARY_BRANCHES = ['TNI AD', 'TNI AL', 'TNI AU'];

    private const CIVIL_BRANCHES = ['PNS', 'CPNS', 'PPPK'];

    private const METRICS = [
        'male' => 'Pria',
        'female' => 'Wanita',
        'wives' => 'Istri',
        'husbands' => 'Suami',
        'single' => 'Bujangan / Single',
        'widowers' => 'Duda',
        'widows' => 'Janda',
        'children' => 'Anak',
        'actual' => 'Nyata',
    ];

    public array $departmentIds = [];

    public function mount(): void
    {
        $this->selectAllDepartments();
    }

    public function selectAllDepartments(): void
    {
        $this->departmentIds = Department::orderBy('id')->pluck('id')->map(fn ($id) => (string) $id)->all();
    }

    public function clearDepartments(): void
    {
        $this->departmentIds = [];
    }

    public function boot(): void
    {
        abort_unless(auth()->user()?->hasPermission('view-' . static::FILE_BASENAME), 403);
    }

    public function render()
    {
        return view('livewire.rekap-personel-per-satker', $this->reportData() + $this->strengthFilterData());
    }

    public function download()
    {
        $report = $this->reportData();
        if ($report['selectedDepartments']->isEmpty()) {
            return;
        }

        return $this->downloadReportPdf(
            'pdf.rekap-personel-per-satker',
            $report + [
                'departmentPages' => $report['selectedDepartments']->chunk(3),
                'filterLabel' => $this->filterLabel(),
            ],
            static::FILE_BASENAME . '.pdf',
            renderTime: 120,
        );
    }

    public function exportExcel()
    {
        $report = $this->reportData();
        if ($report['selectedDepartments']->isEmpty()) {
            return;
        }

        return Excel::download(new RekapPersonelPerSatkerExport($report + ['filterLabel' => $this->filterLabel()]), static::FILE_BASENAME . '.xlsx');
    }

    private function reportData(): array
    {
        $departments = Department::orderBy('id')->get(['id', 'name']);
        $selectedDepartments = $departments->whereIn('id', $this->departmentIds)->values();
        $militaryRanks = Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
            ->orderBy('id')->get()
            ->sortBy(fn (Rank $rank) => preg_match('/^bintang\s+([1-4])$/i', trim($rank->name), $match)
                ? 4 - (int) $match[1]
                : 4)
            ->values();
        $civilRanks = Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
            ->orderBy('id')->get();
        $pnsRanks = $civilRanks->reject(fn (Rank $rank) => str_starts_with($rank->code, 'PPPK-'));

        $counts = $this->countedPersonel(includePppk: true)
            ->join('positions', 'positions.id', '=', 'personels.position_id')
            ->join('branches', 'branches.id', '=', 'personels.branch_id')
            ->whereIn('positions.department_id', $selectedDepartments->modelKeys())
            ->whereIn('branches.name', [...self::MILITARY_BRANCHES, ...self::CIVIL_BRANCHES])
            ->select('positions.department_id', 'branches.name as branch_name', 'personels.rank_id')
            ->selectRaw('
                SUM(CASE WHEN personels.gender_id = 1 THEN 1 ELSE 0 END) AS male,
                SUM(CASE WHEN personels.gender_id = 2 THEN 1 ELSE 0 END) AS female,
                SUM(CASE WHEN personels.marital_status_id = 2 AND personels.gender_id = 1 THEN 1 ELSE 0 END) AS wives,
                SUM(CASE WHEN personels.marital_status_id = 2 AND personels.gender_id = 2 THEN 1 ELSE 0 END) AS husbands,
                SUM(CASE WHEN personels.marital_status_id = 1 THEN 1 ELSE 0 END) AS single,
                SUM(CASE WHEN personels.marital_status_id IN (3, 4) AND personels.gender_id = 1 THEN 1 ELSE 0 END) AS widowers,
                SUM(CASE WHEN personels.marital_status_id IN (3, 4) AND personels.gender_id = 2 THEN 1 ELSE 0 END) AS widows,
                SUM(COALESCE(personels.children, 0)) AS children,
                COUNT(*) AS actual
            ')
            ->groupBy('positions.department_id', 'branches.name', 'personels.rank_id')
            ->get();

        $militaryCounts = $counts->whereIn('branch_name', self::MILITARY_BRANCHES);
        $countsByRank = $militaryCounts->groupBy('rank_id');
        $militaryRows = $militaryRanks->map(fn (Rank $rank) => $this->row(
            $rank->name,
            (int) $rank->dsp_ad + (int) $rank->dsp_al + (int) $rank->dsp_au,
            $countsByRank->get($rank->id, collect()),
        ));
        $unclassifiedMilitary = $militaryCounts->whereNotIn('rank_id', $militaryRanks->modelKeys());
        if ($unclassifiedMilitary->isNotEmpty()) {
            $militaryRows->push($this->row('Pangkat TNI belum sesuai', 0, $unclassifiedMilitary));
        }

        $civilCounts = $counts->whereIn('branch_name', self::CIVIL_BRANCHES);
        $pnsCounts = $civilCounts->whereIn('branch_name', ['PNS', 'CPNS']);
        $pnsCountsByRank = $pnsCounts->groupBy('rank_id');
        $civilRows = $pnsRanks->map(fn (Rank $rank) => $this->row(
            $rank->name,
            (int) $rank->dsp_pns,
            $pnsCountsByRank->get($rank->id, collect()),
        ));
        $unclassifiedCivil = $pnsCounts->whereNotIn('rank_id', $pnsRanks->modelKeys());
        if ($unclassifiedCivil->isNotEmpty()) {
            $civilRows->push($this->row('Golongan PNS belum sesuai', 0, $unclassifiedCivil));
        }
        $civilRows->push($this->row('PPPK', 0, $civilCounts->where('branch_name', 'PPPK')));

        return [
            'reportTitle' => static::TITLE,
            'reportHeading' => 'Rekapitulasi Personel Militer dan PNS PMPP TNI per Satker'
                . (static::SHOW_CIVIL_BRANCHES ? ' (Pangkat)' : ''),
            'departments' => $departments,
            'selectedDepartments' => $selectedDepartments,
            'militaryRows' => RekapDsp::mergeRankCells($militaryRows),
            'civilRows' => RekapDsp::mergeRankCells($civilRows),
            'civilSections' => static::SHOW_CIVIL_BRANCHES ? $this->civilSections($civilRanks, $civilCounts) : collect(),
            'civilTotal' => $this->row('Jumlah Pegawai Sipil', $civilRows->sum('dsp'), $civilCounts),
            'militaryTotal' => $this->row('Jumlah TNI', $militaryRows->sum('dsp'), $militaryCounts),
            'grandTotal' => $this->row('Jumlah Besar', $militaryRows->sum('dsp') + $civilRows->sum('dsp'), $counts),
            'metrics' => self::METRICS,
            'period' => now('Asia/Jakarta')->locale('id')->translatedFormat('F Y'),
        ];
    }

    private function civilSections(Collection $ranks, Collection $counts): Collection
    {
        $byBranch = $counts->groupBy('branch_name');

        return collect(self::CIVIL_BRANCHES)->mapWithKeys(function (string $branch) use ($ranks, $byBranch) {
            $branchCounts = $byBranch->get($branch, collect());
            $byRank = $branchCounts->groupBy('rank_id');
            $branchRanks = $ranks->filter(function (Rank $rank) use ($branch) {
                $isPppk = str_starts_with($rank->code, 'PPPK-');

                return match ($branch) {
                    'PPPK' => $isPppk,
                    'CPNS' => ! $isPppk && in_array($rank->name, Rank::CPNS_RANKS, true),
                    default => ! $isPppk,
                };
            });

            $rows = $branchRanks->map(fn (Rank $rank) => $this->row(
                $rank->name,
                $branch === 'PNS' ? (int) $rank->dsp_pns : 0,
                $byRank->get($rank->id, collect()),
            ));
            $unclassified = $branchCounts->whereNotIn('rank_id', $branchRanks->modelKeys());
            if ($unclassified->isNotEmpty()) {
                $rows->push($this->row('Pangkat belum sesuai', 0, $unclassified));
            }

            return [$branch => [
                'rows' => RekapDsp::mergeRankCells($rows),
                'subtotal' => $this->row("Jumlah $branch", $rows->sum('dsp'), $branchCounts),
            ]];
        });
    }

    private function row(string $label, int $dsp, Collection $counts): array
    {
        return [
            'label' => $label,
            'dsp' => $dsp,
            'departments' => $counts->groupBy('department_id')->map(function (Collection $department) {
                return collect(array_keys(self::METRICS))->mapWithKeys(fn (string $metric) => [$metric => (int) $department->sum($metric)])->all();
            }),
        ];
    }
}
