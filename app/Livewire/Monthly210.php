<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Barryvdh\DomPDF\Facade\Pdf;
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
    return Rank::whereHas('category', fn ($query) => $query->where('name', 'PNS'))
        ->orderBy('id')
        ->get();
}



// Total per gender
public function getRekapPersonelGender()
{
    return $this->countedPersonel(includePppk: true)->select(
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
    return $this->countedPersonel(includePppk: true)->select(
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
    return $this->countedPersonel(includePppk: true)->select(
            'rank_id',
            DB::raw('SUM(children) as total_children')
        )
        ->groupBy('rank_id')
        ->get();
}


public function buildRekap($ranks, $rekapGender, $rekapMarital, $rekapChildren)
{
    $maritalIds = \App\Models\MaritalStatus::pluck('id', 'status');
    $marriedIds = $maritalIds->only(['Married'])->values()->all();
    $formerMaritalIds = $maritalIds->only(['Divorced', 'Widowed'])->values()->all();

    $rows = $ranks->map(function ($rank) use ($rekapGender, $rekapMarital, $rekapChildren, $marriedIds, $formerMaritalIds) {

        // === Total berdasarkan gender ===
        $male = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->whereNotIn('marital_status_id', $formerMaritalIds)
            ->sum('total');

        $female = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
            ->whereNotIn('marital_status_id', $formerMaritalIds)
            ->sum('total');

        // === Marital status ===
        $janda = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
            ->whereIn('marital_status_id', $formerMaritalIds)
            ->sum('total');

        $duda = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->whereIn('marital_status_id', $formerMaritalIds)
            ->sum('total');

        $istri = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
            ->whereIn('marital_status_id', $marriedIds)
            ->sum('total');

        $suami = $rekapMarital
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->whereIn('marital_status_id', $marriedIds)
            ->sum('total');

        // === Jumlah anak ===
        $children = $rekapChildren
            ->where('rank_id', $rank->id)
            ->sum('total_children');

        // === Gabungkan hasilnya ===
        return [
            'name'            => $rank->name,
            'label'           => $rank->name,
            'dsp'             => (int) $rank->dsp_pns,
            'male'            => $male,
            'female'          => $female,
            'total_all'       => $male + $female,

            'janda'           => $janda,
            'duda'            => $duda,
            'total_duda_janda'=> $duda + $janda,

            'total_male'       => $male + $duda,
            'total_female'     => $female + $janda,
            'total_all_fm'     => $male + $female + $duda + $janda,

            'istri'           => $suami,
            'suami'           => $istri,
            'total_suami_istri'     => $suami + $istri,

            'anak'        => $children,
        ];
    });

    return \App\Support\RekapDsp::mergeRankCells($rows)->map(fn (array $row) => (object) $row);
}


        // Hitung total keseluruhan (sum male4, female4, male5, female5)
    public function getGrandTotals($rekapRanks)
    {
        return (object)[
            'dsp'    => $rekapRanks->sum('dsp'),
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

        $pdf = Pdf::loadView('pdf.monthly210_pdf', [
            'filterLabel' => $this->filterLabel(),
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-210',
        ]);

        $pdf->setPaper('a4', 'landscape')->setOption('isFontSubsettingEnabled', true);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_210.pdf', ['Content-Type' => 'application/pdf']);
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
            'headSlot'   => 'Bentuk Pers-210',
        ]);
    }
}
