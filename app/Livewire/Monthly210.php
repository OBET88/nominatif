<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Exports\Monthly210Export;
use Maatwebsite\Excel\Facades\Excel;


class Monthly210 extends Component
{
    use FiltersReportStrengthTypes;
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-210',
    ])]

// Method untuk mendapatkan data rekap personel berdasarkan pangkat dan jenis kelamin
public function getRanks()
{
    return Rank::where('category_id', 1)
        ->orderBy('id')
        ->get();
}



// Total per gender
public function getRekapPersonelGender()
{
    return $this->countedPersonel()->select(
            'rank_id',
            'gender_id',
            'marital_status_id',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('rank_id', 'gender_id', 'marital_status_id')
        ->get();
}

// Total per marital status
public function getRekapPersonelMarital()
{
    return $this->countedPersonel()->select(
            'rank_id',
            'gender_id',
            'marital_status_id',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('rank_id', 'marital_status_id', 'gender_id')
        ->get();
}

// Total anak per rank
public function getRekapPersonelChildren()
{
    return $this->countedPersonel()->select(
            'rank_id',
            DB::raw('SUM(children) as total_children')
        )
        ->groupBy('rank_id')
        ->get();
}


public function buildRekap($ranks, $rekapGender, $rekapMarital, $rekapChildren)
{
    return $ranks->map(function ($rank) use ($rekapGender, $rekapMarital, $rekapChildren) {

        // === Total berdasarkan gender ===
        $male = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->where('marital_status_id','<',3)
            ->sum('total');

        $female = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
            ->where('marital_status_id','<',3)
            ->sum('total');

        // === Marital status ===
        $janda = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
            ->where('marital_status_id', '>', 2)
            ->sum('total');

        $duda = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->where('marital_status_id', '>', 2)
            ->sum('total');

        $istri = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
            ->where('marital_status_id', 2)
            ->sum('total');

        $suami = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->where('marital_status_id', 2)
            ->sum('total');

        // === Jumlah anak ===
        $children = $rekapChildren
            ->where('rank_id', $rank->id)
            ->sum('total_children');

        // === Gabungkan hasilnya ===
        return (object)[
            'name'            => $rank->name,
            'male'            => $male,
            'female'          => $female,
            'total_all'       => $male + $female,

            'janda'           => $janda,
            'duda'            => $duda,
            'total_duda_janda'=> $duda + $janda,

            'total_male'       => $male + $duda,
            'total_female'     => $female + $janda,
            'total_all_fm'     => $male + $female + $duda + $janda,

            'istri'           => $istri,
            'suami'           => $suami,
            'total_suami_istri'     => $suami + $istri,

            'anak'        => $children,
        ];
    });
}


        // Hitung total keseluruhan (sum male4, female4, male5, female5)
    public function getGrandTotals($rekapRanks)
    {
        return (object)[
            'male'   => $rekapRanks->sum('male'),
            'female' => $rekapRanks->sum('female'),
            'total_all'  => $rekapRanks->sum('total_all'),
            'janda'   => $rekapRanks->sum('janda'),
            'duda' => $rekapRanks->sum('duda'),
            'total_duda_janda' => $rekapRanks->sum('total_duda_janda'),
            'total_male' => $rekapRanks->sum('total_male'),
            'total_female' => $rekapRanks->sum('total_female'),
            'total_all_fm' => $rekapRanks->sum('total_all_fm'),
            'istri'  => $rekapRanks->sum('istri'),
            'suami' => $rekapRanks->sum('suami'),
            'total_suami_istri' => $rekapRanks->sum('total_suami_istri'),
            'anak' => $rekapRanks->sum('anak'),
        ];
    }




    public function download()
    {
    $ranks         = $this->getRanks();
    $rekapGender   = $this->getRekapPersonelGender();
    $rekapMarital  = $this->getRekapPersonelMarital();
    $rekapChildren = $this->getRekapPersonelChildren();

    $rekapRanks = $this->buildRekap($ranks, $rekapGender, $rekapMarital, $rekapChildren);
    $grandTotals = $this->getGrandTotals($rekapRanks);

        $pdf = SnappyPdf::loadView('pdf.monthly210_pdf', [
            'filterLabel' => $this->filterLabel(),
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-210',
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_210.pdf');
    }


   
public function exportExcel()
{
    $ranks         = $this->getRanks();
    $rekapGender   = $this->getRekapPersonelGender();
    $rekapMarital  = $this->getRekapPersonelMarital();
    $rekapChildren = $this->getRekapPersonelChildren();

    $rekapRanks = $this->buildRekap($ranks, $rekapGender, $rekapMarital, $rekapChildren);
    $grandTotals = $this->getGrandTotals($rekapRanks);

    return Excel::download(
        new Monthly210Export($rekapRanks, $grandTotals, 'Bentuk Pers-210'),
        'Monthly_210.xlsx'
    );
}



    public function render()
    {

    $ranks         = $this->getRanks();
    $rekapGender   = $this->getRekapPersonelGender();
    $rekapMarital  = $this->getRekapPersonelMarital();
    $rekapChildren = $this->getRekapPersonelChildren();

    $rekapRanks = $this->buildRekap($ranks, $rekapGender, $rekapMarital, $rekapChildren);
    $grandTotals = $this->getGrandTotals($rekapRanks);


        return view('livewire.monthly210', [
            ...$this->strengthFilterData(),
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
        ]);
    }
}
