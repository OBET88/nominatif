<?php

namespace App\Livewire;

use App\Models\Branch;
use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Exports\MonthlyRekapExport;
use Maatwebsite\Excel\Facades\Excel;


class MonthlyRekap extends Component
{
    use FiltersReportStrengthTypes;
    #[Layout('components.layouts.app', [
        'title' => 'Rekap Bulanan',
    ])]

   

    public function getRekap()
    {
        return $this->countedPersonel()->select(
                'branch_id',
                'rank_id',
                'gender_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('branch_id', 'rank_id','gender_id')
            ->get();
    }



     public function download()
    {
     // Rank kategori TNI (misalnya category_id = 2)
$ranksTNI = Rank::where('category_id', 2)
    ->orderBy('id')
    ->get();

// Rank kategori PNS (misalnya category_id = 1)
$ranksPNS = Rank::where('category_id', 1)
    ->orderBy('id')
    ->get();


    // Rekap semua branch
    $rekap = $this->getRekap();

    // Pisahkan branch berdasarkan id
    $branchTNI = Branch::where('id', '<=', 3)->orderBy('id')->get();   // branch < 3
    $branchPNS   = Branch::where('id', '>', 3)->orderBy('id')->get();  // branch >= 3

        $pdf = SnappyPdf::loadView('pdf.monthlyRekap_pdf', [
            'filterLabel' => $this->filterLabel(),
            'ranksTNI'   => $ranksTNI,
            'ranksPNS'   => $ranksPNS,
            'rekap'        => $rekap,
            'branchTNI'  => $branchTNI,
            'branchPNS'    => $branchPNS,
            'headSlot'     => 'Rekap Bulanan',
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'monthlyRekap.pdf');
    }

 


public function exportExcel()
{
    // Rank kategori TNI
    $ranksTNI = Rank::where('category_id', 2)
        ->orderBy('id')
        ->get();

    // Rank kategori PNS
    $ranksPNS = Rank::where('category_id', 1)
        ->orderBy('id')
        ->get();

    // Rekap semua branch
    $rekap = $this->getRekap();

    // Branch
    $branchTNI = Branch::where('id', '<=', 3)->orderBy('id')->get();
    $branchPNS = Branch::where('id', '>', 3)->orderBy('id')->get();

    return Excel::download(
        new MonthlyRekapExport(
            $ranksTNI,
            $ranksPNS,
            $rekap,
            $branchTNI,
            $branchPNS
        ),
        'rekap.xlsx'
    );
}



public function render()
{
   
    // Rank kategori TNI (misalnya category_id = 2)
$ranksTNI = Rank::where('category_id', 2)
    ->orderBy('id')
    ->get();

// Rank kategori PNS (misalnya category_id = 1)
$ranksPNS = Rank::where('category_id', 1)
    ->orderBy('id')
    ->get();


    // Rekap semua branch
    $rekap = $this->getRekap();

    // Pisahkan branch berdasarkan id
    $branchTNI = Branch::where('id', '<=', 3)->orderBy('id')->get();   // branch < 3
    $branchPNS   = Branch::where('id', '>', 3)->orderBy('id')->get();  // branch >= 3

    return view('livewire.monthly-rekap', [
        ...$this->strengthFilterData(),
        'ranksTNI'   => $ranksTNI,
        'ranksPNS'   => $ranksPNS,
        'rekap'        => $rekap,
        'branchTNI'  => $branchTNI,
        'branchPNS'    => $branchPNS,
        'headSlot'     => 'Rekap Bulanan',
    ]);
}

}
