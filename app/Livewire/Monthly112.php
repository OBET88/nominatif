<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use App\Models\Branch;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\Monthly112Export;
use Maatwebsite\Excel\Facades\Excel;

class Monthly112 extends Component
{
    use FiltersReportStrengthTypes;
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-112.1',
    ])]

    public function getRekapRankMP()
    {
        $ranks = Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))->orderBy('id')->get();
        $branches = Branch::whereIn('name', ['TNI AD', 'TNI AL', 'TNI AU'])->orderBy('id')->get();

        $counts = $this->countedPersonel()
            ->leftJoin('positions', 'positions.id', '=', 'personels.position_id')
            ->whereIn('personels.branch_id', $branches->modelKeys())
            ->select('personels.branch_id', 'personels.rank_id', 'positions.status', 'personels.gender_id', 'personels.strength_type')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('personels.branch_id', 'personels.rank_id', 'positions.status', 'personels.gender_id', 'personels.strength_type')
            ->get()
            ->groupBy('branch_id');

        $sections = $branches->map(function (Branch $branch) use ($ranks, $counts) {
            $branchCounts = $counts->get($branch->id, collect());
            $byRank = $branchCounts->groupBy('rank_id');

            $rows = $ranks->flatMap(function (Rank $rank) use ($byRank) {
                $rankCounts = $byRank->get($rank->id, collect());
                if (! in_array(strtolower(trim($rank->name)), ['bintang 2', 'bintang 1', 'kolonel', 'letkol'], true)) {
                    return [$this->buildRow($rank->name, $rankCounts)];
                }

                $rows = [
                    $this->buildRow($rank->name . ' (M)', $rankCounts->where('status', 'M')),
                    $this->buildRow($rank->name . ' (P)', $rankCounts->where('status', 'P')),
                ];

                $unknown = $rankCounts->whereNotIn('status', ['M', 'P']);
                if ($unknown->isNotEmpty()) {
                    $rows[] = $this->buildRow($rank->name . ' (tanpa M/P)', $unknown);
                }

                return $rows;
            });

            $unknownRanks = $branchCounts->whereNotIn('rank_id', $ranks->modelKeys());
            if ($unknownRanks->isNotEmpty()) {
                $rows->push($this->buildRow('Pangkat belum sesuai', $unknownRanks));
            }

            return [
                'branch' => $branch->name,
                'rows' => $rows,
                'total' => $this->sumRows($rows),
            ];
        });

        return [
            'branches' => $sections,
            'grandTotal' => (object) [
                ...(array) $this->sumRows($sections->pluck('total')),
                'total_person' => $sections->sum('total.total'),
            ],
        ];
    }

    private function buildRow(string $name, Collection $counts): object
    {
        $organic = $counts->where('strength_type', 'organic');
        $lf = $counts->where('strength_type', 'luar_formasi');
        $nonOrganic = $counts->where('strength_type', '!=', 'organic');

        return (object) [
            'name' => $name,
            'organicMale' => $organic->where('gender_id', 1)->sum('total'),
            'organicFemale' => $organic->where('gender_id', 2)->sum('total'),
            'organicTotal' => $organic->sum('total'),
            'lfMale' => $lf->where('gender_id', 1)->sum('total'),
            'lfFemale' => $lf->where('gender_id', 2)->sum('total'),
            'nonOrganicMale' => $nonOrganic->where('gender_id', 1)->sum('total'),
            'nonOrganicFemale' => $nonOrganic->where('gender_id', 2)->sum('total'),
            'male' => $counts->where('gender_id', 1)->sum('total'),
            'female' => $counts->where('gender_id', 2)->sum('total'),
            'total' => $counts->sum('total'),
        ];
    }

    private function sumRows(Collection $rows): object
    {
        $fields = ['organicMale', 'organicFemale', 'organicTotal', 'lfMale', 'lfFemale', 'nonOrganicMale', 'nonOrganicFemale', 'male', 'female', 'total'];

        return (object) collect($fields)->mapWithKeys(fn ($field) => [$field => $rows->sum($field)])->all();
    }

      public function download()
    {
        $rekap = $this->getRekapRankMP();

        $pdf = Pdf::loadView('pdf.monthly112_pdf', [
            'filterLabel' => $this->filterLabel(),
            'rekapBranches' => $rekap['branches'],
            'grandTotal'    => $rekap['grandTotal'],
            'headSlot'      => 'Bentuk Pers-112.1',
        ]);

        $pdf->setPaper('a4', 'landscape')->setOption('isFontSubsettingEnabled', true);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_112.pdf', ['Content-Type' => 'application/pdf']);
    }

        
    
    
    

public function exportExcel()
{
    $rekap = $this->getRekapRankMP();

    // $rekap['branches'] => collection per branch (array of ['branch','rows','total'])
    // $rekap['grandTotal'] => object grand totals

    return Excel::download(
        new Monthly112Export($rekap['branches'], $rekap['grandTotal'], 'Bentuk Pers-112.1'),
        'Monthly_112.xlsx'
    );
}









    public function render()
    {
        $rekap = $this->getRekapRankMP();

        return view('livewire.monthly112', [
            ...$this->strengthFilterData(),
            'rekapBranches' => $rekap['branches'],
            'grandTotal'    => $rekap['grandTotal'],
            'headSlot'      => 'Bentuk Pers-112.1',
        ]);
    }
}
