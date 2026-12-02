<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekapRutinPmppExport implements FromView, ShouldAutoSize
{
    public function __construct(private array $report) {}

    public function view(): View
    {
        return view('exports.rekap-rutin-pmpp', $this->report);
    }
}
