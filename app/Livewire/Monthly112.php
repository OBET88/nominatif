<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Personel;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Monthly112 extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-112.1',
    ])]

    public function getRekapRankMP()
    {
        $agg = Personel::select(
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
            if (!isset($map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id])) {
                $map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id] = 0;
            }
            $map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id] += $row->total;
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

            // hitung total per branch (pria/wanita/total saja)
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

    public function render()
    {
        $rekap = $this->getRekapRankMP();

        return view('livewire.monthly112', [
            'rekapBranches' => $rekap['branches'],
            'grandTotal'    => $rekap['grandTotal'],
            'headSlot'      => 'Bentuk Pers-112.1',
        ]);
    }
}
