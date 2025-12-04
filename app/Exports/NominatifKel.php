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

class NominatifKel implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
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
        $rowNumber = 5; // baris awal data (1–3 = judul, 4 = header)

        foreach ($this->query->get() as $department) {
            // === Alias 1 (besar)
            if ($department->alias1) {
                $rows->push([
                    '', $this->toRoman($roman++), $department->alias1, '', '', '', '', '', ''
                ]);
                $this->departmentRows[] = $rowNumber++;
            }

            // === Alias 2 (sub)
            if ($department->alias2) {
                $rows->push([
                    '', $this->toAlphabet($alpha++), $department->alias2, '', '', '', '', '', ''
                ]);
                $this->departmentRows[] = $rowNumber++;
            }

            // === Alias 3 (kecil)
            if ($department->alias3) {
                $rows->push([
                    '', '', $department->alias3, '', '', '', '', '', ''
                ]);
                $this->departmentRows[] = $rowNumber++;
            }

            // === Personel di dalamnya ===
            foreach ($department->position ?? [] as $i => $position) {
                $p = $position->personel;
                $rows->push([
                    $no++,
                    $i + 1,
                    $position->name ?? '',
                    $p->name ?? '(Belum diisi personel)',
                    ($p->rank->name ?? '') . ' ' . ($p->korps ?? ''),
                    $position->status ?? '',
                    $p->branch->name ?? '-',
                    // $p->nrp ?? '-',
                    " " . ($p->nrp ?? '-'),
                    $p->maritalStatus->status ?? '-',
                    $p->children ?? '-',
                ]);
                $rowNumber++;
            }

            // baris kosong antar departemen
            $rows->push(['']);
            $rowNumber++;
        }

        return $rows;
    }

    public function headings(): array
    {
        // Dua baris heading
        return [
            ['Nomor', '', 'Jabatan', 'Nama', 'Pangkat', 'M/P', 'Matra', 'NRP/NIP', 'STATUS', 'JLH ANAK'],
            ['Urut', 'Bag', '', '', '', '', '', '', '', ''],
        ];
    }

    public function styles(Worksheet $sheet)
    {

        // Gabung header “Nomor” di baris 4 dan 5
        $sheet->mergeCells('A1:B1');

        // Gabung header kolom lain agar sejajar
        $sheet->mergeCells('C1:C2');
        $sheet->mergeCells('D1:D2');
        $sheet->mergeCells('E1:E2');
        $sheet->mergeCells('F1:F2');
        $sheet->mergeCells('G1:G2');
        $sheet->mergeCells('H1:H2');
        $sheet->mergeCells('I1:I2');
        $sheet->mergeCells('J1:J2');


        $sheet->getStyle('C1:J1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C1:J1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        // $sheet->mergeCells('D1:D2');
        // $sheet->getStyle('D1:CE1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        // $sheet->getStyle('D1:CE1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);



        // === Tambahkan 3 baris untuk judul ===
        $sheet->insertNewRowBefore(1, 3);

        // Judul Utama
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'DAFTAR NOMINATIF JUMLAH KELUARGA PERSONEL');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Subjudul
        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', 'PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Tanggal cetak
        $sheet->mergeCells('A3:J3');
        $sheet->setCellValue('A3', 'Dicetak pada: ' . Carbon::now()->format('d F Y'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header tabel
        $sheet->getStyle('A4:J4')->getFont()->setBold(true);
        $sheet->getStyle('A4:J4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:J4')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('C6EFCE');

        // Border semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A4:J{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Warna latar belakang untuk baris departemen
        foreach ($this->departmentRows as $rowIndex) {
            $sheet->getStyle("A{$rowIndex}:J{$rowIndex}")
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E0E0E0');
            $sheet->getStyle("A{$rowIndex}:J{$rowIndex}")
                ->getFont()->setBold(true);
        }

        // Auto-size semua kolom
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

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
