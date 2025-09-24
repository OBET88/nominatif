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
 
public function buildRekap($ranks, $rekap, $rekap2, $rekap3)
{
    return $ranks->map(function ($rank) use ($rekap,$rekap2,$rekap3) {

        if ($rank->category_id == 1) {
            $male1   = $rekap->where('rank_id', $rank->id)->where('gender_id', 1)->sum('total');
            $female1 = $rekap->where('rank_id', $rank->id)->where('gender_id', 2)->sum('total');

            $male2 = $female2 = null;
            $male3 = $female3 = null;
        } else {
            $male1   = $rekap->where('rank_id', $rank->id)->where('gender_id', 1)->where('branch_id', 1)->sum('total');
            $female1 = $rekap->where('rank_id', $rank->id)->where('gender_id', 2)->where('branch_id', 1)->sum('total');

            $male2   = $rekap2->where('rank_id', $rank->id)->where('gender_id', 1)->where('branch_id', 2)->sum('total');
            $female2 = $rekap2->where('rank_id', $rank->id)->where('gender_id', 2)->where('branch_id', 2)->sum('total');

            $male3   = $rekap3->where('rank_id', $rank->id)->where('gender_id', 1)->where('branch_id', 3)->sum('total');
            $female3 = $rekap3->where('rank_id', $rank->id)->where('gender_id', 2)->where('branch_id', 3)->sum('total');
        }

        // Hitung nyata
        $nyata1 = $male1 + $female1;
        $nyata2 = $male2 + $female2;
        $nyata3 = $male3 + $female3;

        // Hitung (+/-) hanya untuk Letda & Lettu
        $plusminus1 = in_array($rank->name, ['Letda','Lettu'])
            ? (50 - $nyata1)
            : null;

        return (object)[
            'category_id'   => $rank->category_id,
            'category_name' => $rank->category_name,
            'name'     => $rank->name,
            'male1'    => $male1,
            'female1'  => $female1,
            'nyata1'   => $nyata1,
            'plusminus1' => $plusminus1,
            'male2'    => $male2,
            'female2'  => $female2,
            'total2'   => $nyata2,
            'male3'    => $male3,
            'female3'  => $female3,
            'total3'   => $nyata3,
            'totalall' => $nyata1 + $nyata2 + $nyata3,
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
            'male3'   => $rekapRanks->sum('male3'),
            'female3' => $rekapRanks->sum('female3'),
            'total3'  => $rekapRanks->sum('total3'),
            'totalmale' => $rekapRanks->sum('totalmale'),
            'totalfemale' => $rekapRanks->sum('totalfemale'),
            //'alltotal' => $rekapRanks->sum('alltotal'),
            'tall'  => ( $rekapRanks->sum('male1') +  $rekapRanks->sum('female1')) + ( $rekapRanks->sum('male2') +  $rekapRanks->sum('female2')) + ( $rekapRanks->sum('male3') +  $rekapRanks->sum('female3')),

            
        ];
    }

// Method untuk merender komponen Livewire
public function render()
 {

      

    $ranks  = $this->getRanks();
    $rekap  = $this->getRekapPersonel();
    $rekap2  = $this->getRekapPersonel(2);
    $rekap3  = $this->getRekapPersonel(3);

    $rekapRanks = $this->buildRekap($ranks, $rekap, $rekap2, $rekap3);

    $grandTotals = $this->getGrandTotals($rekapRanks);
        

        $grandTotals = $this->getGrandTotals($rekapRanks);
        return view('livewire.rekap-pangkat-matra', [
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);
    }




}
