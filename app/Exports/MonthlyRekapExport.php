<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class MonthlyRekapExport implements FromCollection, WithStyles, ShouldAutoSize
{
    public $ranksTNI;
    public $ranksPNS;
    public $rekap;
    public $branchTNI;
    public $branchPNS;

    public function __construct($ranksTNI, $ranksPNS, $rekap, $branchTNI, $branchPNS)
    {
        $this->ranksTNI  = $ranksTNI;
        $this->ranksPNS  = $ranksPNS;
        $this->rekap     = $rekap;
        $this->branchTNI = $branchTNI;
        $this->branchPNS = $branchPNS;
    }

    public function collection()
    {
        $rows = [];

        // ============================
        //        JUDUL UTAMA
        // ============================
        $rows[] = ["REKAP BULANAN"];
        $rows[] = [];

        // ============================
        //        BAGIAN TNI
        // ============================
        $rows[] = ["REKAP TNI"];

        // HEADER BARIS 1 (No, Branch, Rank..., Jumlah, Total)
        $rows[] = $this->headerRow1($this->ranksTNI);

        // HEADER BARIS 2 (L/P per rank)
        $rows[] = $this->headerRow2($this->ranksTNI);

        // ISI DATA BARIS TNI
        foreach ($this->branchTNI as $i => $branch) {
            $rows[] = $this->dataRow($i + 1, $branch, $this->ranksTNI);
        }

        // GRAND TOTAL
        $rows[] = $this->grandRow($this->branchTNI, $this->ranksTNI);

        $rows[] = [];
        $rows[] = [];

        // ============================
        //         BAGIAN PNS
        // ============================
        $rows[] = ["REKAP PNS"];

        $rows[] = $this->headerRow1($this->ranksPNS);
        $rows[] = $this->headerRow2($this->ranksPNS);

        foreach ($this->branchPNS as $i => $branch) {
            $rows[] = $this->dataRow($i + 1, $branch, $this->ranksPNS);
        }

        $rows[] = $this->grandRow($this->branchPNS, $this->ranksPNS);

        return new Collection($rows);
    }

    // ============================
    //     HEADER BARIS 1
    // ============================
    private function headerRow1($ranks)
    {
        $row = ["No", "Branch"];

        foreach ($ranks as $rank) {
            $row[] = $rank->name;
            $row[] = ""; // colspan 2
        }

        $row[] = "Jumlah";
        $row[] = "";
        $row[] = "Total";

        return $row;
    }

    // ============================
    //     HEADER BARIS 2
    // ============================
    private function headerRow2($ranks)
    {
        $row = ["", ""]; // No, Branch kosong

        foreach ($ranks as $rank) {
            $row[] = "L";
            $row[] = "P";
        }

        $row[] = "L";
        $row[] = "P";
        $row[] = "";

        return $row;
    }

    // ============================
    //     ISI DATA PER BARIS
    // ============================
    private function dataRow($no, $branch, $ranks)
    {
        $row = [$no, $branch->name];
        $tMale = 0;
        $tFemale = 0;

        foreach ($ranks as $rank) {

            $male = $this->rekap
                ->where('branch_id', $branch->id)
                ->where('rank_id', $rank->id)
                ->where('gender_id', 1)
                ->first()->total ?? 0;

            $female = $this->rekap
                ->where('branch_id', $branch->id)
                ->where('rank_id', $rank->id)
                ->where('gender_id', 2)
                ->first()->total ?? 0;

            $row[] = $male;
            $row[] = $female;

            $tMale   += $male;
            $tFemale += $female;
        }

        $row[] = $tMale;
        $row[] = $tFemale;
        $row[] = $tMale + $tFemale;

        return $row;
    }

    // ============================
    //       GRAND TOTAL
    // ============================
    private function grandRow($branches, $ranks)
    {
        $row = ["Grand Total", ""];

        $sumMale = 0;
        $sumFemale = 0;

        foreach ($ranks as $rank) {

            $male = 0;
            $female = 0;

            foreach ($branches as $branch) {
                $male += $this->rekap
                    ->where('branch_id', $branch->id)
                    ->where('rank_id', $rank->id)
                    ->where('gender_id', 1)
                    ->first()->total ?? 0;

                $female += $this->rekap
                    ->where('branch_id', $branch->id)
                    ->where('rank_id', $rank->id)
                    ->where('gender_id', 2)
                    ->first()->total ?? 0;
            }

            $row[] = $male;
            $row[] = $female;

            $sumMale   += $male;
            $sumFemale += $female;
        }

        $row[] = $sumMale;
        $row[] = $sumFemale;
        $row[] = $sumMale + $sumFemale;

        return $row;
    }

    // ============================
    //       STYLING EXCEL
    // ============================
    public function styles(Worksheet $sheet)
{
    $highestRow = $sheet->getHighestRow();
    $highestCol = $sheet->getHighestColumn();

    // =========================
    // JUDUL UTAMA
    // =========================
    $sheet->mergeCells("A1:{$highestCol}1");
    $sheet->getStyle("A1")->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('FFFFFF');
    $sheet->getStyle("A1")->getAlignment()->setHorizontal('center')->setVertical('center');
    $sheet->getStyle("A1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4CAF50'); // hijau TNI

    // =========================
    // BORDER UNTUK SEMUA SEL
    // =========================
    $sheet->getStyle("A1:{$highestCol}{$highestRow}")
        ->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

    // =========================
    // HEADER BARIS 1 & 2
    // =========================
    $tableIndex = 0;
    for ($r = 4; $r <= $highestRow; $r++) {
        $firstCell = $sheet->getCell("A{$r}")->getValue();

        if ($firstCell === "No") {
            $activeRanks = $tableIndex === 0 ? $this->ranksTNI : $this->ranksPNS;
            $tableIndex++;
            $lastColIndex = 2 + ($activeRanks->count() * 2) + 3;
            $tableEndCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColIndex);

            // Merge header rank L/P
            $col = 3;
            foreach ($activeRanks as $rank) {
                $sheet->mergeCellsByColumnAndRow($col, $r, $col + 1, $r);
                $sheet->getStyleByColumnAndRow($col, $r, $col + 1, $r)
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('BBDEFB'); // biru header
                $sheet->getStyleByColumnAndRow($col, $r, $col + 1, $r)->getFont()->setBold(true);
                $col += 2;
            }

            // Jumlah & Total
            $sheet->getStyle("{$sheet->getCellByColumnAndRow($col, $r)->getCoordinate()}:{$tableEndCol}{$r}")
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('BBDEFB');
            $sheet->getStyle("{$sheet->getCellByColumnAndRow($col, $r)->getCoordinate()}:{$tableEndCol}{$r}")
                ->getFont()->setBold(true);

            // Header Baris 2 (L/P)
            $sheet->getStyle("A" . ($r + 1) . ":{$tableEndCol}" . ($r + 1))
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E3F2FD'); // biru lebih terang
            $sheet->getStyle("A" . ($r + 1) . ":{$tableEndCol}" . ($r + 1))
                ->getFont()->setBold(true);
        }

        if ($firstCell === "Grand Total") {
            $sheet->getStyle("A{$r}:{$highestCol}{$r}")
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('FFE082'); // oranye/kuning
            $sheet->getStyle("A{$r}:{$highestCol}{$r}")->getFont()->setBold(true);
        }
    }

    // =========================
    // WARNA BARIS DATA GANJIL/GENAP
    // =========================
    for ($r = 6; $r <= $highestRow; $r++) {
        $firstCell = $sheet->getCell("A{$r}")->getValue();
        if (is_numeric($firstCell)) { // asumsi nomor data selalu numeric
            if ($r % 2 == 0) {
                $sheet->getStyle("A{$r}:{$highestCol}{$r}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F1F8E9'); // hijau muda
            }
        }
    }

    // =========================
    // CENTER ALL CELLS
    // =========================
    $sheet->getStyle("A1:{$highestCol}{$highestRow}")
        ->getAlignment()->setHorizontal('center')->setVertical('center');

    return [];
}

}
