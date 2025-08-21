<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Department;
use Barryvdh\DomPDF\Facade\Pdf; 

class PrintNominatif extends Component
{

    public function export()
    {
        $departments = Department::with('position')->orderBy('name')->get();

        $pdf = Pdf::loadView('pdf.rekap-jabatan', compact('departments'))
                  ->setPaper('A4', 'portrait');

        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->stream();
        }, 'rekap_jabatan.pdf');
    }

public function render()
{
    $departments = Department::with('position')->orderBy('name')->get();

    return view('livewire.print-nominatif', [
        'departments' => $departments
    ]);
}

}
