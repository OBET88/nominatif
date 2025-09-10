<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Personel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Monthly110 extends Component
{

     #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-110.1',
    ])]


public function getRekapRankMP()
{
    $agg = Personel::select(
            'personels.rank_id',
            'positions.status',
            'personels.gender_id',
            DB::raw('COUNT(*) as total')
        )
        ->join('positions', 'positions.id', '=', 'personels.position_id')
        ->groupBy('personels.rank_id', 'positions.status', 'personels.gender_id')
        ->get();

    $ranks = Rank::orderBy('id')->get();

    $map = [];
    foreach ($agg as $row) {
        $map[$row->rank_id][$row->status][$row->gender_id] = $row->total;
    }

    $out = collect();
    foreach ($ranks as $rank) {
        if ($rank->id <= 4) {
            // Rank dengan status M
            $laki = $map[$rank->id]['M'][1] ?? 0;   // gender_id 1 = laki-laki
            $perempuan = $map[$rank->id]['M'][2] ?? 0; // gender_id 2 = perempuan

            $out->push((object)[
                'name'   => $rank->name . ' (M)',
                'male'   => $laki,
                'female' => $perempuan,
                'total'  => $laki + $perempuan,
            ]);

            // Rank dengan status P
            $laki = $map[$rank->id]['P'][1] ?? 0;
            $perempuan = $map[$rank->id]['P'][2] ?? 0;

            $out->push((object)[
                'name'   => $rank->name . ' (P)',
                'male'   => $laki,
                'female' => $perempuan,
                'total'  => $laki + $perempuan,
            ]);
        } else {
            // Rank lain tanpa status
            $laki = ($map[$rank->id]['M'][1] ?? 0) + ($map[$rank->id]['P'][1] ?? 0);
            $perempuan = ($map[$rank->id]['M'][2] ?? 0) + ($map[$rank->id]['P'][2] ?? 0);

            $out->push((object)[
                'name'   => $rank->name,
                'male'   => $laki,
                'female' => $perempuan,
                'total'  => $laki + $perempuan,
            ]);
        }
    }

    return $out;
}






public function render()
{
    return view('livewire.monthly110', [
        'rekapRanks' => $this->getRekapRankMP(),
        'headSlot' => 'Bentuk Pers-110.1',
    ]);
}


}
