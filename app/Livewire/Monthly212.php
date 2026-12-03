<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Branch;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\DomPDF\Facade\Pdf;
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
    return Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
        ->orderBy('id')
        ->get();
}

// Method untuk mendapatkan rekap personel berdasarkan pangkat dan jenis kelamin untuk cabang tertentu
public function getRekapPersonel($branchId)
{
    return $this->countedPersonel(includePppk: true)->select(
            'rank_id',
            'gender_id',
            'strength_type',
            DB::raw('COUNT(*) as total')
        )
        ->where('branch_id', $branchId)
        ->groupBy('rank_id', 'gender_id', 'strength_type')
        ->get();
}


private function getCivilianCounts(): array
{
    $branches = Branch::whereIn('name', ['PNS', 'CPNS', 'PPPK'])->pluck('id', 'name');

    return collect(['PNS', 'CPNS', 'PPPK'])->map(fn ($name) => $branches->has($name)
        ? $this->getRekapPersonel($branches->get($name))
        : collect())->all();
}

// Method untuk membangun data rekap dalam format yang mudah digunakan
 public function buildRekap($ranks, $rekap4, $rekap5, $rekap6 = null)
    {
        $rekap6 = $rekap6 ?? collect();

        return $ranks->map(function ($rank) use ($rekap4, $rekap5, $rekap6) {
            $pns = $rekap4->where('rank_id', $rank->id);
            $cpns = $rekap5->where('rank_id', $rank->id);
            $pppk = $rekap6->where('rank_id', $rank->id);
            $counts = $pns->concat($cpns)->concat($pppk);
            $pnsOrganic = $pns->concat($pppk)->where('strength_type', 'organic');
            $cpnsOrganic = $cpns->where('strength_type', 'organic');
            $bp = $counts->where('strength_type', 'bp');
            $lf = $counts->where('strength_type', 'luar_formasi');
            $nonOrganic = $counts->where('strength_type', '!=', 'organic');
            $organic = $counts->where('strength_type', 'organic');

            return (object) [
                'name' => $rank->name,
                'male4' => $pnsOrganic->where('gender_id', 1)->sum('total'),
                'female4' => $pnsOrganic->where('gender_id', 2)->sum('total'),
                'male5' => $cpnsOrganic->where('gender_id', 1)->sum('total'),
                'female5' => $cpnsOrganic->where('gender_id', 2)->sum('total'),
                'organicMale' => $organic->where('gender_id', 1)->sum('total'),
                'organicFemale' => $organic->where('gender_id', 2)->sum('total'),
                'bpMale' => $bp->where('gender_id', 1)->sum('total'),
                'bpFemale' => $bp->where('gender_id', 2)->sum('total'),
                'lfMale' => $lf->where('gender_id', 1)->sum('total'),
                'lfFemale' => $lf->where('gender_id', 2)->sum('total'),
                'nonOrganicMale' => $nonOrganic->where('gender_id', 1)->sum('total'),
                'nonOrganicFemale' => $nonOrganic->where('gender_id', 2)->sum('total'),
                'totalmale' => $counts->where('gender_id', 1)->sum('total'),
                'totalfemale' => $counts->where('gender_id', 2)->sum('total'),
                'alltotal' => $counts->sum('total'),
            ];
        });
    }


        // Hitung total keseluruhan (sum male4, female4, male5, female5)
    public function getGrandTotals($rekapRanks)
    {
        $fields = [
            'male4', 'female4', 'male5', 'female5', 'organicMale', 'organicFemale',
            'bpMale', 'bpFemale', 'lfMale', 'lfFemale', 'nonOrganicMale', 'nonOrganicFemale',
            'totalmale', 'totalfemale', 'alltotal',
        ];

        return (object) collect($fields)->mapWithKeys(fn ($field) => [$field => $rekapRanks->sum($field)])->all();
    }


          public function download()
    {
        $ranks  = $this->getRanks();
        [$rekap4, $rekap5, $rekap6] = $this->getCivilianCounts();

        $rekapRanks = $this->buildRekap($ranks, $rekap4, $rekap5, $rekap6);

        $grandTotals = $this->getGrandTotals($rekapRanks);

        $pdf = Pdf::loadView('pdf.monthly212_pdf', [
            'filterLabel' => $this->filterLabel(),
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);

        $pdf->setPaper('a4', 'landscape')->setOption('isFontSubsettingEnabled', true);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_212.pdf', ['Content-Type' => 'application/pdf']);
    }


public function exportExcel()
{
    // Hitung ulang data seperti di render()
    $ranks  = $this->getRanks();
    [$rekap4, $rekap5, $rekap6] = $this->getCivilianCounts();

    $rekapRanks = $this->buildRekap($ranks, $rekap4, $rekap5, $rekap6);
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
        [$rekap4, $rekap5, $rekap6] = $this->getCivilianCounts();

        $rekapRanks = $this->buildRekap($ranks, $rekap4, $rekap5, $rekap6);

        $grandTotals = $this->getGrandTotals($rekapRanks);
        return view('livewire.monthly212', [
            ...$this->strengthFilterData(),
            'rekapRanks' => $rekapRanks,
            'headSlot'   => 'Bentuk Pers-212',
            'grandTotals' => $grandTotals, // ✅ total keseluruhan
        ]);
    }




}
