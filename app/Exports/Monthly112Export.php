<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class Monthly112Export implements FromCollection, WithStyles, ShouldAutoSize
{
    protected $rekapBranches;
    protected $grandTotal;
    protected $headSlot;

    public function __construct($rekapBranches, $grandTotal, $headSlot = '')
    {
        $this->rekapBranches = $rekapBranches;
        $this->grandTotal = $grandTotal;
        $this->headSlot = $headSlot;
    }

    /**
     * Build the rows. We'll include for each branch:
     *  - 4 header rows (as data rows) to mimic the <thead> in blade
     *  - data rows per rank
     *  - subtotal row
     *  - blank spacer
     *
     * Each data row contains 17 columns (A..Q) matching the blade layout:
     * 1 NO
     * 2 PANGKAT
     * 3 AKTIF PRIA
     * 4 AKTIF WANITA
     * 5 AKTIF JUMLAH
     * 6 LF PRIA
     * 7 LF WANITA
     * 8 SKORSING PRIA
     * 9 SKORSING WANITA
     * 10 MPP PRIA
     * 11 MPP WANITA
     * 12 NONAKTIF JUMLAH PRIA
     * 13 NONAKTIF JUMLAH WANITA
     * 14 JUMLAH BESAR PRIA
     * 15 JUMLAH BESAR WANITA
     * 16 JUMLAH BESAR JUMLAH
     * 17 KET
     */
    public function collection()
    {
        $rows = collect();
        $no = 1;

        // header block template (4 rows) as in blade
        $h1 = [
            'NO','PANGKAT',
            'KATEGORI','','','','','','','','','','',
            'JUMLAH BESAR','','','KET'
        ];
        $h2 = [
            '','',
            'AKTIF ORGANIK SATUAN','','',
            'NON AKTIF ORGANIK SATUAN','','','','','','','','',
            '','','',''
        ];
        $h3 = [
            '','',
            '','',
            '',
            'LF','','SKORSING','','MPP','','JUMLAH','','','',
            '',''
        ];
        $h4 = [
            '','',
            'PRIA','WANITA','JUMLAH',
            'PRIA','WANITA','PRIA','WANITA','PRIA','WANITA','PRIA','WANITA',
            'PRIA','WANITA','JUMLAH',
            ''
        ];

        foreach ($this->rekapBranches as $branch) {

            // push branch title as a single row above its table (we will style/merge it later)
            $rows->push(array_merge([ 'BRANCH: ' . $branch['branch'] ], array_fill(0, 16, '')));

            // push the 4 header rows for this branch's table
            $rows->push($h1);
            $rows->push($h2);
            $rows->push($h3);
            $rows->push($h4);

            // data rows per rank
            foreach ($branch['rows'] as $i => $rank) {
                $rows->push([
                    $i + 1,
                    $rank->name ?? '',
                    $rank->organicMale ?? 0,
                    $rank->organicFemale ?? 0,
                    $rank->organicTotal ?? 0,
                    $rank->lfMale ?? 0, $rank->lfFemale ?? 0, '', '', '', '', $rank->nonOrganicMale ?? 0, $rank->nonOrganicFemale ?? 0,
                    $rank->male ?? 0,
                    $rank->female ?? 0,
                    $rank->total ?? 0,
                    ''
                ]);
            }

            // subtotal per branch (Total ...)
            $t = $branch['total'];
            $rows->push([
                '',
                'Total ' . $branch['branch'],
                $t->organicMale ?? 0,
                $t->organicFemale ?? 0,
                $t->organicTotal ?? 0,
                $t->lfMale ?? 0, $t->lfFemale ?? 0, '', '', '', '', $t->nonOrganicMale ?? 0, $t->nonOrganicFemale ?? 0,
                $t->male ?? 0,
                $t->female ?? 0,
                $t->total ?? 0,
                ''
            ]);

            // spacer row
            $rows->push(array_fill(0, 17, ''));
        }

        // grand total block at the very end
        $rows->push(array_fill(0, 17, ''));
        $rows->push([
            '', 'GRAND TOTAL',
            $this->grandTotal->organicMale ?? 0,
            $this->grandTotal->organicFemale ?? 0,
            $this->grandTotal->organicTotal ?? 0,
            $this->grandTotal->lfMale ?? 0, $this->grandTotal->lfFemale ?? 0, '', '', '', '', $this->grandTotal->nonOrganicMale ?? 0, $this->grandTotal->nonOrganicFemale ?? 0,
            $this->grandTotal->male ?? 0,
            $this->grandTotal->female ?? 0,
            $this->grandTotal->total_person ?? 0,
            ''
        ]);

        return $rows;
    }

    /**
     * We'll style the sheet dynamically:
     *  - insert top title block (A1:Q1 etc)
     *  - find every header block (we detect header start by the value 'KATEGORI' in column C)
     *    and apply merges and header styling for that block (rows r..r+3)
     *  - merge and style branch title rows (we detect row where col A starts with 'BRANCH:')
     *  - style subtotal rows (detect if column B starts with 'Total ')
     *  - style grand total
     */
    public function styles(Worksheet $sheet)
    {
        // Insert 4 rows at very top for main title / unit / form / printed date
        $sheet->insertNewRowBefore(1, 4);

        // Merge and set main title
        $sheet->mergeCells('A1:Q1');
        $sheet->setCellValue('A1', 'DAFTAR REKAP PERSONEL');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subtitle (unit)
        $sheet->mergeCells('A2:Q2');
        $sheet->setCellValue('A2', 'PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Form / headSlot
        $sheet->mergeCells('A3:Q3');
        $sheet->setCellValue('A3', $this->headSlot ?: 'Formulir Pers-112.1');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Printed date
        $sheet->mergeCells('A4:Q4');
        $sheet->setCellValue('A4', 'Dicetak pada: ' . Carbon::now()->format('d F Y'));
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $lastRow = $sheet->getHighestRow();

        // Now scan all rows to find header blocks and branch title rows & subtotal rows
        for ($r = 1; $r <= $lastRow; $r++) {
            $cellC = $sheet->getCell("C{$r}")->getValue();
            $cellA = $sheet->getCell("A{$r}")->getValue();
            $cellB = $sheet->getCell("B{$r}")->getValue();

            // 1) Header block detection: first header row contains 'KATEGORI' in column C
            if (is_string($cellC) && strtoupper(trim($cellC)) === 'KATEGORI') {
                // header block spans rows r..r+3, columns A..Q
                $r1 = $r;       // first header row
                $r2 = $r + 1;   // second header row
                $r3 = $r + 2;   // third header row
                $r4 = $r + 3;   // fourth header row (PRIA/WANITA/etc)

                // merge NO and PANGKAT (rowspan 4)
                $sheet->mergeCells("A{$r1}:A{$r4}");
                $sheet->mergeCells("B{$r1}:B{$r4}");

                // merge KATEGORI across C..M on row r1
                $sheet->mergeCells("C{$r1}:M{$r1}");

                // AKTIF ORGANIK SATUAN spans C (r2) to E (r3)
                $sheet->mergeCells("C{$r2}:E{$r3}");

                // NON AKTIF spans F..M on row r2
                $sheet->mergeCells("F{$r2}:M{$r2}");

                // subgroups in row r3 (LF, SKORSING, MPP, JUMLAH)
                $sheet->mergeCells("F{$r3}:G{$r3}"); // LF (2 cols)
                $sheet->mergeCells("H{$r3}:I{$r3}"); // SKORSING
                $sheet->mergeCells("J{$r3}:K{$r3}"); // MPP
                $sheet->mergeCells("L{$r3}:M{$r3}"); // JUMLAH (nonaktif)

                // JUMLAH BESAR: colspan 3 (N..P) and rowspan 3 (r1..r3)
                $sheet->mergeCells("N{$r1}:P{$r3}");

                // KET column rowspan 4 (Q)
                $sheet->mergeCells("Q{$r1}:Q{$r4}");

                // Style header block (background + bold + center)
                $sheet->getStyle("A{$r1}:Q{$r4}")->getFont()->setBold(true);
                $sheet->getStyle("A{$r1}:Q{$r4}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle("A{$r1}:Q{$r4}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F0F0F0');

                // adjust header font-size slightly
                $sheet->getStyle("A{$r1}:Q{$r1}")->getFont()->setSize(11);
            }

            // 2) Branch title detection: we added rows with A = 'BRANCH: name'
            if (is_string($cellA) && str_starts_with($cellA, 'BRANCH:')) {
                // merge A..Q for this row and style
                $sheet->mergeCells("A{$r}:Q{$r}");
                $sheet->getStyle("A{$r}:Q{$r}")->getFont()->setBold(true);
                $sheet->getStyle("A{$r}:Q{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("A{$r}:Q{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9E1F2');
            }

            // 3) Subtotal detection: column B contains 'Total ' prefix
            if (is_string($cellB) && str_starts_with(strtoupper($cellB), 'TOTAL')) {
                $sheet->getStyle("A{$r}:Q{$r}")->getFont()->setBold(true);
                $sheet->getStyle("A{$r}:Q{$r}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E0E0E0');
            }
        }

        // Apply thin borders for all data area (after headers and blocks)
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A5:Q{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Center numerical columns generally (columns 1,3,4,5,6...16)
        $numberCols = ['A','C','D','E','F','G','H','I','J','K','L','M','N','O','P'];
        foreach ($numberCols as $col) {
            $sheet->getStyle("{$col}5:{$col}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
        }

        // Make sure grand total row bold (detect row with 'GRAND TOTAL' in col B)
        for ($r = 1; $r <= $lastRow; $r++) {
            $valB = $sheet->getCell("B{$r}")->getValue();
            if (is_string($valB) && strtoupper(trim($valB)) === 'GRAND TOTAL') {
                $sheet->getStyle("A{$r}:Q{$r}")->getFont()->setBold(true);
                $sheet->getStyle("A{$r}:Q{$r}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFF2CC');
            }
        }

        return [];
    }
}
