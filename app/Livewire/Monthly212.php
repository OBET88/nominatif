<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Personel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Monthly212 extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-212',
    ])]

public function getRekapRankMP()
{
    $agg = Personel::select(
            'personels.rank_id',
            'positions.status',
            'personels.gender_id',
            'personels.marital_status_id',
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(personels.children) as children') // <-- jumlah anak
        )
        ->leftJoin('positions', 'positions.id', '=', 'personels.position_id')
         ->where('personels.branch_id', 4) // <-- filter khusus branch_id = 4
        ->groupBy(
            'personels.rank_id',
            'positions.status',
            'personels.gender_id',
            'personels.marital_status_id'
        )
        ->get();

    $ranks = Rank::where('category_id',1)->orderBy('id')->get();

    $map = [];
    foreach ($agg as $row) {
        if (!isset($map[$row->rank_id][$row->status])) {
            $map[$row->rank_id][$row->status] = [];
        }
        if (!isset($map[$row->rank_id][$row->status][$row->gender_id])) {
            $map[$row->rank_id][$row->status][$row->gender_id] = [];
        }
        if (!isset($map[$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id])) {
            $map[$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id] = [
                'total'    => 0,
                'children' => 0,
            ];
        }

        $map[$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id]['total']    += $row->total;
        $map[$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id]['children'] += $row->children;
    }

    $out = collect();
    foreach ($ranks as $rank) {
        if ($rank->id <= 4) {
            $out->push($this->buildRow($rank->name . ' (M)', $map[$rank->id]['M'] ?? []));
            $out->push($this->buildRow($rank->name . ' (P)', $map[$rank->id]['P'] ?? []));
        } else {
            $combined = $this->combineStatus($map[$rank->id]['M'] ?? [], $map[$rank->id]['P'] ?? []);
            $out->push($this->buildRow($rank->name, $combined));
        }
    }

    return $out;
}

private function buildRow($name, $data)
{
    $male   = 0;
    $female = 0;

    foreach ($data as $genderId => $maritals) {
        foreach ($maritals as $maritalId => $info) {
            $count = $info['total'] ?? 0;
            if ($genderId == 1) {
                $male += $count;
            } elseif ($genderId == 2) {
                $female += $count;
            }
        }
    }

    return (object)[
        'name'   => $name,
        'male'   => $male,
        'female' => $female,
        'total'  => $male + $female,
    ];
}






private function combineStatus($m, $p)
{
    $combined = [];

    foreach ([$m, $p] as $statusData) {
        foreach ($statusData as $genderId => $maritals) {
    foreach ($maritals as $maritalId => $info) { // rename $count -> $info
        if (!isset($combined[$genderId])) {
            $combined[$genderId] = [];
        }
        if (!isset($combined[$genderId][$maritalId])) {
            $combined[$genderId][$maritalId] = [
                'total'    => 0,
                'children' => 0,
            ];
        }
        $combined[$genderId][$maritalId]['total']    += $info['total'] ?? 0;
        $combined[$genderId][$maritalId]['children'] += $info['children'] ?? 0;
    }
}

    }

    return $combined;
}

public function getTotalKeseluruhan()
{
    $rekap = $this->getRekapRankMP();
    $total = [
        'male'   => 0,
        'female' => 0,
        'total'  => 0,
    ];

    foreach ($rekap as $row) {
        $total['male']   += $row->male;
        $total['female'] += $row->female;
        $total['total']  += $row->total;
    }

    return (object) $total;
}



    public function render()
    {
        return view('livewire.monthly212', [
            'rekapRanks' => $this->getRekapRankMP(),
            'totalKeseluruhan' => $this->getTotalKeseluruhan(), // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
        ]);
    }
}
