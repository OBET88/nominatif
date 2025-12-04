<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class NominatifExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public $query;
    private $departmentRows = []; // Simpan baris departemen

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        $departments = $this->query->get();
        $rows = collect();
        $noUrut = 1;
        $roman = 1;
        $alpha = 1;
        $rowNumber = 5; // Karena baris 1–3 judul, baris 4 header

        foreach ($departments as $department) {
            // alias1
            if ($department->alias1) {
                $rows->push([
                    'Urut' => '',
                    'Bag' => $this->toRoman($roman++),
                    'Jabatan' => $department->alias1,
                    'Nama' => '',
                    'Pangkat' => '',
                    'M/P' => '',
                    'Matra' => '',
                    'NRP/NIP' => '',
                    'Masuk' => '',
                    '__type' => 'department',
                ]);
                $this->departmentRows[] = $rowNumber++;
            }

            // alias2
            if ($department->alias2) {
                $rows->push([
                    'Urut' => '',
                    'Bag' => $this->toAlphabet($alpha++),
                    'Jabatan' => $department->alias2,
                    'Nama' => '',
                    'Pangkat' => '',
                    'M/P' => '',
                    'Matra' => '',
                    'NRP/NIP' => '',
                    'Masuk' => '',
                    '__type' => 'department',
                ]);
                $this->departmentRows[] = $rowNumber++;
            }

            // alias3
            if ($department->alias3) {
                $rows->push([
                    'Urut' => '',
                    'Bag' => '',
                    'Jabatan' => $department->alias3,
                    'Nama' => '',
                    'Pangkat' => '',
                    'M/P' => '',
                    'Matra' => '',
                    'NRP/NIP' => '',
                    'Masuk' => '',
                    '__type' => 'department',
                ]);
                $this->departmentRows[] = $rowNumber++;
            }

            // isi personel
            if ($department->position) {
                foreach ($department->position as $i => $position) {
                    $p = $position->personel;
                    $rows->push([
                        'Urut' => $noUrut++,
                        'Bag' => $i + 1,
                        'Jabatan' => $position->name ?? '-',
                        'Nama' => $p->name ?? '(Belum diisi personel)',
                        'Pangkat' => ($p->rank->name ?? '') . ' ' . ($p->korps ?? ''),
                        'M/P' => $position->status ?? '-',
                        'Matra' => ($p->branch->name ?? '-') . ' / ' . ($p->rank->category->name ?? '-'),
                        'NRP/NIP' => " " . ($p->nrp ?? '-'),
                        'Masuk' => $p->date_of_joining ?? '-',
                        '__type' => 'data',
                    ]);
                    $rowNumber++;
                }
            }

            // baris kosong antar department
            $rows->push([
                'Urut' => '',
                'Bag' => '',
                'Jabatan' => '',
                'Nama' => '',
                'Pangkat' => '',
                'M/P' => '',
                'Matra' => '',
                'NRP/NIP' => '',
                'Masuk' => '',
                '__type' => 'spacer',
            ]);
            $rowNumber++;
        }

        // Hapus kolom __type sebelum diekspor
        return $rows->map(function ($item) {
            unset($item['__type']);
            return $item;
        });
    }

    public function headings(): array
    {
        return [
            'Urut',
            'Bag',
            'Jabatan',
            'Nama',
            'Pangkat',
            'M/P',
            'Matra',
            'NRP/NIP',
            'Masuk',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Sisipkan 3 baris kosong di atas
        $sheet->insertNewRowBefore(1, 3);

        // === Judul Utama ===
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'DAFTAR NOMINATIF PERSONEL');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subjudul
        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', 'KOMANDO PASUKAN KHUSUS (KOPASSUS)');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Tanggal
        $sheet->mergeCells('A3:I3');
        $sheet->setCellValue('A3', 'Dicetak pada: ' . Carbon::now()->format('d F Y'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // === Header ===
        $sheet->getStyle('A4:I4')->getFont()->setBold(true);
        $sheet->getStyle('A4:I4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:I4')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('C6EFCE');

        // === Border semua data ===
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A4:I{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // === Warna untuk baris departemen ===
        foreach ($this->departmentRows as $rowIndex) {
            $sheet->getStyle("A{$rowIndex}:I{$rowIndex}")
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E0E0E0'); // abu-abu muda
            $sheet->getStyle("A{$rowIndex}:I{$rowIndex}")
                ->getFont()->setBold(true);
        }

        // Auto-size kolom
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

    // Helpers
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
