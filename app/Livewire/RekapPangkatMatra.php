<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\RekapPangkatMatraExport;
use Maatwebsite\Excel\Facades\Excel;

class RekapPangkatMatra extends Component
{
    use FiltersReportStrengthTypes;

    //  public $rekapRanks;
    // public $grandTotals;

    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-212',
    ])]



// Method untuk mendapatkan data rekap personel berdasarkan pangkat dan jenis kelamin
public function getRanks()
{
    return Rank::select('ranks.id', 'ranks.name', 'ranks.category_id', 'ranks.dsp_ad', 'ranks.dsp_al','ranks.dsp_au', 'ranks.dsp_pns', 'categories.name as category_name')
        ->join('categories', 'categories.id', '=', 'ranks.category_id')
        ->where('ranks.code', 'not like', 'PPPK-%')
        ->orderBy('ranks.id')
        ->get();
}


// Method untuk mendapatkan rekap personel berdasarkan pangkat dan jenis kelamin untuk cabang tertentu
public function getRekapPersonel()
{
    return $this->countedPersonel()->select(
            'rank_id',
            'gender_id',
            'branch_id',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('rank_id', 'gender_id', 'branch_id')
        ->get();
}



// Method untuk membangun data rekap dalam format yang mudah digunakan
 
public function buildRekap($ranks, $rekap, $rekap2, $rekap3)
{
    $matraIds = \App\Models\Branch::whereIn('name', ['TNI AD', 'TNI AL', 'TNI AU'])->pluck('id', 'name');
    $adId = $matraIds->get('TNI AD');
    $alId = $matraIds->get('TNI AL');
    $auId = $matraIds->get('TNI AU');
    $pnsBranchIds = \App\Models\Branch::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
        ->where('name', '!=', 'PPPK')->pluck('id');
    $pnsCounts = $rekap->whereIn('branch_id', $pnsBranchIds);

    return $ranks->map(function ($rank) use ($ranks, $rekap, $rekap2, $rekap3, $adId, $alId, $auId, $pnsCounts) {

        if ($rank->category_name === 'PNS') {
            $male1   = $pnsCounts->where('rank_id', $rank->id)->where('gender_id', 1)->sum('total');
            $female1 = $pnsCounts->where('rank_id', $rank->id)->where('gender_id', 2)->sum('total');

            $male2 = $female2 = null;
            $male3 = $female3 = null;
           
        } else {
            $male1   = $rekap->where('rank_id', $rank->id)->where('gender_id', 1)->whereStrict('branch_id', $adId)->sum('total');
            $female1 = $rekap->where('rank_id', $rank->id)->where('gender_id', 2)->whereStrict('branch_id', $adId)->sum('total');

            $male2   = $rekap2->where('rank_id', $rank->id)->where('gender_id', 1)->whereStrict('branch_id', $alId)->sum('total');
            $female2 = $rekap2->where('rank_id', $rank->id)->where('gender_id', 2)->whereStrict('branch_id', $alId)->sum('total');

            $male3   = $rekap3->where('rank_id', $rank->id)->where('gender_id', 1)->whereStrict('branch_id', $auId)->sum('total');
            $female3 = $rekap3->where('rank_id', $rank->id)->where('gender_id', 2)->whereStrict('branch_id', $auId)->sum('total');
        }


        //--------------------------------- BAG AD/PNS -----------------------------------
        
       // Hitung nyata
        $nyata1 = $male1 + $female1;
        $nyata1letnan = $male1 + $female1;


        // $nyata2 = $male2 + $female2;
        // $nyata3 = $male3 + $female3;

        $plusminus1 = null;
        $plusminus1letnan = null;

        
        // $plusminus2 = null;
        // $plusminus3 = null;

           // --------------------------------- khusus PNS III/d & III/c -----------------------------------
$nyata1pns = null;
$plusminus1pns = null;

if ($rank->category_name === 'PNS' && $rank->name === 'III/d') {
    $iiid = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'III/d');
    $iiic = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'III/c');

    $nyataIIID = $iiid ? $pnsCounts->where('rank_id', $iiid->id)->whereIn('gender_id', [1,2])->sum('total') : 0;
    $nyataIIIC = $iiic ? $pnsCounts->where('rank_id', $iiic->id)->whereIn('gender_id', [1,2])->sum('total') : 0;

    // total gabungan
    $nyata1pns = $nyataIIID + $nyataIIIC;

    // DSP gabungan (kalau aturannya ditotal, berarti ditotal juga)
    $dspGabungan = ($iiid ? $iiid->dsp_pns : 0) + ($iiic ? $iiic->dsp_pns : 0);
    $plusminus1pns = $dspGabungan - $nyata1pns;
}

// kalau III/c → kosongkan biar tidak muncul dobel
if ($rank->category_name === 'PNS' && $rank->name === 'III/c') {
    $nyata1pns = null;
    $plusminus1pns = null;
}

           // --------------------------------- khusus PNS II/d & II/c -----------------------------------
$nyata2pns = null;
$plusminus2pns = null;

if ($rank->category_name === 'PNS' && $rank->name === 'II/d') {
    $iid = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'II/d');
    $iic = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'II/c');

    $nyataIID = $iid ? $pnsCounts->where('rank_id', $iid->id)->whereIn('gender_id', [1,2])->sum('total') : 0;
    $nyataIIC = $iic ? $pnsCounts->where('rank_id', $iic->id)->whereIn('gender_id', [1,2])->sum('total') : 0;

    // total gabungan
    $nyata2pns = $nyataIID + $nyataIIC;

    // DSP gabungan (kalau aturannya ditotal, berarti ditotal juga)
    $dspGabungan2 = ($iid ? $iid->dsp_pns : 0) + ($iic ? $iic->dsp_pns : 0);
    $plusminus2pns = $dspGabungan2 - $nyata2pns;
}

