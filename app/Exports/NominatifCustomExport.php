<?php

namespace App\Exports;

use App\Helpers\NumberHelper;
use App\Livewire\NominatifCustom;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NominatifCustomExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $query;
    protected array $selectedColumns;
    private array $departmentRows = [];

    public function __construct($query, array $selectedColumns = [])
    {
        $this->query = $query;
        $this->selectedColumns = $selectedColumns;
    }

    public function collection()
    {
        $rows = collect();
        $no = 1;
        $roman = 1;
        $alpha = 1;
        $rowNumber = 6; // baris 1-3 = judul, 4-5 = 2 baris header
        $totalCols = 8 + count($this->selectedColumns);

        foreach ($this->query->get() as $department) {
            if ($department->alias1) {
                $rows->push($this->padRow(['', NumberHelper::toRoman($roman++), $department->alias1], $totalCols));
                $this->departmentRows[] = $rowNumber++;
            }

            if ($department->alias2) {
                $rows->push($this->padRow(['', NumberHelper::toAlphabet($alpha++), $department->alias2], $totalCols));
                $this->departmentRows[] = $rowNumber++;
            }

            if ($department->alias3) {
                $rows->push($this->padRow(['', '', $department->alias3], $totalCols));
                $this->departmentRows[] = $rowNumber++;
            }

            foreach ($department->position ?? [] as $i => $position) {
                $p = $position->personel;
                $row = [
                    $no++,
                    $i + 1,
                    $position->name ?? '',
                    $p->name ?? '(Belum diisi personel)',
                    trim(($p->rank->name ?? '') . ' ' . ($p->korps ?? '')),
                    $position->status ?? '',
                    $p?->branch?->name
                        ? ($p->branch->name . ($p->rank?->category?->name ? ' / ' . $p->rank->category->name : ''))
                        : '-',
                    $p?->nrp ? ' ' . $p->nrp : '-',
                ];

                foreach ($this->selectedColumns as $colKey) {
                    $val = NominatifCustom::formatColumnValue($p, $colKey);
                    // Hindari scientific notation pada nomor identitas di Excel
                    if (in_array($colKey, ['nik', 'npwp', 'no_bpjs', 'marriage_certificate_number'], true) && $val !== '-') {
                        $val = ' ' . $val;
                    }
                    $row[] = $val;
                }

                $rows->push($row);
                $rowNumber++;
            }

            $rows->push(['']);
            $rowNumber++;
        }

        return $rows;
    }

    public function headings(): array
    {
        $row1 = ['Nomor', '', 'Jabatan', 'Nama', 'Pangkat', 'M/P', 'Matra', 'NRP/NIP'];
        $row2 = ['Urut', 'Bag', '', '', '', '', '', ''];

        foreach ($this->selectedColumns as $colKey) {
            $row1[] = NominatifCustom::COLUMN_OPTIONS[$colKey] ?? $colKey;
            $row2[] = '';
        }

        return [$row1, $row2];
    }

    public function styles(Worksheet $sheet)
    {
        $totalCols = 8 + count($this->selectedColumns);
        $lastCol = Coordinate::stringFromColumnIndex($totalCols);

        // Gabung header "Nomor" di baris 1-2, dan kolom lain vertikal
        $sheet->mergeCells('A1:B1');
        foreach (range(3, $totalCols) as $colIndex) {
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->mergeCells("{$colLetter}1:{$colLetter}2");
        }

        $sheet->getStyle("A:B")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("A:B")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("E:{$lastCol}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("E:{$lastCol}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // Sisipkan 3 baris judul di atas
        $sheet->insertNewRowBefore(1, 3);

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValue('A1', 'DAFTAR NOMINATIF PERSONEL (CUSTOM)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->setCellValue('A2', 'PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("A3:{$lastCol}3");
        $sheet->setCellValue('A3', 'Dicetak pada: ' . Carbon::now()->format('d F Y'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Styling 2 baris header tabel (baris 4-5)
        $sheet->getStyle("A4:{$lastCol}5")->getFont()->setBold(true);
        $sheet->getStyle("A4:{$lastCol}5")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("A4:{$lastCol}5")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A4:{$lastCol}5")->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('C6EFCE');

        // Border semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A4:{$lastCol}{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Warna latar belakang baris departemen
        foreach ($this->departmentRows as $rowIndex) {
            $sheet->getStyle("A{$rowIndex}:{$lastCol}{$rowIndex}")
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E0E0E0');
            $sheet->getStyle("A{$rowIndex}:{$lastCol}{$rowIndex}")
                ->getFont()->setBold(true);
        }

        foreach (range(1, $totalCols) as $colIndex) {
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        return [];
    }

    private function padRow(array $prefix, int $totalCols): array
    {
        return array_pad($prefix, $totalCols, '');
    }
}
