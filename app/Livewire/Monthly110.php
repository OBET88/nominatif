<?php

namespace App\Livewire;

use App\Livewire\Concerns\DownloadsReportPdf;

use App\Models\Rank;
use App\Support\RekapDsp;
use App\Livewire\Concerns\FiltersReportStrengthTypes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Exports\Monthly110Export;
use Maatwebsite\Excel\Facades\Excel;

class Monthly110 extends Component
{
    use DownloadsReportPdf;
    use FiltersReportStrengthTypes;
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-110.1',
    ])]

// Method untuk mendapatkan data rekap personel berdasarkan pangkat dan jenis kelamin
public function getRanks()
{
    return Rank::whereHas('category', fn ($query) => $query->where('name', 'TNI'))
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
    $maritalIds = \App\Models\MaritalStatus::pluck('id', 'status');
    $marriedIds = $maritalIds->only(['Married'])->values()->all();
    $formerMaritalIds = $maritalIds->only(['Divorced', 'Widowed'])->values()->all();

    $rows = $ranks->map(function ($rank) use ($rekapGender, $rekapMarital, $rekapChildren, $marriedIds, $formerMaritalIds) {

        // === Total berdasarkan gender ===
        $male = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 1)
            ->sum('total');

        $female = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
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
            'dsp'             => (int) $rank->dsp_ad + (int) $rank->dsp_al + (int) $rank->dsp_au,
            'male'            => $male,
            'female'          => $female,
            'total_all'       => $male + $female,

            'janda'           => $janda,
            'duda'            => $duda,
            'total_duda_janda'=> $duda + $janda,

            'istri'           => $suami,
            'suami'           => $istri,
            'total_suami_istri'     => $suami + $istri,

            'anak'        => $children,
        ];
    });

    return RekapDsp::mergeRankCells($rows)->map(fn (array $row) => (object) $row);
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

        return $this->downloadReportPdf('pdf.monthly110_pdf', [
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
            'filterLabel' => $this->filterLabel(),
        ], 'rekap_pers_110.pdf');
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
                new Monthly110Export($rekapRanks, $grandTotals),
                'Monthly_110.xlsx'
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

        $maritalCounts = $rekapMarital
            ->whereIn('rank_id', $ranks->modelKeys())
            ->whereIn('gender_id', [1, 2])
            ->groupBy('marital_status_id');
        $maritalLabels = ['Single' => 'Belum menikah', 'Married' => 'Menikah', 'Divorced' => 'Cerai hidup', 'Widowed' => 'Cerai mati'];
        $maritalIds = \App\Models\MaritalStatus::pluck('id', 'status');
        $maritalDistribution = collect($maritalLabels)->mapWithKeys(
            fn ($label, $status) => [$label => $maritalCounts->get($maritalIds->get($status), collect())->sum('total')]
        );
        $classifiedMarital = $maritalDistribution->sum();
        if ($classifiedMarital < $grandTotals->total_all) {
            $maritalDistribution->put('Status belum diisi', $grandTotals->total_all - $classifiedMarital);
        }

        return view('livewire.monthly110', [
            ...$this->strengthFilterData(),
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
            'maritalDistribution' => $maritalDistribution,
        ]);
    }
}
