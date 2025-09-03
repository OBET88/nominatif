<?php

namespace App\Livewire;

use App\Models\Religions;
use App\Models\Department;
use App\Models\Level;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;

class PrintNominatif extends Component
{

    public $keywordNrp = '';
    public $keywordName = '';


    public function download()
    {
        $query = Department::with(['position.personels'])
            ->where(function ($query) {
                if ($this->keywordNrp) {
                    $query->whereHas('personels', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                    });
                }
                if ($this->keywordName) {
                    $query->whereHas('personels', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('name', 'like', '%' . $this->keywordName . '%');
                    });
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
        $query = Department::with(['position.personels'])
            ->where(function ($query) {
                if ($this->keywordNrp) {
                    $query->whereHas('personels', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('nrp', 'like', '%' . $this->keywordNrp . '%');
                    });
                }
                if ($this->keywordName) {
                    $query->whereHas('personels', function ($q) { //akan melakukan join ke tabel positions lalu ke levels sesuai relasi di model.
                        $q->where('name', 'like', '%' . $this->keywordName . '%');
                    });
                }
            });

        return view('livewire.nominatif', [
            'headSlot' => 'Departments',
            'departments' => $query->get(),
            // 'departments' => $query->orderBy('id', 'asc')->get(),
            'actualDepartments' => Department::all(),
            'levels' => Level::all(),
            'religions' => Religions::all(),
        ]);
    }
}
