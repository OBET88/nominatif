<?php

namespace App\Livewire;

use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Department;

class PrintNominatif extends Component
{
   public function download()
{
    $departments = Department::with(['position.personels'])->get();
    //  dd($departments);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.print-nominatif', compact('departments'))
            ->setPaper('a4', 'portrait');

    return response()->streamDownload(
        fn () => print($pdf->output()),
        "nominatif.pdf"
    );
}


    public function render()
    {
        return view('livewire.nominatif');
    }
}
