<?php

namespace App\Livewire;

use App\Models\Religions;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Level;
use App\Models\rank;
// use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Livewire\Component;
use App\Exports\NominatifNyataExport;
use Maatwebsite\Excel\Facades\Excel;

class NomNyata extends Component
{

    public $keywordNrp = '';
    public $keywordName = '';
    public $keywordReligion = '';
    public $keywordRankId = '';
    public $keywordBranchId = '';
    public $keywordFilter = '';



private function baseQuery()
{
    return Department::with([
        'positions.personel.rank.category',
        'positions.personel.branch',
        'personels_actual.rank.category',
        'personels_actual.branch',
        'personels_actual.position' // <--- Tambah ini
    ]);
}





// public function download()
// {
//     $rekapRanks = $this->rekapRanks;
//     $tanggal = now()->format('d-m-Y');
//      $pdf = SnappyPdf::loadView('pdf.nom-nyata_pdf', compact('rekapRanks', 'tanggal'))
//             ->setPaper('a4', 'landscape')
//             ->setOption('margin-top', 10)
//             ->setOption('margin-bottom', 10);

//     return response()->streamDownload(function () use ($pdf) {
//         echo $pdf->output();
//     }, "Nom-Nyata-{$tanggal}.pdf");
// }

        public function download()
    {
    

        $pdf = SnappyPdf::loadView('pdf.nom-nyata_pdf', [
             'headSlot' => 'Nominatif Nyata',
            'departments' => $this->baseQuery()->get(),
            'actualDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => Rank::all(),
            'branches' => Branch::all(),
        ]);

        // (opsional) set orientasi landscape / ukuran kertas
        $pdf->setPaper('a4')
            ->setOption('margin-top', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('encoding', 'UTF-8')
            ->setOption('footer-right', "Halaman [page] dari [toPage]")
            ->setOption('footer-font-size', 8)
            ->setOrientation('landscape')
            ->setOption('disable-smart-shrinking', true)
            ->setOption('no-stop-slow-scripts', true)
            ->setOption('enable-local-file-access', true); // 🔥 WAJIB

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Nominatif Nyata.pdf');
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


    public function exportExcel()
        {
            $query = $this->baseQuery(); // pakai query yang sama
            return Excel::download(new NominatifNyataExport($query), 'nominatif_nyata.xlsx');
        }

    public function render()
    {
        return view('livewire.nom-nyata', [
            'headSlot' => 'Nominatif Nyata',
            'departments' => $this->baseQuery()->get(),
            'actualDepartments' => Department::all(),
            'religions' => Religions::all(),
            'ranks' => Rank::all(),
            'branches' => Branch::all(),
        ]);
    }
}
