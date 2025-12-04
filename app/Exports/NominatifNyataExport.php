<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

use Carbon\Carbon;

class NominatifNyataExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $query;
    private $departmentRows = [];

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        $rows = collect();
        $no = 1;
        $roman = 1;
        $alpha = 1;
        $rowNumber = 5; // Data mulai di bawah header (1–3 = judul, 4–5 = heading)

        foreach ($this->query->get() as $department) {
            // === Alias 1 ===
            if ($department->alias1) {
                $rows->push(['', $this->toRoman($roman++), $department->alias1, '', '', '', '', '', '']);
                $this->departmentRows[] = $rowNumber++;
            }

            // === Alias 2 ===
            if ($department->alias2) {
                $rows->push(['', $this->toAlphabet($alpha++), $department->alias2, '', '', '', '', '', '']);
                $this->departmentRows[] = $rowNumber++;
            }

            // === Alias 3 ===
            if ($department->alias3) {
                $rows->push(['', '', $department->alias3, '', '', '', '', '', '']);
                $this->departmentRows[] = $rowNumber++;
            }

            // === Personel aktual di dalam department ===
            foreach ($department->personels_actual ?? [] as $i => $p) {
                $rows->push([
                    $no++,
                    $i + 1,
                    $p->position->name ?? '',
                    $p->name ?? '(Belum diisi personel)',
                    ($p->rank->name ?? '') . ' ' . ($p->korps ?? ''),
                    $p->position->status ?? '',
                    ($p->branch->name ?? '-') . ' / ' . ($p->rank->category->name ?? '-'),
                    // $p->nrp ?? '-',
                    " " . ($p->nrp ?? '-'),

                    $p->date_of_joining ?? '-',
                ]);
                $rowNumber++;
            }

            // Baris kosong antar departemen
            $rows->push(['']);
            $rowNumber++;
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            ['Nomor', '', 'Jabatan', 'Nama', 'Pangkat', 'M/P', 'Matra', 'NRP/NIP', 'Masuk'],
            ['Urut', 'Bag', '', '', '', '', '', '', ''],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Gabung header “Nomor”
        $sheet->mergeCells('A1:B1');

        // Merge kolom lain agar sejajar
        foreach (['C', 'D', 'E', 'F', 'G', 'H', 'I'] as $col) {
            $sheet->mergeCells("{$col}1:{$col}2");
        }

        // Tambah 3 baris judul
        $sheet->insertNewRowBefore(1, 3);

        // Judul utama
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'DAFTAR NOMINATIF NYATA PERSONEL');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subjudul
        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', 'PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Tanggal cetak
        $sheet->mergeCells('A3:I3');
        $sheet->setCellValue('A3', 'Dicetak pada: ' . Carbon::now()->format('d F Y'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header styling
        $sheet->getStyle('A4:I5')->getFont()->setBold(true);
        $sheet->getStyle('A4:I5')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A4:I5')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('C6EFCE');

        // Border semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A4:I{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Pewarnaan untuk baris department (alias)
        foreach ($this->departmentRows as $rowIndex) {
            $sheet->getStyle("A{$rowIndex}:I{$rowIndex}")
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E0E0E0');
            $sheet->getStyle("A{$rowIndex}:I{$rowIndex}")
                ->getFont()->setBold(true);
        }

        // Auto-size semua kolom
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Paksa kolom NRP (kolom H) menjadi text
$sheet->getStyle('H6:H' . $sheet->getHighestRow())
      ->getNumberFormat()
      ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);


        return [];
    }

    private function toRoman($num)
    {
        $map = [
            'M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400,
            'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40,
            'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1
        ];
        $returnValue = '';
        while ($num > 0) {
            foreach ($map as $roman => $int) {
                if ($num >= $int) {
                    $num -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }

    private function toAlphabet($num)
    {
        return chr(64 + $num);
    }
}
