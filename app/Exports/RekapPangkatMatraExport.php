<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RekapPangkatMatraExport implements FromArray, WithStyles, ShouldAutoSize
{
    protected $rekapRanks;
    protected $grandTotals;

    public function __construct($rekapRanks, $grandTotals = null)
    {
        $this->rekapRanks = $rekapRanks;
        $this->grandTotals = $grandTotals;
    }

    public function array(): array
    {
        $rows = [];

        // HEADER BARIS 1 & 2
        $rows[] = [
            'NO','PANGKAT','DSP','TNI AD','TNI AD','','','',
            'DSP','TNI AL','TNI AL','','','',
            'DSP','TNI AU','TNI AU','','','',
            'JUMLAH NYATA'
        ];

        $rows[] = [
            '','','','P','W','NYATA','(+/-)','KET',
            '','P','W','NYATA','(+/-)','KET',
            '','P','W','NYATA','(+/-)','KET',
            ''
        ];

        $no = 1;

        if($this->rekapRanks && $this->rekapRanks->count() > 0) {
            foreach ($this->rekapRanks->groupBy('category_id') as $categoryId => $ranks) {
                foreach ($ranks as $rank) {

                    // DSP/NYATA gabungan sesuai Blade
                    $dsp_ad = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->dsp_ad ?? '-') : '-') : ($rank->dsp_ad ?? '-');
                    $nyata_ad = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->nyata1letnan ?? '-') : '-') : ($rank->nyata1 ?? '-');
                    $plusminus_ad = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->plusminus1letnan ?? '-') : '-') : ($rank->plusminus1 ?? '-');

                    $dsp_al = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->dsp_al ?? '-') : '-') : ($rank->dsp_al ?? '-');
                    $nyata_al = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->nyata2letnan ?? '-') : '-') : ($rank->nyata2 ?? '-');
                    $plusminus_al = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->plusminus2letnan ?? '-') : '-') : ($rank->plusminus2 ?? '-');

                    $dsp_au = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->dsp_au ?? '-') : '-') : ($rank->dsp_au ?? '-');
                    $nyata_au = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->nyata3letnan ?? '-') : '-') : ($rank->nyata3 ?? '-');
                    $plusminus_au = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->plusminus3letnan ?? '-') : '-') : ($rank->plusminus3 ?? '-');

                    $rows[] = [
                        $no++,
                        $rank->name ?? '-',
                        $dsp_ad,
                        $rank->male1 ?? '-',
                        $rank->female1 ?? '-',
                        $nyata_ad,
                        $plusminus_ad,
                        '',
                        $dsp_al,
                        $rank->male2 ?? '-',
                        $rank->female2 ?? '-',
                        $nyata_al,
                        $plusminus_al,
                        '',
                        $dsp_au,
                        $rank->male3 ?? '-',
                        $rank->female3 ?? '-',
                        $nyata_au,
                        $plusminus_au,
                        '',
                        $rank->totalper ?? (
                            ($rank->nyata1 ?? 0) + ($rank->nyata2 ?? 0) + ($rank->nyata3 ?? 0)
                        )
                    ];
                }

                // Total per kategori
                $rows[] = [
                    'Jumlah '.$ranks->first()->category_name ?? '-',
                    '',
                    $ranks->sum(fn($r) => $r->dsp_ad ?? 0),
                    $ranks->sum(fn($r) => $r->male1 ?? 0),
                    $ranks->sum(fn($r) => $r->female1 ?? 0),
                    $ranks->sum(fn($r) => $r->nyata1 ?? 0),
                    $ranks->sum(fn($r) => $r->plusminus1 ?? 0),
                    '',
                    $ranks->sum(fn($r) => $r->dsp_al ?? 0),
                    $ranks->sum(fn($r) => $r->male2 ?? 0),
                    $ranks->sum(fn($r) => $r->female2 ?? 0),
                    $ranks->sum(fn($r) => $r->nyata2 ?? 0),
                    $ranks->sum(fn($r) => $r->plusminus2 ?? 0),
                    '',
                    $ranks->sum(fn($r) => $r->dsp_au ?? 0),
                    $ranks->sum(fn($r) => $r->male3 ?? 0),
                    $ranks->sum(fn($r) => $r->female3 ?? 0),
                    $ranks->sum(fn($r) => $r->nyata3 ?? 0),
                    $ranks->sum(fn($r) => $r->plusminus3 ?? 0),
                    '',
                    $ranks->sum(fn($r) => ($r->nyata1 ?? 0) + ($r->nyata2 ?? 0) + ($r->nyata3 ?? 0))
                ];
            }
        }

        // Total keseluruhan
        $rows[] = [
            'Total Keseluruhan','',
            $this->grandTotals->dsp_ad ?? $this->rekapRanks->sum(fn($r) => $r->dsp_ad ?? 0),
            $this->grandTotals->male1 ?? $this->rekapRanks->sum(fn($r) => $r->male1 ?? 0),
            $this->grandTotals->female1 ?? $this->rekapRanks->sum(fn($r) => $r->female1 ?? 0),
            $this->grandTotals->nyata1 ?? $this->rekapRanks->sum(fn($r) => $r->nyata1 ?? 0),
            $this->grandTotals->plusminus1 ?? $this->rekapRanks->sum(fn($r) => $r->plusminus1 ?? 0),
            '',
            $this->grandTotals->dsp_al ?? $this->rekapRanks->sum(fn($r) => $r->dsp_al ?? 0),
            $this->grandTotals->male2 ?? $this->rekapRanks->sum(fn($r) => $r->male2 ?? 0),
            $this->grandTotals->female2 ?? $this->rekapRanks->sum(fn($r) => $r->female2 ?? 0),
            $this->grandTotals->nyata2 ?? $this->rekapRanks->sum(fn($r) => $r->nyata2 ?? 0),
            $this->grandTotals->plusminus2 ?? $this->rekapRanks->sum(fn($r) => $r->plusminus2 ?? 0),
            '',
            $this->grandTotals->dsp_au ?? $this->rekapRanks->sum(fn($r) => $r->dsp_au ?? 0),
            $this->grandTotals->male3 ?? $this->rekapRanks->sum(fn($r) => $r->male3 ?? 0),
            $this->grandTotals->female3 ?? $this->rekapRanks->sum(fn($r) => $r->female3 ?? 0),
            $this->grandTotals->nyata3 ?? $this->rekapRanks->sum(fn($r) => $r->nyata3 ?? 0),
            $this->grandTotals->plusminus3 ?? $this->rekapRanks->sum(fn($r) => $r->plusminus3 ?? 0),
            '',
            $this->grandTotals->tall ?? $this->rekapRanks->sum(fn($r) => ($r->nyata1 ?? 0)+($r->nyata2 ?? 0)+($r->nyata3 ?? 0))
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet)
{
    // Merge header cells seperti Blade
    $sheet->mergeCells('A1:A2');
    $sheet->mergeCells('B1:B2');
    $sheet->mergeCells('C1:C2');
    $sheet->mergeCells('D1:E1');
    $sheet->mergeCells('F1:F2');
    $sheet->mergeCells('G1:G2');
    $sheet->mergeCells('H1:H2');

    $sheet->mergeCells('I1:I2');
    $sheet->mergeCells('J1:K1');
    $sheet->mergeCells('L1:L2');
    $sheet->mergeCells('M1:M2');
    $sheet->mergeCells('N1:N2');

    $sheet->mergeCells('O1:O2');
    $sheet->mergeCells('P1:Q1');
    $sheet->mergeCells('R1:R2');
    $sheet->mergeCells('S1:S2');
    $sheet->mergeCells('T1:T2');

    $sheet->mergeCells('U1:U2');

    // Header colors
    $sheet->getStyle('A1:U2')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('f0f0f0');

    $sheet->getStyle('J1:K2')->getFill()->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('85C4CC');

    $sheet->getStyle('P1:Q2')->getFill()->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setRGB('00F7F7');

    $totalRows = $this->rekapRanks->count() + ($this->rekapRanks->groupBy('category_id')->count() * 1) + 3; // total baris header + jumlah kategori + total

    // Center align
    $sheet->getStyle('A1:U'.$totalRows)
        ->getAlignment()->setHorizontal('center')
        ->setVertical('center');

    // Borders
    $sheet->getStyle('A1:U'.$totalRows)
        ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

    // Warna baris "Jumlah …" dan "Total Keseluruhan"
    for ($row = 3; $row <= $totalRows; $row++) {
        $cellValue = $sheet->getCell('A'.$row)->getValue();
        if (str_contains($cellValue, 'Jumlah')) {
            $sheet->getStyle('A'.$row.':U'.$row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D9D9D9'); // abu-abu muda
        } elseif (str_contains($cellValue, 'Total Keseluruhan')) {
            $sheet->getStyle('A'.$row.':U'.$row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('A9D0F5'); // biru muda
        }
    }

    // Hitung total baris data (header + data + total kategori)
$totalRows = 2 + $this->rekapRanks->count() + $this->rekapRanks->groupBy('category_id')->count() + 1;

// Beri warna pada baris "Jumlah …" dan "Total Keseluruhan"
for ($row = 3; $row <= $totalRows; $row++) {
    $cellValue = $sheet->getCell('A'.$row)->getValue();
    if (str_contains($cellValue, 'Jumlah')) {
        $sheet->getStyle('A'.$row.':U'.$row)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9D9D9'); // abu-abu muda untuk jumlah kategori
    } elseif ($cellValue === 'Total Keseluruhan') {
        $sheet->getStyle('A'.$row.':U'.$row)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FFFF00'); // kuning cerah untuk total keseluruhan
    }
}

// Warna kolom Jumlah TNI/PNS per matra
$sheet->getStyle('D3:F'.$totalRows)->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('E2EFDA'); // hijau muda

$sheet->getStyle('J3:L'.$totalRows)->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('E2EFDA'); // hijau muda

$sheet->getStyle('P3:R'.$totalRows)->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('E2EFDA'); // hijau muda

    return [];
}

}
