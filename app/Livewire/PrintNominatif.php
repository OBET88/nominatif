<?php

namespace App\Livewire;

use App\Livewire\Concerns\DownloadsReportPdf;
use App\Models\Religions;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Level;
use App\Models\Rank;
use Livewire\Component;
use App\Exports\NominatifExport;
use Maatwebsite\Excel\Facades\Excel;


class PrintNominatif extends Component
{
    use DownloadsReportPdf;

    protected const FILLED_ONLY = false;

    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordReligion = '';
    public $keywordRankId = '';
    public $keywordBranchId = '';
    public $keywordFilter = '';



    private function baseQuery()
    {
        if (static::FILLED_ONLY) {
            return Department::whereHas('position.personel')->with([
                'position' => fn ($query) => $query->whereHas('personel')->with(['personel.branch', 'personel.rank.category']),
            ]);
        }

        return Department::with([
            'position' => function ($q) {
                if ($this->keywordFilter === 'filled') {
                    $q->whereHas('personel');
                }
                if ($this->keywordFilter === 'empty') {
                    $q->whereDoesntHave('personel');
                }

                // kalau ada filter personel
                if ($this->keywordNrp || $this->keywordName || $this->keywordReligion || $this->keywordRankId || $this->keywordBranchId) {
                    $q->whereHas('personel', function ($p) {
                        if ($this->keywordNrp) $p->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                        if ($this->keywordName) $p->where('name', 'like', '%' . $this->keywordName . '%');
                        if ($this->keywordReligion) $p->where('religion_id', $this->keywordReligion);
                        if ($this->keywordRankId) $p->where('rank_id', $this->keywordRankId);
                        if ($this->keywordBranchId) $p->where('branch_id', $this->keywordBranchId);
                    });

                    // eager load personel sesuai filter
                    $q->with(['personel' => function ($p) {
                        if ($this->keywordNrp) $p->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                        if ($this->keywordName) $p->where('name', 'like', '%' . $this->keywordName . '%');
                        if ($this->keywordReligion) $p->where('religion_id', $this->keywordReligion);
                        if ($this->keywordRankId) $p->where('rank_id', $this->keywordRankId);
                        if ($this->keywordBranchId) $p->where('branch_id', $this->keywordBranchId);
                    }]);
                } else {
                    // default → tampilkan semua personel + relasinya
                    $q->with(['personel.branch', 'personel.rank.category']);
                }
            }
        ])
            ->when(
                $this->keywordNrp || $this->keywordName || $this->keywordReligion || $this->keywordRankId || $this->keywordBranchId,
                function ($query) {
                    $query->whereHas('position.personel', function ($q) {
                        if ($this->keywordNrp) $q->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                        if ($this->keywordName) $q->where('name', 'like', '%' . $this->keywordName . '%');
                        if ($this->keywordReligion) $q->where('religion_id', $this->keywordReligion);
                        if ($this->keywordRankId) $q->where('rank_id', $this->keywordRankId);
                        if ($this->keywordBranchId) $q->where('branch_id', $this->keywordBranchId);
                    });
                }
            );
    }



    public function download()
    {
        $departments = $this->baseQuery()->get();

        // sanitasi UTF-8
        $departments->each(function ($department) {
            $department->position->each(function ($position) {
                if ($position->personel) {
                    $personel = $position->personel;
                    $personel->name = $this->cleanUtf8($personel->name);
                    $personel->nrp = $this->cleanUtf8($personel->nrp);
                    $personel->date_of_joining = $this->cleanUtf8($personel->date_of_joining);

                    if ($personel->branch) {
                        $personel->branch->name = $this->cleanUtf8($personel->branch->name);
                    }
                    if ($personel->rank && $personel->rank->category) {
                        $personel->rank->category->name = $this->cleanUtf8($personel->rank->category->name);
                    }
                }
            });
        });

        return $this->downloadReportPdf('pdf.print-nominatif', compact('departments'), 'nominatif.pdf');
    }

        public function exportExcel()
        {
            $query = $this->baseQuery(); // pakai query yang sama
            return Excel::download(new NominatifExport($query), 'nominatif.xlsx');
        }


    /**
     * Membersihkan string agar valid UTF-8
     */
    private function cleanUtf8($string)
    {
        if (!$string) return $string;

        // Hilangkan karakter non UTF-8
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');

        // Hapus karakter kontrol yang aneh
        $string = preg_replace('/[\x00-\x1F\x7F]/u', '', $string);

        return $string;
    }




    public function render()
    {
        return view('livewire.nominatif', [
            'headSlot' => 'Departments',
            'departments' => $this->baseQuery()->get(),
            'actualDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => Rank::all(),
            'branches' => Branch::all(),
        ]);
    }
}
