<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MasterRankExport implements FromArray, WithStyles, ShouldAutoSize
{
    protected $masterRanks;
    protected int $dataCount = 0;

    public function __construct($masterRanks, $grandTotals = null)
    {
        $this->masterRanks = $masterRanks;
        $this->dataCount = $masterRanks ? $masterRanks->count() : 0;
    }

    public function array(): array
    {
        $rows = [];

        $rows[] = ['DATA MASTER RANK'];
        $rows[] = ['Diekspor pada: ' . now()->format('d-m-Y H:i')];
        $rows[] = [
            'No',
            'Kode Pangkat',
            'Nama Pangkat',
            'Kategori',
            'Status',
            'DSP AD',
            'DSP AL',
            'DSP AU',
            'DSP PNS',
            'Total DSP',
        ];

        $totalAd = 0;
        $totalAl = 0;
        $totalAu = 0;
        $totalPns = 0;
        $no = 1;

        foreach ($this->masterRanks as $rank) {
            $dspAd = (int) ($rank->dsp_ad ?? 0);
            $dspAl = (int) ($rank->dsp_al ?? 0);
            $dspAu = (int) ($rank->dsp_au ?? 0);
            $dspPns = (int) ($rank->dsp_pns ?? 0);
            $rowTotal = $dspAd + $dspAl + $dspAu + $dspPns;

            $totalAd += $dspAd;
            $totalAl += $dspAl;
            $totalAu += $dspAu;
            $totalPns += $dspPns;

            $rows[] = [
                $no++,
                $rank->code ?? '-',
                $rank->name ?? '-',
                $rank->category?->name ?? '-',
                $rank->active === 'Y' ? 'Aktif' : 'Nonaktif',
                $dspAd,
                $dspAl,
                $dspAu,
                $dspPns,
                $rowTotal,
            ];
        }

        $rows[] = [
            '',
            '',
            'Total',
            '',
            '',
            $totalAd,
            $totalAl,
            $totalAu,
            $totalPns,
            $totalAd + $totalAl + $totalAu + $totalPns,
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $headerRow = 3;
        $firstDataRow = 4;
        $totalRow = $firstDataRow + $this->dataCount;

        // Title rows
        $sheet->mergeCells('A1:J1');
        $sheet->mergeCells('A2:J2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFont()->setSize(10)->setItalic(true);

        // Header row
        $sheet->getStyle("A{$headerRow}:J{$headerRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$headerRow}:J{$headerRow}")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E9ECEF');
        $sheet->getStyle("A{$headerRow}:J{$headerRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Table borders
        $sheet->getStyle("A{$headerRow}:J{$totalRow}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Data alignment
        if ($this->dataCount > 0) {
            $lastDataRow = $totalRow - 1;
            $sheet->getStyle("A{$firstDataRow}:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$firstDataRow}:E{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$firstDataRow}:J{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        // Total row
        $sheet->mergeCells("A{$totalRow}:E{$totalRow}");
        $sheet->setCellValue("A{$totalRow}", 'Total');
        $sheet->getStyle("A{$totalRow}:J{$totalRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$totalRow}:J{$totalRow}")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9E2EC');
        $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("F{$totalRow}:J{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        return [];
    }
}
