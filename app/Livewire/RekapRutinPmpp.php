<?php

namespace App\Livewire;

use App\Exports\RekapRutinPmppExport;
use App\Livewire\Concerns\DownloadsReportPdf;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use App\Models\Branch;
use App\Models\Rank;
use App\Support\RekapDsp;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('components.layouts.app', ['title' => 'Rekap Rutin PMPP'])]
class RekapRutinPmpp extends Component
{
    use DownloadsReportPdf, FiltersReportStrengthTypes;

    protected const TITLE = 'Rekap Rutin PMPP';

    protected const FILE_BASENAME = 'rekap-rutin-pmpp';

    protected const SHOW_CIVIL_RANKS = false;

    private const CIVIL_BRANCHES = ['PNS', 'CPNS', 'PPPK'];

    public function boot(): void
    {
        abort_unless(auth()->user()?->hasPermission('view-' . static::FILE_BASENAME), 403);
    }

    public function render()
    {
        return view('livewire.rekap-rutin-pmpp', $this->reportData() + $this->strengthFilterData());
    }

    public function download()
    {
        return $this->downloadReportPdf(
            'pdf.rekap-rutin-pmpp',
            $this->reportData() + ['filterLabel' => $this->filterLabel()],
            static::FILE_BASENAME . '.pdf',
        );
    }

    public function exportExcel()
    {
        return Excel::download(
            new RekapRutinPmppExport($this->reportData() + ['filterLabel' => $this->filterLabel()]),
            static::FILE_BASENAME . '.xlsx',
        );
    }

