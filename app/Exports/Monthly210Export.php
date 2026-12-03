<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class Monthly210Export implements FromArray, WithHeadings, WithStyles, WithStrictNullComparison
{
    protected $rows;
    protected $total;
    protected $title;

    public function __construct($rows, $total, $title)
    {
        $this->rows  = $rows;
        $this->total = $total;
        $this->title = $title;
    }

    // ==========================
    // HEADER BERTINGKAT
    // ==========================
    public function headings(): array
    {
        return [
            [
                'NO','GOLONGAN RUANG','DSP',
                'NYATA','','',
                'WARAKAWURI','','',
                'TOTAL','','',
                'SUAMI','ISTRI','JUMLAH','ANAK MENDAPAT TUNJANGAN','KET'
            ],
            [
                '','','',
                'PRIA','WANITA','JUMLAH',
                'PRIA','WANITA','JUMLAH',
                'PRIA','WANITA','JUMLAH',
                '','','','',''
            ],
        ];
    }

    // ==========================
    // DATA UTAMA
    // ==========================
    public function array(): array
    {
        $output = [];

        $no = 1;
        foreach ($this->rows as $row) {
            $output[] = [
                $no++,
                $row->name,
                ($row->dspRows ?? 1) > 0 ? ($row->groupDsp ?? $row->dsp) : null,
                $row->male,
                $row->female,
                $row->total_all,

                $row->duda,
                $row->janda,
                $row->total_duda_janda,

                $row->total_male,
                $row->total_female,
                $row->total_all_fm,

                $row->suami,
                $row->istri,
                $row->total_suami_istri,

                $row->anak,
                ''
            ];
        }

        // ==========================
        // BARIS TOTAL
        // ==========================
        $output[] = [
            'TOTAL', '', $this->total->dsp,
            $this->total->male,
            $this->total->female,
            $this->total->total_all,

            $this->total->duda,
            $this->total->janda,
            $this->total->total_duda_janda,

            $this->total->total_male,
            $this->total->total_female,
            $this->total->total_all_fm,

            $this->total->suami,
            $this->total->istri,
            $this->total->total_suami_istri,

            $this->total->anak,
            ''
        ];

        return $output;
    }

    // ==========================
    // MERGE HEADER & STYLING
    // ==========================
    public function styles(Worksheet $sheet)
{
    // Merge header
    $sheet->mergeCells('A1:A2');
    $sheet->mergeCells('B1:B2');
    $sheet->mergeCells('C1:C2');

    $sheet->mergeCells('D1:F1');
    $sheet->mergeCells('G1:I1');
    $sheet->mergeCells('J1:L1');

    $sheet->mergeCells('M1:M2');
    $sheet->mergeCells('N1:N2');
    $sheet->mergeCells('O1:O2');

    $sheet->mergeCells('P1:P2'); // ANAK MENDAPAT TUNJANGAN
    $sheet->mergeCells('Q1:Q2'); // KET

    $dataRow = 3;
    foreach ($this->rows as $row) {
        $span = $row->dspRows ?? 1;
        if ($span > 1) {
            $sheet->mergeCells('C' . $dataRow . ':C' . ($dataRow + $span - 1));
        }
        $dataRow++;
    }

    // Header style
    $sheet->getStyle('A1:Q2')->getFont()->setBold(true);
    $sheet->getStyle('A1:Q2')->getAlignment()->setHorizontal('center');
    $sheet->getStyle('A1:Q2')->getAlignment()->setVertical('center');
    $sheet->getStyle('A1:Q2')->getBorders()->getAllBorders()->setBorderStyle('thin');

    // WRAP TEXT untuk kolom ANAK MENDAPAT TUNJANGAN
    $sheet->getStyle('P1:P2')->getAlignment()->setWrapText(true);

    // Body style
    $lastRow = count($this->rows) + 3;
    $sheet->getStyle("A3:Q{$lastRow}")
        ->getBorders()->getAllBorders()->setBorderStyle('thin');

        // Auto width semua kolom A–Q
    foreach (range('A', 'Q') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    return [];
}

}
