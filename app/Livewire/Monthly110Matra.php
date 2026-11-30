<?php

namespace App\Livewire;

use App\Models\Rank;
use App\Models\Personel;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Barryvdh\Snappy\Facades\SnappyPdf;

class Monthly110Matra extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Bentuk Pers-112.1',
    ])]

    public function getRekapRankMP()
    {
        $agg = Personel::select(
            'personels.branch_id',
            'personels.rank_id',
            'positions.status',
            'personels.gender_id',
            'personels.marital_status_id',
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(personels.children) as children')
        )
        ->leftJoin('positions', 'positions.id', '=', 'personels.position_id')
        ->groupBy(
            'personels.branch_id',
            'personels.rank_id',
            'positions.status',
            'personels.gender_id',
            'personels.marital_status_id'
        )
        ->get();

        $ranks    = Rank::where('category_id', 2)->orderBy('id')->get();
        $branches = Branch::where('id', '<',4)->orderBy('id')->get();

        $map = [];
        foreach ($agg as $row) {
            if (!isset($map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id])) {
                $map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id] = [
                    'total'    => 0,
                    'children' => 0,
                ];
            }

            $map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id]['total']    += $row->total;
            $map[$row->branch_id][$row->rank_id][$row->status][$row->gender_id][$row->marital_status_id]['children'] += $row->children;
        }

        $out = collect();

        // grand total
        $grandTotal = [
            'male' => 0,
            'female' => 0,
            'total_person' => 0,
            'janda' => 0,
            'duda' => 0,
            'total_duda_janda' => 0,
            'suami' => 0,
            'istri' => 0,
            'total_suami_istri' => 0,
            'anak' => 0,
        ];

        foreach ($branches as $branch) {
            $branchRows = collect();

            foreach ($ranks as $rank) {
                if ($rank->id <= 4) {
                    $branchRows->push($this->buildRow(
                        $rank->name . ' (M)',
                        $map[$branch->id][$rank->id]['M'] ?? []
                    ));
                    $branchRows->push($this->buildRow(
                        $rank->name . ' (P)',
                        $map[$branch->id][$rank->id]['P'] ?? []
                    ));
                } else {
                    $combined = $this->combineStatus(
                        $map[$branch->id][$rank->id]['M'] ?? [],
                        $map[$branch->id][$rank->id]['P'] ?? []
                    );
                    $branchRows->push($this->buildRow($rank->name, $combined));
                }
            }

            // hitung total per branch
            $branchTotal = [
                'male' => 0,
                'female' => 0,
                'total' => 0,
                'janda' => 0,
                'duda' => 0,
                'total_duda_janda' => 0,
                'suami' => 0,
                'istri' => 0,
                'total_suami_istri' => 0,
                'anak' => 0,
            ];

            foreach ($branchRows as $row) {
                $branchTotal['male']              += $row->male;
                $branchTotal['female']            += $row->female;
                $branchTotal['total']             += $row->total;
                $branchTotal['janda']             += $row->janda;
                $branchTotal['duda']              += $row->duda;
                $branchTotal['total_duda_janda']  += $row->total_duda_janda;
                $branchTotal['suami']             += $row->suami;
                $branchTotal['istri']             += $row->istri;
                $branchTotal['total_suami_istri'] += $row->total_suami_istri;
                $branchTotal['anak']              += $row->anak;
            }

            // tambahkan ke grand total
            $grandTotal['male']              += $branchTotal['male'];
            $grandTotal['female']            += $branchTotal['female'];
            $grandTotal['total_person']      += $branchTotal['total'];
            $grandTotal['janda']             += $branchTotal['janda'];
            $grandTotal['duda']              += $branchTotal['duda'];
            $grandTotal['total_duda_janda']  += $branchTotal['total_duda_janda'];
            $grandTotal['suami']             += $branchTotal['suami'];
            $grandTotal['istri']             += $branchTotal['istri'];
            $grandTotal['total_suami_istri'] += $branchTotal['total_suami_istri'];
            $grandTotal['anak']              += $branchTotal['anak'];

            $out->push([
                'branch' => $branch->name,
                'rows'   => $branchRows,
                'total'  => (object) $branchTotal,
            ]);
        }

        return [
            'branches'   => $out,
            'grandTotal' => (object) $grandTotal,
        ];
    }

    private function buildRow($name, $data)
    {
        $male   = 0;
        $female = 0;
        $janda  = 0;
        $duda   = 0;
        $suami  = 0;
        $istri  = 0;
        $anak   = 0;

        foreach ($data as $genderId => $maritals) {
            foreach ($maritals as $maritalId => $info) {
                $count    = $info['total'] ?? 0;
                $children = $info['children'] ?? 0;

                $anak += $children;

                if ($genderId == 1) {
                    $male += $count;
                    if ($maritalId == 3 || $maritalId == 4) $duda += $count;
                    if ($maritalId == 2) $istri += $count;
                } elseif ($genderId == 2) {
                    $female += $count;
                    if ($maritalId == 3 || $maritalId == 4) $janda += $count;
                    if ($maritalId == 2) $suami += $count;
                }
            }
        }

        return (object)[
            'name'              => $name,
            'male'              => $male,
            'female'            => $female,
            'total'             => $male + $female,
            'janda'             => $janda,
            'duda'              => $duda,
            'total_duda_janda'  => $janda + $duda,
            'suami'             => $suami,
            'istri'             => $istri,
            'total_suami_istri' => $suami + $istri,
            'anak'              => $anak,
        ];
    }

    private function combineStatus($m, $p)
    {
        $combined = [];

        foreach ([$m, $p] as $statusData) {
            foreach ($statusData as $genderId => $maritals) {
                foreach ($maritals as $maritalId => $info) {
                    if (!isset($combined[$genderId])) {
                        $combined[$genderId] = [];
                    }
                    if (!isset($combined[$genderId][$maritalId])) {
                        $combined[$genderId][$maritalId] = [
                            'total'    => 0,
                            'children' => 0,
                        ];
                    }
                    $combined[$genderId][$maritalId]['total']    += $info['total'] ?? 0;
                    $combined[$genderId][$maritalId]['children'] += $info['children'] ?? 0;
                }
            }
        }

        return $combined;
    }

    public function getTotalKeseluruhan()
    {
        $rekap = $this->getRekapRankMP(); 
        $total = [
            'male' => 0,
            'female' => 0,
            'total_person' => 0,
            'janda' => 0,
            'duda' => 0,
            'total_duda_janda' => 0,
            'suami' => 0,
            'istri' => 0,
            'total_suami_istri' => 0,
            'anak' => 0,
        ];

        foreach ($rekap['branches'] as $branchData) {
            foreach ($branchData['rows'] as $row) {
                $total['male']               += $row->male;
                $total['female']             += $row->female;
                $total['total_person']       += $row->total;
                $total['janda']              += $row->janda;
                $total['duda']               += $row->duda;
                $total['total_duda_janda']   += $row->total_duda_janda;
                $total['suami']              += $row->suami;
                $total['istri']              += $row->istri;
                $total['total_suami_istri']  += $row->total_suami_istri;
                $total['anak']               += $row->anak;
            }
        }

        return (object) $total;
    }


        public function download()
    {
        // getRekapRankMP() harus mengembalikan array dengan keys 'branches' dan 'grandTotal'
    $rekap = $this->getRekapRankMP();

    // safety: kalau tidak ada, beri default (agar view tidak error)
    $branches = $rekap['branches'] ?? collect();
    $grandTotal = $rekap['grandTotal'] ?? (object) [
        'male' => 0,
        'female' => 0,
        'total_person' => 0,
        'janda' => 0,
        'duda' => 0,
        'total_duda_janda' => 0,
        'suami' => 0,
        'istri' => 0,
        'total_suami_istri' => 0,
        'anak' => 0,
    ];


        $pdf = SnappyPdf::loadView('pdf.monthly110matra_pdf', [
        'rekapBranches'     => $branches,       // <-- nama ini dipakai di Blade
        'grandTotal'        => $grandTotal,     // <-- dipakai di Blade
        'totalKeseluruhan'  => $grandTotal,     // <-- atau $this->getTotalKeseluruhan() kalau mau terpisah
        'headSlot'          => 'Bentuk Pers-112.1',
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap_pers_110.pdf');
    }

    public function render()
{
    // getRekapRankMP() harus mengembalikan array dengan keys 'branches' dan 'grandTotal'
    $rekap = $this->getRekapRankMP();

    // safety: kalau tidak ada, beri default (agar view tidak error)
    $branches = $rekap['branches'] ?? collect();
    $grandTotal = $rekap['grandTotal'] ?? (object) [
        'male' => 0,
        'female' => 0,
        'total_person' => 0,
        'janda' => 0,
        'duda' => 0,
        'total_duda_janda' => 0,
        'suami' => 0,
        'istri' => 0,
        'total_suami_istri' => 0,
        'anak' => 0,
    ];

    return view('livewire.monthly112', [
        'rekapBranches'     => $branches,       // <-- nama ini dipakai di Blade
        'grandTotal'        => $grandTotal,     // <-- dipakai di Blade
        'totalKeseluruhan'  => $grandTotal,     // <-- atau $this->getTotalKeseluruhan() kalau mau terpisah
        'headSlot'          => 'Bentuk Pers-112.1',
    ]);
}

}
