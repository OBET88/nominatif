<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\Snappy\Facades\SnappyPdf;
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
    $agg = $this->countedPersonel()->select(
            'personels.branch_id',
            'personels.rank_id',
            'positions.status',
            'personels.gender_id',
            DB::raw('COUNT(*) as total')
        )
        ->leftJoin('positions', 'positions.id', '=', 'personels.position_id')
        ->groupBy(
            'personels.branch_id',
            'personels.rank_id',
            'positions.status',
            'personels.gender_id'
        )
        ->get();


    $ranks    = Rank::where('category_id', 2)->orderBy('id')->get();
    $branches = Branch::where('id', '<', 4)->orderBy('id')->get();

    $map = [];

    foreach ($agg as $row) {
        // misal: kalau kamu punya field 'is_military', bisa ubah jadi:
        // $status = $row->is_military ? 'M' : 'P';
        // untuk sekarang, kita asumsikan semua status 'M'
        $status = 'M';

        if (!isset($map[$row->branch_id][$row->rank_id][$status][$row->gender_id])) {
            $map[$row->branch_id][$row->rank_id][$status][$row->gender_id] = 0;
        }

        $map[$row->branch_id][$row->rank_id][$status][$row->gender_id] += $row->total;
    }

    $out = collect();

    // grand total sederhana
    $grandTotal = [
        'male' => 0,
        'female' => 0,
        'total_person' => 0,
    ];

    foreach ($branches as $branch) {
        $branchRows = collect();

        foreach ($ranks as $rank) {
            if ($rank->id <= 4) {
                $branchRows->push($this->buildRow(
                    $rank->name . ' (M)',
                    $map[$branch->id][$rank->id]['M'] ?? []
                ));
                $branchRows->push($this->buildRow(
                    $rank->name . ' (P)',
                    $map[$branch->id][$rank->id]['P'] ?? []
                ));
            } else {
                $combined = $this->combineStatus(
                    $map[$branch->id][$rank->id]['M'] ?? [],
                    $map[$branch->id][$rank->id]['P'] ?? []
                );
                $branchRows->push($this->buildRow($rank->name, $combined));
            }
        }

        // hitung total per branch
        $branchTotal = [
            'male' => 0,
            'female' => 0,
            'total' => 0,
        ];

        foreach ($branchRows as $row) {
            $branchTotal['male']   += $row->male;
            $branchTotal['female'] += $row->female;
            $branchTotal['total']  += $row->total;
        }

        // tambahkan ke grand total
        $grandTotal['male']         += $branchTotal['male'];
        $grandTotal['female']       += $branchTotal['female'];
        $grandTotal['total_person'] += $branchTotal['total'];

        $out->push([
            'branch' => $branch->name,
            'rows'   => $branchRows,
            'total'  => (object) $branchTotal,
        ]);
    }

    return [
        'branches'   => $out,
        'grandTotal' => (object) $grandTotal,
    ];
}


    private function buildRow($name, $data)
    {
        $male   = $data[1] ?? 0; // gender_id 1 = laki
        $female = $data[2] ?? 0; // gender_id 2 = perempuan

        return (object)[
            'name'   => $name,
            'male'   => $male,
            'female' => $female,
            'total'  => $male + $female,
        ];
    }

    private function combineStatus($m, $p)
    {
        // cukup gabungkan total pria/wanita
        $combined = [];
        foreach ([$m, $p] as $statusData) {
            foreach ($statusData as $genderId => $count) {
                if (!isset($combined[$genderId])) {
                    $combined[$genderId] = 0;
                }
                $combined[$genderId] += $count;
            }
        }
        return $combined;
    }


      public function download()
    {
        $rekap = $this->getRekapRankMP();

        $pdf = SnappyPdf::loadView('pdf.monthly112_pdf', [
            'filterLabel' => $this->filterLabel(),
            'rekapBranches' => $rekap['branches'],
            'grandTotal'    => $rekap['grandTotal'],
            'headSlot'      => 'Bentuk Pers-112.1',
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_112.pdf');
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
