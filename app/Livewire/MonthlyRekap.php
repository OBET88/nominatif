<?php

namespace App\Livewire;

use App\Models\Branch;
use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\DomPDF\Facade\Pdf;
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
$ranksTNI = Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
    ->orderBy('id')
    ->get();

// Rank kategori PNS (misalnya category_id = 1)
$ranksPNS = Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
    ->where('code', 'not like', 'PPPK-%')
    ->orderBy('id')
    ->get();


    // Rekap semua branch
    $rekap = $this->getRekap();

    // Pisahkan branch berdasarkan id
    $branchTNI = Branch::whereHas('category', fn ($query) => $query->where('name', 'TNI'))->orderBy('id')->get();   // branch < 3
    $branchPNS   = Branch::whereHas('category', fn ($query) => $query->where('name', 'PNS'))->where('name', '!=', 'PPPK')->orderBy('id')->get();  // branch >= 3

        $pdf = Pdf::loadView('pdf.monthlyRekap_pdf', [
            'filterLabel' => $this->filterLabel(),
            'ranksTNI'   => $ranksTNI,
            'ranksPNS'   => $ranksPNS,
            'rekap'        => $rekap,
            'branchTNI'  => $branchTNI,
            'branchPNS'    => $branchPNS,
            'headSlot'     => 'Rekap Bulanan',
        ]);

        $pdf->setPaper('a4', 'landscape')->setOption('isFontSubsettingEnabled', true);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'monthlyRekap.pdf', ['Content-Type' => 'application/pdf']);
    }

 


public function exportExcel()
{
    // Rank kategori TNI
    $ranksTNI = Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
        ->orderBy('id')
        ->get();

    // Rank kategori PNS
    $ranksPNS = Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
        ->where('code', 'not like', 'PPPK-%')
        ->orderBy('id')
        ->get();

    // Rekap semua branch
    $rekap = $this->getRekap();

    // Branch
    $branchTNI = Branch::whereHas('category', fn ($query) => $query->where('name', 'TNI'))->orderBy('id')->get();
    $branchPNS = Branch::whereHas('category', fn ($query) => $query->where('name', 'PNS'))->where('name', '!=', 'PPPK')->orderBy('id')->get();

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
$ranksTNI = Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
    ->orderBy('id')
    ->get();

// Rank kategori PNS (misalnya category_id = 1)
$ranksPNS = Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
    ->where('code', 'not like', 'PPPK-%')
    ->orderBy('id')
    ->get();


    // Rekap semua branch
    $rekap = $this->getRekap();

    // Pisahkan branch berdasarkan id
    $branchTNI = Branch::whereHas('category', fn ($query) => $query->where('name', 'TNI'))->orderBy('id')->get();   // branch < 3
    $branchPNS   = Branch::whereHas('category', fn ($query) => $query->where('name', 'PNS'))->where('name', '!=', 'PPPK')->orderBy('id')->get();  // branch >= 3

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
