<?php

namespace App\Exports;

use App\Exports\Concerns\StylesRekapWorksheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;

class RekapPersonelPerMatraExport implements FromView, WithStyles
{
    use StylesRekapWorksheet;

    public function __construct(private array $report) {}

    public function view(): View
    {
        return view('exports.rekap-personel-per-matra', $this->report);
    }

    protected function rekapColumnGroups(): array
    {
        return [[4, 9], [10, 15], [16, 21]];
    }
}
