<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class Monthly110Export implements FromCollection, WithHeadings, WithStyles, WithStrictNullComparison, ShouldAutoSize
{
    protected $rekapRanks;
    protected $totalKeseluruhan;

    public function __construct($rekapRanks, $totalKeseluruhan)
    {
        $this->rekapRanks = $rekapRanks;
        $this->totalKeseluruhan = $totalKeseluruhan;
    }

    public function collection()
    {
        $rows = collect();
        $no = 1;

        foreach ($this->rekapRanks as $rank) {
            $rows->push([
                $no++,
                $rank->name,
                ($rank->dspRows ?? 1) > 0 ? ($rank->groupDsp ?? $rank->dsp) : null,
                $rank->male,
                $rank->female,
                $rank->total_all,
                $rank->janda,
                $rank->duda,
                $rank->total_duda_janda,
                $rank->suami,
                $rank->istri,
                $rank->total_suami_istri,
                $rank->anak,
            ]);
        }

        // Tambahkan total di baris akhir
        $rows->push([
            '', 'Total', $this->totalKeseluruhan->dsp,
            $this->totalKeseluruhan->male,
            $this->totalKeseluruhan->female,
            $this->totalKeseluruhan->total_all,
            $this->totalKeseluruhan->janda,
            $this->totalKeseluruhan->duda,
            $this->totalKeseluruhan->total_duda_janda,
            $this->totalKeseluruhan->suami,
            $this->totalKeseluruhan->istri,
            $this->totalKeseluruhan->total_suami_istri,
            $this->totalKeseluruhan->anak,
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            [
                'NO', 'PANGKAT', 'DSP',
                'NYATA', '', '',
                'WARAKAWURI', '', '',
                'SUAMI', 'ISTRI', 'JUMLAH',
                "ANAK MENDAPAT\nTUNJANGAN"
            ],
            [
                '', '', '',
                'PRIA', 'WANITA', 'JUMLAH',
                'JANDA', 'DUDA', 'JUMLAH',
                '', '', '',
                ''
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Gabung header sesuai struktur tabel
        $sheet->mergeCells('A1:A2'); // NO
        $sheet->mergeCells('B1:B2'); // PANGKAT
        $sheet->mergeCells('C1:C2'); // DSP
        $sheet->mergeCells('J1:J2'); // SUAMI
        $sheet->mergeCells('K1:K2'); // ISTRI
        $sheet->mergeCells('L1:L2'); // JUMLAH
        $sheet->mergeCells('M1:M2'); // ANAK MENDAPAT TUNJANGAN

        $sheet->mergeCells('D1:F1'); // NYATA
        $sheet->mergeCells('G1:I1'); // WARAKAWURI

        // Tambahkan 4 baris judul di atas tabel
        $sheet->insertNewRowBefore(1, 4);

        // Baris 1: Judul utama
        $sheet->mergeCells('A1:M1');
        $sheet->setCellValue('A1', 'DAFTAR REKAP PERSONEL');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 2: Subjudul satuan
        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A2', 'PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 3: Formulir Pers 110
        $sheet->mergeCells('A3:M3');
        $sheet->setCellValue('A3', 'Formulir Pers 110');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 4: Tanggal cetak
        $sheet->mergeCells('A4:M4');
        $sheet->setCellValue('A4', 'Dicetak pada: ' . Carbon::now()->format('d F Y'));
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $dataRow = 7;
        foreach ($this->rekapRanks as $rank) {
            $span = $rank->dspRows ?? 1;
            if ($span > 1) {
                $sheet->mergeCells('C' . $dataRow . ':C' . ($dataRow + $span - 1));
            }
            $dataRow++;
        }

        // Gaya header tabel (mulai dari baris ke-5 dan ke-6)
        $sheet->getStyle('A5:M6')->getFont()->setBold(true);
        $sheet->getStyle('A5:M6')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A5:M6')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('C6EFCE');

        // Border semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A5:M{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Kolom yang center
        foreach (['A', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'] as $col) {
            $sheet->getStyle("{$col}5:{$col}{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
        }

        // Bold total di akhir
        $sheet->getStyle("A{$lastRow}:M{$lastRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$lastRow}:M{$lastRow}")
            ->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E0E0E0');

        return [];
    }
}