    private function reportData(): array
    {
        $ranks = Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
            ->orderBy('id')->get()
            ->sortBy(fn (Rank $rank) => preg_match('/^bintang\s+([1-4])$/i', trim($rank->name), $match)
                ? 4 - (int) $match[1]
                : 4)
            ->values();

        $civilBranches = Branch::whereIn('name', self::CIVIL_BRANCHES)->pluck('id', 'name');
        $militaryBranches = Branch::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
            ->whereNotIn('name', self::CIVIL_BRANCHES)->pluck('id');

        $counts = $this->countedPersonel(includePppk: true)
            ->leftJoin('positions', 'positions.id', '=', 'personels.position_id')
            ->whereIn('personels.branch_id', $militaryBranches->concat($civilBranches->values()))
            ->select('personels.branch_id', 'personels.rank_id', 'personels.gender_id', 'personels.marital_status_id', 'positions.status')
            ->selectRaw('COUNT(*) AS total, SUM(personels.children) AS children')
            ->groupBy('personels.branch_id', 'personels.rank_id', 'personels.gender_id', 'personels.marital_status_id', 'positions.status')
            ->get();

        $militaryCounts = $counts->whereIn('branch_id', $militaryBranches)->groupBy('rank_id');
        $militaryRows = $ranks->flatMap(function (Rank $rank) use ($militaryCounts) {
            $counts = $militaryCounts->get($rank->id, collect());
            $group = $this->rankGroup($rank->name);
            $dsp = $rank->dsp_ad + $rank->dsp_al + $rank->dsp_au;

            return $this->militaryRankRows($rank->name, $group, $counts, $dsp);
        });

        $unclassified = $counts->whereIn('branch_id', $militaryBranches)->whereNotIn('rank_id', $ranks->modelKeys());
        if ($unclassified->isNotEmpty()) {
            $militaryRows = $militaryRows->concat(
                $this->militaryRankRows('Pangkat belum sesuai', 'Lainnya', $unclassified, 0)
            );
        }

        $civilCounts = $counts->whereIn('branch_id', $civilBranches->values())->groupBy('branch_id');
        $civilRanks = Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))->orderBy('id')->get();
        $civilDsp = $civilRanks->reject(fn (Rank $rank) => str_starts_with($rank->code, 'PPPK-'))->sum('dsp_pns');
        $civilRows = collect(self::CIVIL_BRANCHES)->map(fn ($branch, $index) => $this->summarize(
            $civilCounts->get($civilBranches->get($branch), collect()),
            $branch,
            $index === 0 ? (int) $civilDsp : 0,
        ));

        $groups = $militaryRows->groupBy('group');
        $sections = collect(['Pati', 'Pamen', 'Pama', 'BA', 'TA', 'Lainnya'])
            ->filter(fn ($group) => $groups->has($group))
            ->mapWithKeys(fn ($group) => [$group => $groups->get($group)]);

        return [
            'militarySections' => $sections->map(fn ($rows, $group) => [
                'rows' => RekapDsp::mergeRankCells($rows),
                'subtotal' => $this->total($rows, "Jumlah $group"),
            ]),
            'officerTotal' => $this->total($militaryRows->whereIn('group', ['Pati', 'Pamen', 'Pama']), 'Jumlah PA'),
            'reportTitle' => static::TITLE,
            'civilRows' => $civilRows,
            'civilSections' => static::SHOW_CIVIL_RANKS
                ? $this->civilRankSections($civilRanks, $civilBranches, $civilCounts, $civilRows)
                : collect(),
            'civilTotal' => $this->total($civilRows, 'Jumlah Pegawai Sipil'),
            'militaryTotal' => $this->total($militaryRows, 'Jumlah TNI'),
            'grandTotal' => $this->total($militaryRows->concat($civilRows), 'Jumlah Besar'),
        ];
    }

    private function civilRankSections(
        Collection $ranks,
        Collection $branches,
        Collection $counts,
        Collection $subtotals,
    ): Collection {
        return $subtotals->map(function (array $subtotal) use ($ranks, $branches, $counts) {
            $branch = $subtotal['label'];
            $branchCounts = $counts->get($branches->get($branch), collect());
            $rankCounts = $branchCounts->groupBy('rank_id');

            $branchRanks = $ranks->filter(function (Rank $rank) use ($branch) {
                $isPppk = str_starts_with($rank->code, 'PPPK-');

                return match ($branch) {
                    'PPPK' => $isPppk,
                    'CPNS' => ! $isPppk && in_array($rank->name, Rank::CPNS_RANKS, true),
                    default => ! $isPppk,
                };
            });

            $rows = $branchRanks->map(fn (Rank $rank) => $this->summarize(
                $rankCounts->get($rank->id, collect()),
                $rank->name,
                $branch === 'PNS' ? (int) $rank->dsp_pns : 0,
            ));

            $unclassified = $branchCounts->whereNotIn('rank_id', $branchRanks->modelKeys());
            if ($unclassified->isNotEmpty()) {
                $rows->push($this->summarize($unclassified, 'Pangkat belum sesuai'));
            }

            return [
                'label' => $branch,
                'rows' => $branch === 'PNS' ? RekapDsp::mergeRankCells($rows) : $rows,
                'subtotal' => ['label' => "Jumlah $branch"] + $subtotal,
            ];
        });
    }

    private function militaryRankRows(string $rank, string $group, Collection $counts, int $dsp): array
    {
        if (! in_array(strtolower(trim($rank)), ['bintang 2', 'bintang 1', 'kolonel', 'letkol'], true)) {
            return [$this->summarize($counts, $rank, $dsp) + ['group' => $group]];
        }

        $rows = [
            $this->summarize($counts->where('status', 'M'), "$rank (M)", $dsp) + ['group' => $group],
            $this->summarize($counts->where('status', 'P'), "$rank (P)") + ['group' => $group],
        ];
        $unknownStatus = $counts->whereNotIn('status', ['M', 'P']);

        if ($unknownStatus->isNotEmpty()) {
            $rows[] = $this->summarize($unknownStatus, "$rank (tanpa M/P)") + ['group' => $group];
        }

        $rows[0]['dspRows'] = count($rows);
        $rows[1]['dspRows'] = 0;
        if (isset($rows[2])) {
            $rows[2]['dspRows'] = 0;
        }

        return $rows;
    }

    private function rankGroup(string $name): string
    {
        $name = strtolower(trim($name));

        return match (true) {
            str_starts_with($name, 'bintang ') => 'Pati',
            in_array($name, ['kolonel', 'letkol', 'mayor'], true) => 'Pamen',
            in_array($name, ['kapten', 'lettu', 'letda'], true) => 'Pama',
            in_array($name, ['peltu', 'pelda', 'serma', 'serka', 'sertu', 'serda'], true) => 'BA',
            in_array($name, ['kopka', 'koptu', 'kopda', 'praka', 'pratu', 'prada'], true) => 'TA',
            default => 'Lainnya',
        };
    }

    private function summarize(Collection $counts, string $label, int $dsp = 0): array
    {
        $men = $counts->where('gender_id', 1);
        $women = $counts->where('gender_id', 2);
        $widows = $women->whereIn('marital_status_id', [3, 4])->sum('total');
        $widowers = $men->whereIn('marital_status_id', [3, 4])->sum('total');
        $wives = $men->where('marital_status_id', 2)->sum('total');
        $husbands = $women->where('marital_status_id', 2)->sum('total');

        return [
            'label' => $label,
            'dsp' => $dsp,
            'men' => $men->sum('total'),
            'women' => $women->sum('total'),
            'actual' => $counts->sum('total'),
            'widows' => $widows,
            'widowers' => $widowers,
            'widowed' => $widows + $widowers,
            'wives' => $wives,
            'husbands' => $husbands,
            'spouses' => $wives + $husbands,
            'children' => $counts->sum('children'),
        ];
    }

    private function total(Collection $rows, string $label): array
    {
        $total = ['label' => $label];
        foreach (array_keys($this->summarize(collect(), $label)) as $key) {
            if ($key !== 'label') {
                $total[$key] = $rows->sum($key);
            }
        }

        return $total;
    }
}
