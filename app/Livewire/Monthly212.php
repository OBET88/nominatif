<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Exports\Monthly212Export;
use Maatwebsite\Excel\Facades\Excel;

class Monthly212 extends Component
{
    use FiltersReportStrengthTypes;
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-212',
    ])]



// Method untuk mendapatkan data rekap personel berdasarkan pangkat dan jenis kelamin
public function getRanks()
{
    return Rank::where('category_id', 1)
        ->orderBy('id')
        ->get();
}

// Method untuk mendapatkan rekap personel berdasarkan pangkat dan jenis kelamin untuk cabang tertentu
public function getRekapPersonel($branchId)
{
    return $this->countedPersonel()->select(
            'rank_id',
            'gender_id',
            DB::raw('COUNT(*) as total')
        )
        ->where('branch_id', $branchId)
        ->groupBy('rank_id', 'gender_id')
        ->get();
}


// Method untuk membangun data rekap dalam format yang mudah digunakan
 public function buildRekap($ranks, $rekap4, $rekap5)
    {
        return $ranks->map(function ($rank) use ($rekap4, $rekap5) {
            // Branch 4
            $male4   = $rekap4->where('rank_id', $rank->id)->where('gender_id', 1)->first()->total ?? 0;
            $female4 = $rekap4->where('rank_id', $rank->id)->where('gender_id', 2)->first()->total ?? 0;

            // Branch 5
            $male5   = $rekap5->where('rank_id', $rank->id)->where('gender_id', 1)->first()->total ?? 0;
            $female5 = $rekap5->where('rank_id', $rank->id)->where('gender_id', 2)->first()->total ?? 0;

            return (object)[
                'name'     => $rank->name,
                'male4'    => $male4,
                'female4'  => $female4,
                'total4'   => $male4 + $female4,
                'male5'    => $male5,
                'female5'  => $female5,
                'total5'   => $male5 + $female5,
                'totalmale' => $male4 + $male5,
                'totalfemale' => $female4 + $female5,
                'alltotal' => ($male4 + $female4) + ($male5 + $female5),
            ];
        });
    }


        // Hitung total keseluruhan (sum male4, female4, male5, female5)
    public function getGrandTotals($rekapRanks)
    {
        return (object)[
            'male4'   => $rekapRanks->sum('male4'),
            'female4' => $rekapRanks->sum('female4'),
            'total4'  => $rekapRanks->sum('total4'),
            'male5'   => $rekapRanks->sum('male5'),
            'female5' => $rekapRanks->sum('female5'),
            'total5'  => $rekapRanks->sum('total5'),
            'totalmale' => $rekapRanks->sum('totalmale'),
            'totalfemale' => $rekapRanks->sum('totalfemale'),
            'alltotal' => $rekapRanks->sum('alltotal'),
        ];
    }


          public function download()
    {
        $ranks  = $this->getRanks();
        $rekap4 = $this->getRekapPersonel(4);
        $rekap5 = $this->getRekapPersonel(5);

        $rekapRanks = $this->buildRekap($ranks, $rekap4, $rekap5);

        $grandTotals = $this->getGrandTotals($rekapRanks);

        $pdf = SnappyPdf::loadView('pdf.monthly212_pdf', [
            'filterLabel' => $this->filterLabel(),
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_212.pdf');
    }


public function exportExcel()
{
    // Hitung ulang data seperti di render()
    $ranks  = $this->getRanks();
    $rekap4 = $this->getRekapPersonel(4);
    $rekap5 = $this->getRekapPersonel(5);

    $rekapRanks = $this->buildRekap($ranks, $rekap4, $rekap5);
    $grandTotals = $this->getGrandTotals($rekapRanks);

    return Excel::download(
        new Monthly212Export($rekapRanks, $grandTotals),
        'rekap-pns-212.xlsx'
    );
}




// Method untuk merender komponen Livewire
public function render()
 {
        $ranks  = $this->getRanks();
        $rekap4 = $this->getRekapPersonel(4);
        $rekap5 = $this->getRekapPersonel(5);

        $rekapRanks = $this->buildRekap($ranks, $rekap4, $rekap5);

        $grandTotals = $this->getGrandTotals($rekapRanks);
        return view('livewire.monthly212', [
            ...$this->strengthFilterData(),
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);
    }




}
