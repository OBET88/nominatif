<?php

namespace App\Exports;

use App\Exports\Concerns\StylesRekapWorksheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;

class RekapPersonelPerSatkerExport implements FromView, WithStyles
{
    use StylesRekapWorksheet;

    public function __construct(private array $report) {}

    public function view(): View
    {
        return view('exports.rekap-personel-per-satker', $this->report);
    }

    protected function rekapColumnGroups(): array
    {
        $columnsPerDepartment = count($this->report['metrics']);

        return $this->report['selectedDepartments']->values()->map(
            fn ($department, int $index) => [
                4 + $index * $columnsPerDepartment,
                3 + ($index + 1) * $columnsPerDepartment,
            ]
        )->all();
    }
}
