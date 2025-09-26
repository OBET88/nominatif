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
    return Rank::select('ranks.id', 'ranks.name', 'ranks.category_id', 'ranks.dsp_ad', 'ranks.dsp_al','ranks.dsp_au', 'ranks.dsp_pns', 'categories.name as category_name')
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
        $nyata1letnan = $male1 + $female1;


        $nyata2 = $male2 + $female2;
        $nyata3 = $male3 + $female3;

        $plusminus1 = null;
        $plusminus1letnan = null;

        
        $plusminus2 = null;
        // $plusminus3 = null;

        // Jika Lettu → gabungkan dengan Letda
        if ($rank->name === 'Lettu') {
            $letda = $rank->firstWhere('name', 'Letda');

            $nyataLetda = $letda ? (
                $rekap->where('rank_id', $letda->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total')
            ) : 0;

            $nyata1letnan = $nyata1letnan + $nyataLetda;

            // DSP tetap 50 (gabungan Lettu + Letda)
            $plusminus1letnan = $rank->dsp_ad - $nyata1letnan;
        }

        // Jika Letda → kosongkan biar tidak tampil
        if ($rank->name === 'Letda') {
            $nyata1letnan = null;
            $plusminus1letnan = null;
        }


        // Jika Peltu → gabungkan dengan Pelda & Serma
        $nyata1peltuserma = null;
        $plusminus1peltuserma = null;

        if ($rank->name === 'Peltu') {
            $peltu = $rank->firstWhere('name', 'Peltu');
            $pelda = $rank->firstWhere('name', 'Pelda');
            $serma = $rank->firstWhere('name', 'Serma');

            $nyataPeltu = $peltu ? $rekap->where('rank_id', $peltu->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataPelda = $pelda ? $rekap->where('rank_id', $pelda->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataSerma = $serma ? $rekap->where('rank_id', $serma->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata1peltuserma = $nyataPeltu + $nyataPelda + $nyataSerma;

            // DSP sesuai aturan
            $plusminus1peltuserma = $rank->dsp_ad - $nyata1peltuserma;
        }

        // Jika Pelda atau Serma → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Pelda', 'Serma'])) {
            $nyata1peltuserma = null;
            $plusminus1peltuserma = null;
        }



        // Jika serda-serka → gabungkan dengan Pelda & Serma
        $nyata1serdaserka = null;
        $plusminus1serdaserka = null;

        if ($rank->name === 'Serka') {
            $serka = $rank->firstWhere('name', 'Serka');
            $sertu = $rank->firstWhere('name', 'Sertu');
            $serda = $rank->firstWhere('name', 'Serda');

            $nyataSerka = $serka ? $rekap->where('rank_id', $serka->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataSertu = $sertu ? $rekap->where('rank_id', $sertu->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataSerda = $serda ? $rekap->where('rank_id', $serda->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata1serdaserka = $nyataSerka + $nyataSertu + $nyataSerda;

            // DSP sesuai aturan
            $plusminus1serdaserka = $rank->dsp_ad - $nyata1serdaserka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Sertu', 'Serda'])) {
            $nyata1serdaserka = null;
            $plusminus1serdaserka = null;
        }



         // Jika kopda-kopka → gabungkan dengan Kopka & Koptu
        $nyata1kopdakopka = null;
        $plusminus1kopdakopka = null;

        if ($rank->name === 'Kopka') {
            $kopka = $rank->firstWhere('name', 'Kopka');
            $koptu = $rank->firstWhere('name', 'Koptu');
            $kopda = $rank->firstWhere('name', 'Kopda');

            $nyataKopka = $kopka ? $rekap->where('rank_id', $kopka->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataKoptu = $koptu ? $rekap->where('rank_id', $koptu->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataKopda = $kopda ? $rekap->where('rank_id', $kopda->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata1kopdakopka = $nyataKopka + $nyataKoptu + $nyataKopda;

            // DSP sesuai aturan
            $plusminus1kopdakopka = $rank->dsp_ad - $nyata1kopdakopka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Koptu', 'Kopda'])) {
            $nyata1kopdakopka = null;
            $plusminus1kopdakopka = null;
        }



         // Jika prada-praka → gabungkan dengan Prada & Pratu
        $nyata1pradapraka = null;
        $plusminus1pradapraka = null;
        

        if ($rank->name === 'Praka') {
            $praka = $rank->firstWhere('name', 'Praka');
            $pratu = $rank->firstWhere('name', 'Pratu');
            $prada = $rank->firstWhere('name', 'Prada');

            $nyataPraka = $praka ? $rekap->where('rank_id', $praka->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataPratu = $pratu ? $rekap->where('rank_id', $pratu->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;
            $nyataPrada = $prada ? $rekap->where('rank_id', $prada->id)->whereIn('gender_id', [1,2])->where('branch_id', 1)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata1pradapraka = $nyataPraka + $nyataPratu + $nyataPrada;

            // DSP sesuai aturan
            $plusminus1pradapraka = $rank->dsp_ad - $nyata1pradapraka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Pratu', 'Prada'])) {
            $nyata1pradapraka = null;
            $plusminus1pradapraka= null;
        }

       


        return (object)[
            'category_id'   => $rank->category_id,
            'category_name' => $rank->category_name,
            
            'dsp_ad'    => $rank->dsp_ad,
            'name'     => $rank->name,
            'male1'    => $male1,
            'female1'  => $female1,
            'nyata1'   => $nyata1,
            'nyata1letnan'   => $nyata1letnan,
            'plusminus1' => $plusminus1,
            'plusminus1letnan' => $plusminus1letnan,
            'nyata1peltuserma'   => $nyata1peltuserma,
            'plusminus1peltuserma' => $plusminus1peltuserma,
            'nyata1serdaserka'   => $nyata1serdaserka,
            'plusminus1serdaserka' => $plusminus1serdaserka,
            'nyata1kopdakopka'   => $nyata1kopdakopka,
            'plusminus1kopdakopka' => $plusminus1kopdakopka, 
            'nyata1pradapraka'   => $nyata1pradapraka,
            'plusminus1pradapraka' => $plusminus1pradapraka, 

            'male2'    => $male2,
            'female2'  => $female2,
            'nyata2'   => $nyata2,
            'plusminus2' => $plusminus2,
            'male3'    => $male3,
            'female3'  => $female3,
            'total3'   => $nyata3,
           // 'totalall' => $nyata1 + $nyata2 + $nyata3,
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
