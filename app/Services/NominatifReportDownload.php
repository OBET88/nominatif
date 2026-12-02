<?php

namespace App\Services;

use App\Exports\NominatifExport;
use App\Livewire\Concerns\DownloadsReportPdf;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class NominatifReportDownload
{
    use DownloadsReportPdf;

    public function pdf(Builder $query)
    {
        $departments = $query->get();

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

        return $this->downloadReportPdf('pdf.print-nominatif', compact('departments'), 'nominatif.pdf', renderTime: 120);
    }

    public function excel(Builder $query)
    {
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
}
