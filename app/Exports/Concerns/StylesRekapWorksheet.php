<?php

namespace App\Exports\Concerns;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

trait StylesRekapWorksheet
{
    public function styles(Worksheet $sheet): array
    {
        $lastColumn = $sheet->getHighestDataColumn();
        $columnCount = Coordinate::columnIndexFromString($lastColumn);
        $lastRow = $sheet->getHighestDataRow();
        $header = 1;
        $tableEnd = $lastRow;

        for ($row = 1; $row <= $lastRow; $row++) {
            $label = (string) $sheet->getCell("A{$row}")->getValue();
            if ($label === 'No.') {
                $header = $row;
            }
            if ($sheet->getCell("B{$row}")->getValue() === 'Jumlah Besar') {
                $tableEnd = $row;
                break;
            }
        }

        $headerEnd = $header + 1;
        $firstData = $header + 2;
        $sheet->setShowGridLines(false);
        $sheet->freezePane("D{$firstData}");
        $sheet->getDefaultRowDimension()->setRowHeight(17);
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->getFont()->setName('Calibri')->setSize(10);

        $sheet->getStyle("A1:{$lastColumn}" . ($header - 1))->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1')->getFont()->setSize(14)->setBold(true)->getColor()->setRGB('17365D');
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->getStyle("A{$header}:{$lastColumn}{$tableEnd}")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'B7C6D5']]],
        ]);
        $sheet->getStyle("B{$firstData}:B{$tableEnd}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle("C{$firstData}:C{$tableEnd}")->getFont()->setBold(true);

        $headerRange = "A{$header}:{$lastColumn}{$headerEnd}";
        $this->fillRekapCells($sheet, $headerRange, '17365D');
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getAlignment()->setWrapText(true);
        $sheet->getRowDimension($header)->setRowHeight(29);
        $sheet->getRowDimension($headerEnd)->setRowHeight(34);

        foreach ($this->rekapColumnGroups() as $index => [$start, $end]) {
            $startColumn = Coordinate::stringFromColumnIndex($start);
            $endColumn = Coordinate::stringFromColumnIndex($end);
            $this->fillRekapCells($sheet, "{$startColumn}{$header}:{$endColumn}{$headerEnd}", ['24517E', '276572', '354A76'][$index % 3]);
        }

        for ($row = $firstData; $row <= $tableEnd; $row++) {
            $firstCell = trim((string) $sheet->getCell("A{$row}")->getValue());
            $label = trim((string) $sheet->getCell("B{$row}")->getValue());
            $range = "A{$row}:{$lastColumn}{$row}";

            if ($label === 'Jumlah Besar') {
                $this->fillRekapCells($sheet, $range, 'D9EEDC');
                $sheet->getStyle($range)->getFont()->setBold(true);
                $sheet->getStyle($range)->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM);
                $sheet->getRowDimension($row)->setRowHeight(21);
            } elseif (str_starts_with($label, 'Jumlah ')) {
                $this->fillRekapCells($sheet, $range, 'FFF0CC');
                $sheet->getStyle($range)->getFont()->setBold(true);
            } elseif ($firstCell !== '' && $label === '') {
                $this->fillRekapCells($sheet, $range, 'E3EBF5');
                $sheet->getStyle($range)->getFont()->setBold(true);
                $sheet->getStyle($range)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
        }

        if ($lastRow > $tableEnd) {
            $sheet->getStyle("A{$lastRow}")->getFont()->setItalic(true)->getColor()->setRGB('506174');
        }

        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getColumnDimension('B')->setWidth(26);
        for ($column = 3; $column <= $columnCount; $column++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($column))->setWidth(11);
        }

        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize($columnCount > 14 ? PageSetup::PAPERSIZE_A3 : PageSetup::PAPERSIZE_A4)
            ->setFitToWidth($columnCount > 30 ? 0 : 1)
            ->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd($header, $headerEnd)
            ->setColumnsToRepeatAtLeftByStartAndEnd('A', 'C')
            ->setPrintArea("A1:{$lastColumn}{$lastRow}");

        return [];
    }

    protected function rekapColumnGroups(): array
    {
        return [];
    }

    private function fillRekapCells(Worksheet $sheet, string $range, string $color): void
    {
        $sheet->getStyle($range)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($color);
    }
}
