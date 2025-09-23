<?php

namespace App\Livewire;

use App\Models\category;
use App\Models\Rank;
use App\Models\Personel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class RekapPangkatMatra extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-212',
    ])]



// Method untuk mendapatkan data rekap personel berdasarkan pangkat dan jenis kelamin
public function getRanks()
{
    return Rank::select('ranks.id', 'ranks.name', 'ranks.category_id', 'categories.name as category_name')
        ->join('categories', 'categories.id', '=', 'ranks.category_id')
        ->orderBy('ranks.id')
        ->get();
}


// Method untuk mendapatkan rekap personel berdasarkan pangkat dan jenis kelamin untuk cabang tertentu
public function getRekapPersonel()
{
    return Personel::select(
            'rank_id',
            'gender_id',
            'branch_id',
            DB::raw('COUNT(*) as total')
        )
        ->where('is_status', 'active')
        ->groupBy('rank_id', 'gender_id', 'branch_id')
        ->get();
}



// Method untuk membangun data rekap dalam format yang mudah digunakan
 public function buildRekap($ranks, $rekap, $rekap2)
{
    return $ranks->map(function ($rank) use ($rekap,$rekap2) {
        // Kalau category_id = 1 → tanpa filter branch (ambil semua)
        if ($rank->category_id == 1) {
            $male1   = $rekap->where('rank_id', $rank->id)->where('gender_id', 1)->sum('total');
            $female1 = $rekap->where('rank_id', $rank->id)->where('gender_id', 2)->sum('total');

            $male2 = $female2 = null; // tidak dipakai
        } else {
            // Kalau category_id != 1 → filter per branch_id
            $male1   = $rekap->where('rank_id', $rank->id)->where('gender_id', 1)->where('branch_id', 1)->sum('total');
            $female1 = $rekap->where('rank_id', $rank->id)->where('gender_id', 2)->where('branch_id', 1)->sum('total');

            $male2   = $rekap2->where('rank_id', $rank->id)->where('gender_id', 1)->where('branch_id', 2)->sum('total');
            $female2 = $rekap2->where('rank_id', $rank->id)->where('gender_id', 2)->where('branch_id', 2)->sum('total');
        }

        return (object)[
            'category_id'   => $rank->category_id,
            'category_name' => $rank->category_name,
            'name'     => $rank->name,
            'male1'    => $male1,
            'female1'  => $female1,
            'total1'   => $male1 + $female1,
            'male2'    => $male2,
            'female2'  => $female2,
            'total2'   => $male2 + $female2,
        ];
    });
}



        // Hitung total keseluruhan (sum male4, female4, male5, female5)
    public function getGrandTotals($rekapRanks)
    {
        return (object)[
            'male1'   => $rekapRanks->sum('male1'),
            'female1' => $rekapRanks->sum('female1'),
            'total1'  => $rekapRanks->sum('total1'),
            'male2'   => $rekapRanks->sum('male2'),
            'female2' => $rekapRanks->sum('female2'),
            'total2'  => $rekapRanks->sum('total2'),
            'totalmale' => $rekapRanks->sum('totalmale'),
            'totalfemale' => $rekapRanks->sum('totalfemale'),
            'alltotal' => $rekapRanks->sum('alltotal'),
        ];
    }

// Method untuk merender komponen Livewire
public function render()
 {

      

    $ranks  = $this->getRanks();
    $rekap  = $this->getRekapPersonel();
    $rekap2  = $this->getRekapPersonel(2);

    $rekapRanks = $this->buildRekap($ranks, $rekap, $rekap2);

    $grandTotals = $this->getGrandTotals($rekapRanks);
        

        $grandTotals = $this->getGrandTotals($rekapRanks);
        return view('livewire.rekap-pangkat-matra', [
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);
    }




}