// kalau II/c → kosongkan biar tidak muncul dobel
if ($rank->category_name === 'PNS' && $rank->name === 'II/c') {
    $nyata2pns = null;
    $plusminus2pns = null;
}

        // Jika Lettu → gabungkan dengan Letda
        if ($rank->name === 'Lettu') {
            $letda = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Letda');

            $nyataLetda = $letda ? (
                $rekap->where('rank_id', $letda->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total')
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
            $peltu = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Peltu');
            $pelda = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Pelda');
            $serma = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serma');

            $nyataPeltu = $peltu ? $rekap->where('rank_id', $peltu->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataPelda = $pelda ? $rekap->where('rank_id', $pelda->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataSerma = $serma ? $rekap->where('rank_id', $serma->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;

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
            $serka = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serka');
            $sertu = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Sertu');
            $serda = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serda');

            $nyataSerka = $serka ? $rekap->where('rank_id', $serka->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataSertu = $sertu ? $rekap->where('rank_id', $sertu->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataSerda = $serda ? $rekap->where('rank_id', $serda->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;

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
            $kopka = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Kopka');
            $koptu = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Koptu');
            $kopda = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Kopda');

            $nyataKopka = $kopka ? $rekap->where('rank_id', $kopka->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataKoptu = $koptu ? $rekap->where('rank_id', $koptu->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataKopda = $kopda ? $rekap->where('rank_id', $kopda->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;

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
            $praka = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Praka');
            $pratu = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Pratu');
            $prada = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Prada');

            $nyataPraka = $praka ? $rekap->where('rank_id', $praka->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataPratu = $pratu ? $rekap->where('rank_id', $pratu->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;
            $nyataPrada = $prada ? $rekap->where('rank_id', $prada->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $adId)->sum('total') : 0;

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

     
        $dsp = $rank->category_name === 'PNS' ? $rank->dsp_pns : $rank->dsp_ad;
         $plusminus1 = $dsp - $nyata1;

    

 //--------------------------------- BAG AL -----------------------------------
       // Hitung nyata
        $nyata2 = $male2 + $female2;
        $nyata2letnan = $male2 + $female2;


        // $nyata2 = $male2 + $female2;
        // $nyata3 = $male3 + $female3;

        $plusminus2 = null;
        $plusminus2letnan = null;

        
        // $plusminus2 = null;
        // $plusminus3 = null;

        // Jika Lettu → gabungkan dengan Letda
        if ($rank->name === 'Lettu') {
            $letda2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Letda');

            $nyataLetda2 = $letda2 ? (
                $rekap2->where('rank_id', $letda2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total')
            ) : 0;

            $nyata2letnan = $nyata2letnan + $nyataLetda2;

            // DSP tetap 50 (gabungan Lettu + Letda)
            $plusminus2letnan = $rank->dsp_al - $nyata2letnan;
        }

        // Jika Letda → kosongkan biar tidak tampil
        if ($rank->name === 'Letda') {
            $nyata2letnan = null;
            $plusminus2letnan = null;
        }


        // Jika Peltu → gabungkan dengan Pelda & Serma
        $nyata2peltuserma = null;
        $plusminus2peltuserma = null;

        if ($rank->name === 'Peltu') {
            $peltu2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Peltu');
            $pelda2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Pelda');
            $serma2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serma');

            $nyataPeltu2 = $peltu2 ? $rekap2->where('rank_id', $peltu2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataPelda2 = $pelda2 ? $rekap2->where('rank_id', $pelda2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataSerma2 = $serma2 ? $rekap2->where('rank_id', $serma2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata2peltuserma = $nyataPeltu2 + $nyataPelda2 + $nyataSerma2;

            // DSP sesuai aturan
            $plusminus2peltuserma = $rank->dsp_al - $nyata2peltuserma;
        }

        // Jika Pelda atau Serma → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Pelda', 'Serma'])) {
            $nyata2peltuserma = null;
            $plusminus2peltuserma = null;
        }



        // Jika serda-serka → gabungkan dengan Pelda & Serma
        $nyata2serdaserka = null;
        $plusminus2serdaserka = null;

        if ($rank->name === 'Serka') {
            $serka2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serka');
            $sertu2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Sertu');
            $serda2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serda');

            $nyataSerka2 = $serka2 ? $rekap2->where('rank_id', $serka2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataSertu2 = $sertu2 ? $rekap2->where('rank_id', $sertu2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataSerda2 = $serda2 ? $rekap2->where('rank_id', $serda2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata2serdaserka = $nyataSerka2 + $nyataSertu2 + $nyataSerda2;

            // DSP sesuai aturan
            $plusminus2serdaserka = $rank->dsp_al - $nyata2serdaserka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Sertu', 'Serda'])) {
            $nyata2serdaserka = null;
            $plusminus2serdaserka = null;
        }



         // Jika kopda-kopka → gabungkan dengan Kopka & Koptu
        $nyata2kopdakopka = null;
        $plusminus2kopdakopka = null;

        if ($rank->name === 'Kopka') {
            $kopka2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Kopka');
            $koptu2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Koptu');
            $kopda2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Kopda');

            $nyataKopka2 = $kopka2 ? $rekap2->where('rank_id', $kopka2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataKoptu2 = $koptu2 ? $rekap2->where('rank_id', $koptu2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataKopda2 = $kopda2 ? $rekap2->where('rank_id', $kopda2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata2kopdakopka = $nyataKopka2 + $nyataKoptu2 + $nyataKopda2;

            // DSP sesuai aturan
            $plusminus2kopdakopka = $rank->dsp_al - $nyata2kopdakopka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Koptu', 'Kopda'])) {
            $nyata2kopdakopka = null;
            $plusminus2kopdakopka = null;
        }



         // Jika prada-praka → gabungkan dengan Prada & Pratu
        $nyata2pradapraka = null;
        $plusminus2pradapraka = null;
        

        if ($rank->name === 'Praka') {
            $praka2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Praka');
            $pratu2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Pratu');
            $prada2 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Prada');

            $nyataPraka2 = $praka2 ? $rekap2->where('rank_id', $praka2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataPratu2 = $pratu2 ? $rekap2->where('rank_id', $pratu2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;
            $nyataPrada2 = $prada2 ? $rekap2->where('rank_id', $prada2->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $alId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata2pradapraka = $nyataPraka2 + $nyataPratu2 + $nyataPrada2;

            // DSP sesuai aturan
            $plusminus2pradapraka = $rank->dsp_al - $nyata2pradapraka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Pratu', 'Prada'])) {
            $nyata2pradapraka = null;
            $plusminus2pradapraka= null;
        }

             $plusminus2 = $rank->dsp_al - $nyata2;


        //--------------------------------- BAG AU -----------------------------------
       // Hitung nyata
        $nyata3 = $male3 + $female3;
        $nyata3letnan = $male3 + $female3;


        

        $plusminus3 = null;
        $plusminus3letnan = null;

        
       

        // Jika Lettu → gabungkan dengan Letda
        if ($rank->name === 'Lettu') {
            $letda3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Letda');

            $nyataLetda3 = $letda3 ? (
                $rekap3->where('rank_id', $letda3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total')
            ) : 0;

            $nyata3letnan = $nyata3letnan + $nyataLetda3;

            // DSP tetap 50 (gabungan Lettu + Letda)
            $plusminus3letnan = $rank->dsp_au - $nyata3letnan;
        }

        // Jika Letda → kosongkan biar tidak tampil
        if ($rank->name === 'Letda') {
            $nyata3letnan = null;
            $plusminus3letnan = null;
        }


        // Jika Peltu → gabungkan dengan Pelda & Serma
        $nyata3peltuserma = null;
        $plusminus3peltuserma = null;

        if ($rank->name === 'Peltu') {
            $peltu3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Peltu');
            $pelda3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Pelda');
            $serma3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serma');

            $nyataPeltu3 = $peltu3 ? $rekap3->where('rank_id', $peltu3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataPelda3 = $pelda3 ? $rekap3->where('rank_id', $pelda3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataSerma3 = $serma3 ? $rekap3->where('rank_id', $serma3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata3peltuserma = $nyataPeltu3 + $nyataPelda3 + $nyataSerma3;

            // DSP sesuai aturan
            $plusminus3peltuserma = $rank->dsp_au - $nyata3peltuserma;
        }

        // Jika Pelda atau Serma → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Pelda', 'Serma'])) {
            $nyata3peltuserma = null;
            $plusminus3peltuserma = null;
        }



        // Jika serda-serka → gabungkan dengan Pelda & Serma
        $nyata3serdaserka = null;
        $plusminus3serdaserka = null;

        if ($rank->name === 'Serka') {
            $serka3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serka');
            $sertu3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Sertu');
            $serda3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Serda');

            $nyataSerka3 = $serka3 ? $rekap3->where('rank_id', $serka3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataSertu3 = $sertu3 ? $rekap3->where('rank_id', $sertu3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataSerda3 = $serda3 ? $rekap3->where('rank_id', $serda3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata3serdaserka = $nyataSerka3 + $nyataSertu3 + $nyataSerda3;

            // DSP sesuai aturan
            $plusminus3serdaserka = $rank->dsp_au - $nyata3serdaserka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Sertu', 'Serda'])) {
            $nyata3serdaserka = null;
            $plusminus3serdaserka = null;
        }



         // Jika kopda-kopka → gabungkan dengan Kopka & Koptu
        $nyata3kopdakopka = null;
        $plusminus3kopdakopka = null;

        if ($rank->name === 'Kopka') {
            $kopka3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Kopka');
            $koptu3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Koptu');
            $kopda3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Kopda');

            $nyataKopka3 = $kopka3 ? $rekap3->where('rank_id', $kopka3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataKoptu3 = $koptu3 ? $rekap3->where('rank_id', $koptu3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataKopda3 = $kopda3 ? $rekap3->where('rank_id', $kopda3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata3kopdakopka = $nyataKopka3 + $nyataKoptu3 + $nyataKopda3;

            // DSP sesuai aturan
            $plusminus3kopdakopka = $rank->dsp_au - $nyata3kopdakopka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Koptu', 'Kopda'])) {
            $nyata3kopdakopka = null;
            $plusminus3kopdakopka = null;
        }



         // Jika prada-praka → gabungkan dengan Prada & Pratu
        $nyata3pradapraka = null;
        $plusminus3pradapraka = null;
        

        if ($rank->name === 'Praka') {
            $praka3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Praka');
            $pratu3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Pratu');
            $prada3 = $ranks->where('category_id', $rank->category_id)->firstWhere('name', 'Prada');

            $nyataPraka3 = $praka3 ? $rekap3->where('rank_id', $praka3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataPratu3 = $pratu3 ? $rekap3->where('rank_id', $pratu3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;
            $nyataPrada3 = $prada3 ? $rekap3->where('rank_id', $prada3->id)->whereIn('gender_id', [1,2])->whereStrict('branch_id', $auId)->sum('total') : 0;

            // total gabungan (langsung dihitung ulang, tidak pakai nilai lama)
            $nyata3pradapraka = $nyataPraka3 + $nyataPratu3 + $nyataPrada3;

            // DSP sesuai aturan
            $plusminus3pradapraka = $rank->dsp_au - $nyata3pradapraka;
        }

        // Jika serka atau serda-serka → kosongkan biar tidak tampil
        if (in_array($rank->name, ['Pratu', 'Prada'])) {
            $nyata3pradapraka = null;
            $plusminus3pradapraka= null;
        }

            $plusminus3 = $rank->dsp_au - $nyata3;
       


        return (object)[
            'category_id'   => $rank->category_id,
            'category_name' => $rank->category_name,
            
            'dsp_ad'    => $dsp,
            'group_dsp_pns' => match (true) {
                $nyata1pns !== null => $dspGabungan,
                $nyata2pns !== null => $dspGabungan2,
                default => $dsp,
            },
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
            'nyata1pns'   => $nyata1pns,
            'plusminus1pns' => $plusminus1pns,
            'nyata2pns'   => $nyata2pns,
            'plusminus2pns' => $plusminus2pns,

            
            'dsp_al'    => $rank->dsp_al,
            'name'     => $rank->name,
            'male2'    => $male2,
            'female2'  => $female2,
            'nyata2'   => $nyata2,
            'nyata2letnan'   => $nyata2letnan,
            'plusminus2' => $plusminus2,
            'plusminus2letnan' => $plusminus2letnan,
            'nyata2peltuserma'   => $nyata2peltuserma,
            'plusminus2peltuserma' => $plusminus2peltuserma,
            'nyata2serdaserka'   => $nyata2serdaserka,
            'plusminus2serdaserka' => $plusminus2serdaserka,
            'nyata2kopdakopka'   => $nyata2kopdakopka,
            'plusminus2kopdakopka' => $plusminus2kopdakopka, 
            'nyata2pradapraka'   => $nyata2pradapraka,
            'plusminus2pradapraka' => $plusminus2pradapraka, 


            'dsp_au'    => $rank->dsp_au,
            'name'     => $rank->name,
            'male3'    => $male3,
            'female3'  => $female3,
            'nyata3'   => $nyata3,
            'nyata3letnan'   => $nyata3letnan,
            'plusminus3' => $plusminus3,
            'plusminus3letnan' => $plusminus3letnan,
            'nyata3peltuserma'   => $nyata3peltuserma,
            'plusminus3peltuserma' => $plusminus3peltuserma,
            'nyata3serdaserka'   => $nyata3serdaserka,
            'plusminus3serdaserka' => $plusminus3serdaserka,
            'nyata3kopdakopka'   => $nyata3kopdakopka,
            'plusminus3kopdakopka' => $plusminus3kopdakopka, 
            'nyata3pradapraka'   => $nyata3pradapraka,
            'plusminus3pradapraka' => $plusminus3pradapraka, 
            'totalper' => $nyata1 + $nyata2 + $nyata3,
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
            'nyata1'  => $rekapRanks->sum('nyata1'), 
            'plusminus1'  => $rekapRanks->sum('plusminus1'),
            'dsp_ad'  => $rekapRanks->sum('dsp_ad'),
            'male2'   => $rekapRanks->sum('male2'),
            'female2' => $rekapRanks->sum('female2'),
            'total2'  => $rekapRanks->sum('total2'),
            'nyata2'  => $rekapRanks->sum('nyata2'),
            'plusminus2'  => $rekapRanks->sum('plusminus2'),
            'dsp_al'  => $rekapRanks->sum('dsp_al'),
            'total2'  => $rekapRanks->sum('total2'),
            'male3'   => $rekapRanks->sum('male3'),
            'female3' => $rekapRanks->sum('female3'),
            'total3'  => $rekapRanks->sum('total3'),
            'nyata3'  => $rekapRanks->sum('nyata3'),
            'plusminus3'  => $rekapRanks->sum('plusminus3'),
            'dsp_au'  => $rekapRanks->sum('dsp_au'),
            'total3'  => $rekapRanks->sum('total3'),
            'totalmale' => $rekapRanks->sum('totalmale'),
            'totalfemale' => $rekapRanks->sum('totalfemale'),
            //'alltotal' => $rekapRanks->sum('alltotal'),
            'tall'  => ( $rekapRanks->sum('male1') +  $rekapRanks->sum('female1')) + ( $rekapRanks->sum('male2') +  $rekapRanks->sum('female2')) + ( $rekapRanks->sum('male3') +  $rekapRanks->sum('female3')),

            
        ];
    }



     public function download()
    {
    $ranks  = $this->getRanks();
    $rekap  = $this->getRekapPersonel();

    $rekapRanks = $this->buildRekap($ranks, $rekap, $rekap, $rekap);

    $grandTotals = $this->getGrandTotals($rekapRanks);

        $pdf = Pdf::loadView('pdf.rekap_pangkat_matra_pdf', [
            'filterLabel' => $this->filterLabel(),
             'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);

        $pdf->setPaper('a4', 'landscape')->setOption('isFontSubsettingEnabled', true);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pangkat_matra.pdf', ['Content-Type' => 'application/pdf']);
    }


// Tambahkan di dalam class RekapPangkatMatra

public function exportExcel()
{
    $ranks   = $this->getRanks();
    $rekap   = $this->getRekapPersonel();

    $rekapRanks = $this->buildRekap($ranks, $rekap, $rekap, $rekap);

    $grandTotals = $this->getGrandTotals($rekapRanks);

    // Panggil Excel export
    return Excel::download(
        new RekapPangkatMatraExport($rekapRanks, $grandTotals),
        'rekap_pangkat_matra.xlsx'
    );
}



// Method untuk merender komponen Livewire
public function render()
 {

     
    $ranks  = $this->getRanks();
    $rekap  = $this->getRekapPersonel();

    $rekapRanks = $this->buildRekap($ranks, $rekap, $rekap, $rekap);

    $grandTotals = $this->getGrandTotals($rekapRanks);
        

        $grandTotals = $this->getGrandTotals($rekapRanks);
        return view('livewire.rekap-pangkat-matra', [
            ...$this->strengthFilterData(),
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Rekap Pangkat Matra',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);
    }




}
