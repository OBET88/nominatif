<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PositionsExport implements FromArray, WithStyles, ShouldAutoSize
{
    protected $positions;
    protected int $dataCount = 0;

    public function __construct($positions)
    {
        $this->positions = $positions;
        $this->dataCount = $positions ? $positions->count() : 0;
    }

    public function array(): array
    {
        $rows = [];

        $rows[] = ['DATA MASTER JABATAN (POSITIONS)'];
        $rows[] = ['Diekspor pada: ' . now()->format('d-m-Y H:i')];
        $rows[] = [
            'No',
            'Kode',
            'Jabatan',
            'Deskripsi',
            'Departemen',
            'Level',
            'Status',
            'Ketersediaan',
        ];

        $no = 1;
        foreach ($this->positions as $pos) {
            $statusLabel = match ($pos->status) {
                'P' => 'Promosi',
                'M' => 'Mantap',
                default => '-',
            };

            $rows[] = [
                $no++,
                $pos->code ?? '-',
                $pos->name ?? '-',
                $pos->description ?? '-',
                $pos->department?->name ?? '-',
                $pos->level?->name ?? '-',
                $statusLabel,
                $pos->taken === 'Y' ? 'Terisi' : 'Kosong',
            ];
        }

        $rows[] = [
            'Total Jabatan',
            '',
            $this->dataCount . ' jabatan',
            '',
            '',
            '',
            '',
            '',
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $headerRow = 3;
        $firstDataRow = 4;
        $totalRow = $firstDataRow + $this->dataCount;

        // Title rows
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFont()->setSize(10)->setItalic(true);

        // Header row
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E9ECEF');
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Table borders
        $sheet->getStyle("A{$headerRow}:H{$totalRow}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Data alignment
        if ($this->dataCount > 0) {
            $lastDataRow = $totalRow - 1;
            $sheet->getStyle("A{$firstDataRow}:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G{$firstDataRow}:H{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Total row
        $sheet->mergeCells("A{$totalRow}:B{$totalRow}");
        $sheet->mergeCells("C{$totalRow}:H{$totalRow}");
        $sheet->getStyle("A{$totalRow}:H{$totalRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$totalRow}:H{$totalRow}")->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9E2EC');
        $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }
}
