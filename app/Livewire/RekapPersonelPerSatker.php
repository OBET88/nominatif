<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Personel;
use App\Models\Rank;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Rekap Personel per Satker'])]
class RekapPersonelPerSatker extends Component
{
    private const MILITARY_BRANCHES = ['TNI AD', 'TNI AL', 'TNI AU'];

    private const CIVIL_BRANCHES = ['PNS', 'CPNS', 'PPPK'];

    private const DSP_RANK_GROUPS = [
        ['lettu', 'letda'],
        ['peltu', 'pelda', 'serma'],
        ['serka', 'sertu', 'serda'],
        ['kopka', 'koptu', 'kopda'],
        ['praka', 'pratu', 'prada'],
    ];

    private const METRICS = ['male', 'female', 'wives', 'husbands', 'without_spouse', 'children', 'actual'];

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

    public function render()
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
            ->where('code', 'not like', 'PPPK-%')
            ->get()->toBase()
            ->groupBy(fn (Rank $rank) => $this->civilGroup($rank->name));

        $counts = Personel::query()
            ->join('positions', 'positions.id', '=', 'personels.position_id')
            ->join('branches', 'branches.id', '=', 'personels.branch_id')
            ->where('personels.is_status', 'active')
            ->whereIn('positions.department_id', $selectedDepartments->modelKeys())
            ->whereIn('branches.name', [...self::MILITARY_BRANCHES, ...self::CIVIL_BRANCHES])
            ->select('positions.department_id', 'branches.name as branch_name', 'personels.rank_id')
            ->selectRaw('
                SUM(CASE WHEN personels.gender_id = 1 THEN 1 ELSE 0 END) AS male,
                SUM(CASE WHEN personels.gender_id = 2 THEN 1 ELSE 0 END) AS female,
                SUM(CASE WHEN personels.marital_status_id = 2 AND personels.gender_id = 1 THEN 1 ELSE 0 END) AS wives,
                SUM(CASE WHEN personels.marital_status_id = 2 AND personels.gender_id = 2 THEN 1 ELSE 0 END) AS husbands,
                SUM(CASE WHEN personels.marital_status_id IN (1, 3, 4) THEN 1 ELSE 0 END) AS without_spouse,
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
        $civilRows = collect(['IV', 'III', 'II', 'I'])->map(function ($group) use ($civilRanks, $pnsCounts) {
            $ranks = $civilRanks->get($group, collect());

            return $this->row("PNS Gol. $group", (int) $ranks->sum('dsp_pns'), $pnsCounts->whereIn('rank_id', $ranks->pluck('id')));
        });
        $otherRanks = $civilRanks->except(['IV', 'III', 'II', 'I'])->collapse();
        $unclassifiedCivil = $pnsCounts->whereNotIn('rank_id', $civilRanks->only(['IV', 'III', 'II', 'I'])->collapse()->pluck('id'));
        if ($unclassifiedCivil->isNotEmpty() || $otherRanks->sum('dsp_pns') > 0) {
            $civilRows->push($this->row('Golongan PNS belum sesuai', (int) $otherRanks->sum('dsp_pns'), $unclassifiedCivil));
        }
        $civilRows->push($this->row('PPPK', 0, $civilCounts->where('branch_name', 'PPPK')));

        return view('livewire.rekap-personel-per-satker', [
            'departments' => $departments,
            'selectedDepartments' => $selectedDepartments,
            'militaryRows' => $this->groupMilitaryDsp($militaryRows),
            'civilRows' => $civilRows,
            'militaryTotal' => $this->row('Jumlah TNI', $militaryRows->sum('dsp'), $militaryCounts),
            'grandTotal' => $this->row('Jumlah Besar', $militaryRows->sum('dsp') + $civilRows->sum('dsp'), $counts),
            'metrics' => self::METRICS,
            'period' => now('Asia/Jakarta')->locale('id')->translatedFormat('F Y'),
        ]);
    }

    private function groupMilitaryDsp(Collection $rows): Collection
    {
        $groupByRank = [];
        foreach (self::DSP_RANK_GROUPS as $group => $ranks) {
            foreach ($ranks as $rank) {
                $groupByRank[$rank] = $group;
            }
        }

        return $rows->chunkWhile(function (array $row, $key, Collection $chunk) use ($groupByRank) {
            $rank = strtolower(trim($row['label']));
            $previousRank = strtolower(trim($chunk->last()['label']));

            return isset($groupByRank[$rank]) && $groupByRank[$rank] === ($groupByRank[$previousRank] ?? null);
        })->flatMap(function (Collection $group) {
            $dsp = $group->sum('dsp');

            return $group->values()->map(fn (array $row, int $index) => $row + [
                'dspSpan' => $index === 0 ? $group->count() : 0,
                'groupDsp' => $dsp,
            ]);
        });
    }

    private function civilGroup(string $rank): string
    {
        return preg_match('/^(IV|III|II|I)\s*\//i', trim($rank), $matches) ? strtoupper($matches[1]) : '';
    }

    private function row(string $label, int $dsp, Collection $counts): array
    {
        return [
            'label' => $label,
            'dsp' => $dsp,
            'departments' => $counts->groupBy('department_id')->map(function (Collection $department) {
                return collect(self::METRICS)->mapWithKeys(fn (string $metric) => [$metric => (int) $department->sum($metric)])->all();
            }),
        ];
    }
}
