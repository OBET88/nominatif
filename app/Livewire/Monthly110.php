<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Personel;
use App\Models\StrengthType;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Exports\Monthly110Export;
use Maatwebsite\Excel\Facades\Excel;

class Monthly110 extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-110.1',
    ])]

    public array $strengthTypes = [];

    public function mount(): void
    {
        $this->strengthTypes = StrengthType::active()->ordered()->where('included_by_default', true)
            ->pluck('code')
            ->all();
    }

    private function countedPersonel()
    {
        return Personel::query()->countedInReport($this->strengthTypes, false);
    }

    public function filterLabel(): string
    {
        $labels = StrengthType::options()->only($this->strengthTypes);

        return $labels->isEmpty() ? 'tidak ada jenis kekuatan' : $labels->join(', ');
    }

// Method untuk mendapatkan data rekap personel berdasarkan pangkat dan jenis kelamin
public function getRanks()
{
    return Rank::where('category_id', 2)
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
            ->sum('total');

        $female = $rekapGender
            ->where('rank_id', $rank->id)
            ->where('gender_id', 2)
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

        $pdf = SnappyPdf::loadView('pdf.monthly110_pdf', [
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
            'filterLabel' => $this->filterLabel(),
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_110.pdf');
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

        return view('livewire.monthly110', [
            'rekapRanks' => $rekapRanks,
            'totalKeseluruhan' => $grandTotals, // <-- tambahkan ini
            'headSlot'   => 'Bentuk Pers-110.1',
            'filterLabel' => $this->filterLabel(),
            'unclassifiedCount' => Personel::where('is_status', 'active')->whereNull('strength_type')->count(),
            'strengthOptions' => StrengthType::options(),
        ]);
    }
}
