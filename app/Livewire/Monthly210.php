<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Personel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Monthly210 extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-210',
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
    $janda  = 0;
    $duda   = 0;
    $suami  = 0;
    $istri  = 0;
    $anak   = 0;

    foreach ($data as $genderId => $maritals) {
        foreach ($maritals as $maritalId => $info) {
            $count   = $info['total'] ?? 0;
            $children = $info['children'] ?? 0;

            $anak += $children;

            if ($genderId == 1) {
                $male += $count;
                if ($maritalId == 3 || $maritalId == 4) $duda += $count;
                if ($maritalId == 2) $istri += $count;
            } elseif ($genderId == 2) {
                $female += $count;
                if ($maritalId == 3 || $maritalId == 4) $janda += $count;
                if ($maritalId == 2) $suami += $count;
            }
        }
    }

    return (object)[
        'name'              => $name,
        'male'              => $male,
        'female'            => $female,
        'total'             => $male + $female,
        'janda'             => $janda,
        'duda'              => $duda,
        'total_duda_janda'  => $janda + $duda,
        'suami'             => $suami,
        'istri'             => $istri,
        'total_suami_istri' => $suami + $istri,
        'anak'              => $anak, // <-- jumlah anak masuk sini
        'total_laki'        => $male,
        'total_perempuan'   => $female,
        'total_orang'      => $male + $female,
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
    $rekap = $this->getRekapRankMP(); // ambil data rekap per rank
    $total = [
        'male' => 0,
        'female' => 0,
        'total_person' => 0,
        'janda' => 0,
        'duda' => 0,
        'total_duda_janda' => 0,
        'suami' => 0,
        'istri' => 0,
        'total_suami_istri' => 0,
        'anak' => 0,
        'total_laki' => 0,
        'total_perempuan' => 0,
        'total_orang' => 0,
    ];

    foreach ($rekap as $row) {
        $total['male']               += $row->male;
        $total['female']             += $row->female;
        $total['total_person']       += $row->total;
        $total['janda']              += $row->janda;
        $total['duda']               += $row->duda;
        $total['total_duda_janda']   += $row->total_duda_janda;
        $total['suami']              += $row->suami;
        $total['istri']              += $row->istri;
        $total['total_suami_istri'] += $row->total_suami_istri;
        $total['anak']               += $row->anak;
        $total['total_laki']         += $row->total_laki;
        $total['total_perempuan']    += $row->total_perempuan;
        $total['total_orang']        += $row->total_orang;
    }

    return (object) $total;
}


    public function render()
    {
        return view('livewire.monthly210', [
            'rekapRanks' => $this->getRekapRankMP(),
            'totalKeseluruhan' => $this->getTotalKeseluruhan(), // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
        ]);
    }
}
