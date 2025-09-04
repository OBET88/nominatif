<?php

namespace App\Livewire;

use App\Models\Religions;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Level;
use App\Models\rank;
use Barryvdh\DomPDF\Facade\Pdf;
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
        // Bangun query dasar dengan eager loading position dan personels
    $query = Department::with(['position.personels']);

    // Tambahkan filter sesuai pilihan status
    $query = $query
        ->when($this->keywordFilter === 'filled', fn($q) => $q->whereHas('position.personels'))
        ->when($this->keywordFilter === 'empty', fn($q) => $q->whereDoesntHave('position.personels'));

    // Tambahkan filter berbasis pencarian user
    $query = $query->where(function($q) {
        if ($this->keywordNrp) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('nrp', 'like', '%' . $this->keywordNrp . '%')
            );
        }
        if ($this->keywordName) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('name', 'like', '%' . $this->keywordName . '%')
            );
        }
        if ($this->keywordReligion) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('religion_id', $this->keywordReligion)
            );
        }
        if ($this->keywordRankId) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('rank_id', $this->keywordRankId)
            );
        }
        if ($this->keywordBranchId) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('branch_id', $this->keywordBranchId)
            );
        }
    });

        // Eksekusi query
        $departments = $query->get();

        $pdf = Pdf::loadView('pdf.print-nominatif', compact('departments'))
            ->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            "nominatif.pdf"
        );
    }


public function render()
{
    // Bangun query dasar dengan eager loading position dan personels
    $query = Department::with(['position.personels']);

    // Tambahkan filter sesuai pilihan status
    $query = $query
        ->when($this->keywordFilter === 'filled', fn($q) => $q->whereHas('position.personels'))
        ->when($this->keywordFilter === 'empty', fn($q) => $q->whereDoesntHave('position.personels'));

    // Tambahkan filter berbasis pencarian user
    $query = $query->where(function($q) {
        if ($this->keywordNrp) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('nrp', 'like', '%' . $this->keywordNrp . '%')
            );
        }
        if ($this->keywordName) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('name', 'like', '%' . $this->keywordName . '%')
            );
        }
        if ($this->keywordReligion) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('religion_id', $this->keywordReligion)
            );
        }
        if ($this->keywordRankId) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('rank_id', $this->keywordRankId)
            );
        }
        if ($this->keywordBranchId) {
            $q->whereHas('position.personels', fn($q2) =>
                $q2->where('branch_id', $this->keywordBranchId)
            );
        }
    });

    // Eksekusi dan kirim data ke view
    return view('livewire.nominatif', [
        'headSlot' => 'Departments',
        'departments' => $query->get(),
        'actualDepartments' => Department::all(),
        'religions' => Religions::all(),
        'ranks' => rank::all(),
        'branches' => Branch::all(),
    ]);
}

}
