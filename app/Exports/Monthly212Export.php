<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class Monthly212Export implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $grandTotals;

    public function __construct($data, $grandTotals)
    {
        $this->data = $data;
        $this->grandTotals = $grandTotals;
    }

    public function headings(): array
    {
        return [
            // Baris 1
            [
                'NO', 
                'GOLONGAN RUANG',
                // KATEGORI (colspan=22)
                'KATEGORI','','','','','','','','','','','','','','','','','','','','','',
                'PNS TNI','',
                'JUMLAH',
                'KET'
            ],

            // Baris 2
            [
                '', '',
                'AKTIF ORGANIK SATUAN','','','','','','',
                'NON AKTIF ORGANIK SATUAN','','','','','','','','','','','','','','',
                '', '',
                '',
                ''
            ],

            // Baris 3
            [
                '', '',
                'PNS','', 
                'CPNS','',
                'MILTIT','',
                'JUMLAH','',

                // NON AKTIF
                'BEBAS TUGAS','',
                'DIPEKERJAKAN','',
                'DIPERBANTUKAN','',
                'LF','',
                'SBG PJB NGR','',
                'SKORSING','',
                'JUMLAH','',

                // PNS TNI
                'P','W',

                // JUMLAH
                '',

                // KET
                ''
            ],

            // Baris 4 → Header P/W
            [
                '', '',
                'P','W',
                'P','W',
                'P','W',
                'P','W',

                'P','W',
                'P','W',
                'P','W',
                'P','W',
                'P','W',
                'P','W',
                'P','W',

                'P','W',

                '',
                ''
            ]
        ];
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->data as $rank) {
            $rows[] = [
                $no++,
                $rank->name,

                // AKTIF ORGANIK → P W P W P W P W
                $rank->male4 ?? 0,
                $rank->female4 ?? 0,
                $rank->male5 ?? 0,
                $rank->female5 ?? 0,
                0, 0,
                $rank->organicMale, $rank->organicFemale,
                0, 0, 0, 0,
                $rank->bpMale, $rank->bpFemale,
                $rank->lfMale, $rank->lfFemale,
                0, 0, 0, 0,
                $rank->nonOrganicMale, $rank->nonOrganicFemale,

                $rank->totalmale ?? 0,
                $rank->totalfemale ?? 0,

                // JUMLAH
                $rank->alltotal ?? 0,

                // KET
                ''
            ];
        }

        // Baris Grand Total
        $rows[] = [
            'TOTAL','',

            $this->grandTotals->male4 ?? 0,
            $this->grandTotals->female4 ?? 0,
            $this->grandTotals->male5 ?? 0,
            $this->grandTotals->female5 ?? 0,
                0, 0,
                $this->grandTotals->organicMale, $this->grandTotals->organicFemale,
                0, 0, 0, 0,
                $this->grandTotals->bpMale, $this->grandTotals->bpFemale,
                $this->grandTotals->lfMale, $this->grandTotals->lfFemale,
                0, 0, 0, 0,
                $this->grandTotals->nonOrganicMale, $this->grandTotals->nonOrganicFemale,

                $this->grandTotals->totalmale ?? 0,
            $this->grandTotals->totalfemale ?? 0,

            $this->grandTotals->alltotal ?? 0,
            ''
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        // Rowspan
        $sheet->mergeCells('A1:A4');
        $sheet->mergeCells('B1:B4');

        // KATEGORI
        $sheet->mergeCells('C1:X1'); // 22 kolom

        // PNS TNI
        $sheet->mergeCells('Y1:Z4');

        // JUMLAH
        $sheet->mergeCells('AA1:AA4');

        // KET
        $sheet->mergeCells('AB1:AB4');

        // Baris 2
        $sheet->mergeCells('C2:J2');  // AKTIF 8 kolom
        $sheet->mergeCells('K2:X2');  // NON AKTIF 14 kolom

        // Baris 3
        $sheet->mergeCells('C3:D3');  // PNS
        $sheet->mergeCells('E3:F3');  // CPNS
        $sheet->mergeCells('G3:H3');  // MILTIT
        $sheet->mergeCells('I3:J3');  // JUMLAH

        // NON AKTIF 7 kelompok
        $sheet->mergeCells('K3:L3');
        $sheet->mergeCells('M3:N3');
        $sheet->mergeCells('O3:P3');
        $sheet->mergeCells('Q3:R3');
        $sheet->mergeCells('S3:T3');
        $sheet->mergeCells('U3:V3');
        $sheet->mergeCells('W3:X3');

        // Style umum
        $sheet->getStyle('A1:AB4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:AB4')->getAlignment()->setVertical('center');
        $sheet->getStyle('A1:AB4')->getAlignment()->setWrapText(true);

        // Border seluruh tabel
        $lastRow = count($this->data) + 5;
        $sheet->getStyle("A1:AB{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle('thin');

        return [];
    }
}
