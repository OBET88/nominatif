<?php

namespace App\Livewire;

use App\Models\Religions;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Level;
use App\Models\rank;
// use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Livewire\Component;

class PrintNominatif extends Component
{

    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordReligion = '';
    public $keywordRankId = '';
    public $keywordBranchId = '';
    public $keywordFilter = '';


    public function download()
    {
        $query = Department::with([
            'position' => function ($q) {
                if ($this->keywordFilter === 'filled') {
                    $q->whereHas('personel');
                }
                if ($this->keywordFilter === 'empty') {
                    $q->whereDoesntHave('personel');
                }
            },
            'position.personel.branch',
            'position.personel.rank.category'
        ]);

        // Filter personel
        if ($this->keywordNrp || $this->keywordName || $this->keywordReligion || $this->keywordRankId || $this->keywordBranchId) {
            $query->whereHas('position.personel', function ($q) {
                if ($this->keywordNrp) $q->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                if ($this->keywordName) $q->where('name', 'like', '%' . $this->keywordName . '%');
                if ($this->keywordReligion) $q->where('religion_id', $this->keywordReligion);
                if ($this->keywordRankId) $q->where('rank_id', $this->keywordRankId);
                if ($this->keywordBranchId) $q->where('branch_id', $this->keywordBranchId);
            });
        }

        $departments = $query->get();

        // Membersihkan semua field string personel supaya UTF-8 valid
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

        $pdf = Pdf::loadView('pdf.print-nominatif', compact('departments'))
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            "nominatif.pdf"
        );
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
        $query = Department::with([
            'position' => function ($q) {
                // kalau filter filled → hanya posisi yang punya personel
                if ($this->keywordFilter === 'filled') {
                    $q->whereHas('personel');
                }

                // kalau filter empty → hanya posisi yang tidak punya personel
                if ($this->keywordFilter === 'empty') {
                    $q->whereDoesntHave('personel');
                }
            },
            'position.personel'
        ]);

        // kalau mau tetap ada filter pencarian di level personel:
        if ($this->keywordNrp || $this->keywordName || $this->keywordReligion || $this->keywordRankId || $this->keywordBranchId) {
            $query->whereHas('position.personel', function ($q) {
                if ($this->keywordNrp) {
                    $q->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                }
                if ($this->keywordName) {
                    $q->where('name', 'like', '%' . $this->keywordName . '%');
                }
                if ($this->keywordReligion) {
                    $q->where('religion_id', $this->keywordReligion);
                }
                if ($this->keywordRankId) {
                    $q->where('rank_id', $this->keywordRankId);
                }
                if ($this->keywordBranchId) {
                    $q->where('branch_id', $this->keywordBranchId);
                }
            });
        }

        return view('livewire.nominatif', [
            'headSlot' => 'Departments',
            'departments' => $query->get(),
            'actualDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => Rank::all(),
            'branches' => Branch::all(),
        ]);
    }
}
