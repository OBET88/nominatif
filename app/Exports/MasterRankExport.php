<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class MasterRankExport implements FromArray, WithStyles, ShouldAutoSize
{
    protected $masterRanks;
    protected $grandTotals;

    public function __construct($masterRanks, $grandTotals = null)
    {
        $this->masterRanks = $masterRanks;
        $this->grandTotals = $grandTotals;
    }

    public function array(): array
    {
        $rows = [];

        // HEADER BARIS 1 & 2
        $rows[] = [
            'NO','PANGKAT','DSP','TNI AD','TNI AD','NYATA','(+/-)','KET',
            'DSP','TNI AL','TNI AL','NYATA','(+/-)','KET',
            'DSP','TNI AU','TNI AU','NYATA','(+/-)','KET',
            'JUMLAH NYATA'
        ];

        $rows[] = [
            '','','','P','W','NYATA','(+/-)','KET',
            '','P','W','NYATA','(+/-)','KET',
            '','P','W','NYATA','(+/-)','KET',
            ''
        ];

        $no = 1;

        if($this->masterRanks && $this->masterRanks->count() > 0) {
            foreach ($this->masterRanks->groupBy('category_id') as $categoryId => $ranks) {
                foreach ($ranks as $rank) {

                    // ==============================================
                    // MERGER LETTU–LETDA
                    // ==============================================
                    if (in_array($rank->name, ['Lettu', 'Letda'])) {
                        
                        $dsp_ad       = $rank->name == 'Lettu' ? ($rank->dsp_ad ?? '-') : '-';
                        $nyata_ad     = $rank->name == 'Lettu' ? ($rank->nyata1letnan ?? '-') : '-';
                        $plusminus_ad = $rank->name == 'Lettu' ? ($rank->plusminus1letnan ?? '-') : '-';
                        
                        $dsp_al       = $rank->name == 'Lettu' ? ($rank->dsp_al ?? '-') : '-';
                        $nyata_al     = $rank->name == 'Lettu' ? ($rank->nyata2letnan ?? '-') : '-';
                        $plusminus_al = $rank->name == 'Lettu' ? ($rank->plusminus2letnan ?? '-') : '-';
                        
                        $dsp_au       = $rank->name == 'Lettu' ? ($rank->dsp_au ?? '-') : '-';
                        $nyata_au     = $rank->name == 'Lettu' ? ($rank->nyata3letnan ?? '-') : '-';
                        $plusminus_au = $rank->name == 'Lettu' ? ($rank->plusminus3letnan ?? '-') : '-';
                    }
                    // ==============================================
                    // MERGER SERMA-PELDA-PELTU  (Peltu sebagai master nilai)
                    // ==============================================
                    elseif (in_array($rank->name, ['Serma', 'Pelda', 'Peltu'])) {
                        
                        // --- AD ---
                        // DSP hanya untuk Kopka
                        $dsp_ad       = $rank->name == 'Peltu' ? ($rank->dsp_ad ?? '-') : '-';
                        // NYATA & Plus-minus dari kolom merger 1
                        $nyata_ad     = $rank->nyata1peltuserma ?? '-';
                        $plusminus_ad = $rank->plusminus1peltuserma ?? '-';
                        
                        // --- AL ---
                        $dsp_al       = $rank->name == 'Peltu' ? ($rank->dsp_al ?? '-') : '-';
                        $nyata_al     = $rank->nyata2peltuserma ?? '-';
                        $plusminus_al = $rank->plusminus2peltuserma ?? '-';
                        
                        // --- AU ---
                        $dsp_au       = $rank->name == 'Peltu' ? ($rank->dsp_au ?? '-') : '-';
                        $nyata_au     = $rank->nyata3peltuserma ?? '-';
                        $plusminus_au = $rank->plusminus3peltuserma ?? '-';
                    }
                    // ==============================================
                    // MERGER SERDA-SERKA  (Serka sebagai master nilai)
                    // ==============================================
                    elseif (in_array($rank->name, ['Serda', 'Sertu', 'Serka'])) {
                        
                        // --- AD ---
                        // DSP hanya untuk Kopka
                        $dsp_ad       = $rank->name == 'Serka' ? ($rank->dsp_ad ?? '-') : '-';
                        // NYATA & Plus-minus dari kolom merger 1
                        $nyata_ad     = $rank->nyata1serdaserka ?? '-';
                        $plusminus_ad = $rank->plusminus1serdaserka ?? '-';
                        
                        // --- AL ---
                        $dsp_al       = $rank->name == 'Serka' ? ($rank->dsp_al ?? '-') : '-';
                        $nyata_al     = $rank->nyata2serdaserka ?? '-';
                        $plusminus_al = $rank->plusminus2serdaserka ?? '-';
                        
                        // --- AU ---
                        $dsp_au       = $rank->name == 'Serka' ? ($rank->dsp_au ?? '-') : '-';
                        $nyata_au     = $rank->nyata3serdaserka ?? '-';
                        $plusminus_au = $rank->plusminus3serdaserka ?? '-';
                    }
                    // ==============================================
                    // MERGER KOPKA–KOPTU–KOPDA  (Kopka sebagai master nilai)
                    // ==============================================
                    elseif (in_array($rank->name, ['Kopka', 'Koptu', 'Kopda'])) {
                        
                        // --- AD ---
                        // DSP hanya untuk Kopka
                        $dsp_ad       = $rank->name == 'Kopka' ? ($rank->dsp_ad ?? '-') : '-';
                        // NYATA & Plus-minus dari kolom merger 1
                        $nyata_ad     = $rank->nyata1kopdakopka ?? '-';
                        $plusminus_ad = $rank->plusminus1kopdakopka ?? '-';
                        
                        // --- AL ---
                        $dsp_al       = $rank->name == 'Kopka' ? ($rank->dsp_al ?? '-') : '-';
                        $nyata_al     = $rank->nyata2kopdakopka ?? '-';
                        $plusminus_al = $rank->plusminus2kopdakopka ?? '-';
                        
                        // --- AU ---
                        $dsp_au       = $rank->name == 'Kopka' ? ($rank->dsp_au ?? '-') : '-';
                        $nyata_au     = $rank->nyata3kopdakopka ?? '-';
                        $plusminus_au = $rank->plusminus3kopdakopka ?? '-';
                    }
                    // ==============================================
                    // MERGER PRADA-PRATU-PRAKA (Praka sebagai master nilai)
                    // ==============================================
                    elseif (in_array($rank->name, ['Prada', 'Pratu', 'Praka'])) {
                        
                        // --- AD ---
                        // DSP hanya untuk Kopka
                        $dsp_ad       = $rank->name == 'Praka' ? ($rank->dsp_ad ?? '-') : '-';
                        // NYATA & Plus-minus dari kolom merger 1
                        $nyata_ad     = $rank->nyata1pradapraka ?? '-';
                        $plusminus_ad = $rank->plusminus1pradapraka ?? '-';
                        
                        // --- AL ---
                        $dsp_al       = $rank->name == 'Praka' ? ($rank->dsp_al ?? '-') : '-';
                        $nyata_al     = $rank->nyata2pradapraka ?? '-';
                        $plusminus_al = $rank->plusminus2pradapraka ?? '-';
                        
                        // --- AU ---
                        $dsp_au       = $rank->name == 'Praka' ? ($rank->dsp_au ?? '-') : '-';
                        $nyata_au     = $rank->nyata3pradapraka ?? '-';
                        $plusminus_au = $rank->plusminus3pradapraka ?? '-';
                    }
                    // ==============================================
                    // PANGKAT BIASA (default)
                    // ==============================================
                    else {
                        $dsp_ad       = $rank->dsp_ad ?? '-';
                        $nyata_ad     = $rank->nyata1 ?? '-';
                        $plusminus_ad = $rank->plusminus1 ?? '-';
                        
                        $dsp_al       = $rank->dsp_al ?? '-';
                        $nyata_al     = $rank->nyata2 ?? '-';
                        $plusminus_al = $rank->plusminus2 ?? '-';
                        
                        $dsp_au       = $rank->dsp_au ?? '-';
                        $nyata_au     = $rank->nyata3 ?? '-';
                        $plusminus_au = $rank->plusminus3 ?? '-';
                    }
                    // ==============================================
                    // PANGKAT BIASA (default)
                    // ==============================================
                    else {
                        $dsp_ad       = $rank->dsp_ad ?? '-';
                        $nyata_ad     = $rank->nyata1 ?? '-';
                        $plusminus_ad = $rank->plusminus1 ?? '-';
                        
                        $dsp_al       = $rank->dsp_al ?? '-';
                        $nyata_al     = $rank->nyata2 ?? '-';
                        $plusminus_al = $rank->plusminus2 ?? '-';
                        
                        $dsp_au       = $rank->dsp_au ?? '-';
                        $nyata_au     = $rank->nyata3 ?? '-';
                        $plusminus_au = $rank->plusminus3 ?? '-';
                    }
                    
                    // -------- kopda koptu kopka merger pangkat ad --------
                    // $dsp_ad = in_array($rank->name,['Kopka','Koptu','Kopda']) ? ($rank->name=='Kopka' ? ($rank->dsp_ad ?? '-') : '-') : ($rank->dsp_ad ?? '-');
                    // $nyata_ad = in_array($rank->name,['Kopka','Koptu','Kopda']) ? ($rank->name=='Kopka' ? ($rank->nyata1kopdakopka ?? '-') : '-') : ($rank->nyata1kopdakopka ?? '-');
                    // $plusminus_ad = in_array($rank->name,['Kopka','Koptu','Kopda']) ? ($rank->name=='Kopka' ? ($rank->plusminus1kopdakopka ?? '-') : '-') : ($rank->plusminus1kopdakopka ?? '-');
                    
                    // $dsp_al = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->dsp_al ?? '-') : '-') : ($rank->dsp_al ?? '-');
                    // $nyata_al = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->nyata2letnan ?? '-') : '-') : ($rank->nyata2 ?? '-');
                    // $plusminus_al = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->plusminus2letnan ?? '-') : '-') : ($rank->plusminus2 ?? '-');
                    
                    // $dsp_au = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->dsp_au ?? '-') : '-') : ($rank->dsp_au ?? '-');
                    // $nyata_au = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->nyata3letnan ?? '-') : '-') : ($rank->nyata3 ?? '-');
                    // $plusminus_au = in_array($rank->name,['Lettu','Letda']) ? ($rank->name=='Lettu' ? ($rank->plusminus3letnan ?? '-') : '-') : ($rank->plusminus3 ?? '-');
                    
                    // =======================================================
                    // TAMBAHKAN/LANJUTKAN PANGKAT MERGER BERIKUTNYA DISISNI
                    // =======================================================
                    $rows[] = [
                        $no++,
                        $rank->name ?? '-',
                        $dsp_ad,
                        $rank->male1 ?? '-',
                        $rank->female1 ?? '-',
                        $nyata_ad,
                        $plusminus_ad,
                        '',
                        $dsp_al,
                        $rank->male2 ?? '-',
                        $rank->female2 ?? '-',
                        $nyata_al,
                        $plusminus_al,
                        '',
                        $dsp_au,
                        $rank->male3 ?? '-',
                        $rank->female3 ?? '-',
                        $nyata_au,
                        $plusminus_au,
                        '',
                        $rank->totalper ?? (
                            ($rank->nyata1 ?? 0) + ($rank->nyata2 ?? 0) + ($rank->nyata3 ?? 0)
                        )
                    ];
                }
                
                // Total per kategori
                $rows[] = [
                    'Jumlah '.$ranks->first()->category_name ?? '-',
                    '',
                    $ranks->sum(fn($r) => $r->dsp_ad ?? 0),
                    $ranks->sum(fn($r) => $r->male1 ?? 0),
                    $ranks->sum(fn($r) => $r->female1 ?? 0),
                    $ranks->sum(fn($r) => $r->nyata1 ?? 0),
                    $ranks->sum(fn($r) => $r->plusminus1 ?? 0),
                    '',
                    $ranks->sum(fn($r) => $r->dsp_al ?? 0),
                    $ranks->sum(fn($r) => $r->male2 ?? 0),
                    $ranks->sum(fn($r) => $r->female2 ?? 0),
                    $ranks->sum(fn($r) => $r->nyata2 ?? 0),
                    $ranks->sum(fn($r) => $r->plusminus2 ?? 0),
                    '',
                    $ranks->sum(fn($r) => $r->dsp_au ?? 0),
                    $ranks->sum(fn($r) => $r->male3 ?? 0),
                    $ranks->sum(fn($r) => $r->female3 ?? 0),
                    $ranks->sum(fn($r) => $r->nyata3 ?? 0),
                    $ranks->sum(fn($r) => $r->plusminus3 ?? 0),
                    '',
                    $ranks->sum(fn($r) => ($r->nyata1 ?? 0) + ($r->nyata2 ?? 0) + ($r->nyata3 ?? 0))
                ];
            }
        }
        
        // Total Keseluruhan
        $rows[] = [
            'Total Keseluruhan','',
            $this->grandTotals->dsp_ad ?? $this->masterRanks->sum(fn($r) => $r->dsp_ad ?? 0),
            $this->grandTotals->male1 ?? $this->masterRanks->sum(fn($r) => $r->male1 ?? 0),
            $this->grandTotals->female1 ?? $this->masterRanks->sum(fn($r) => $r->female1 ?? 0),
            $this->grandTotals->nyata1 ?? $this->masterRanks->sum(fn($r) => $r->nyata1 ?? 0),
            $this->grandTotals->plusminus1 ?? $this->masterRanks->sum(fn($r) => $r->plusminus1 ?? 0),
            '',
            $this->grandTotals->dsp_al ?? $this->masterRanks->sum(fn($r) => $r->dsp_al ?? 0),
            $this->grandTotals->male2 ?? $this->masterRanks->sum(fn($r) => $r->male2 ?? 0),
            $this->grandTotals->female2 ?? $this->masterRanks->sum(fn($r) => $r->female2 ?? 0),
            $this->grandTotals->nyata2 ?? $this->masterRanks->sum(fn($r) => $r->nyata2 ?? 0),
            $this->grandTotals->plusminus2 ?? $this->masterRanks->sum(fn($r) => $r->plusminus2 ?? 0),
            '',
            $this->grandTotals->dsp_au ?? $this->masterRanks->sum(fn($r) => $r->dsp_au ?? 0),
            $this->grandTotals->male3 ?? $this->masterRanks->sum(fn($r) => $r->male3 ?? 0),
            $this->grandTotals->female3 ?? $this->masterRanks->sum(fn($r) => $r->female3 ?? 0),
            $this->grandTotals->nyata3 ?? $this->masterRanks->sum(fn($r) => $r->nyata3 ?? 0),
            $this->grandTotals->plusminus3 ?? $this->masterRanks->sum(fn($r) => $r->plusminus3 ?? 0),
            '',
            $this->grandTotals->tall ?? $this->masterRanks->sum(fn($r) => ($r->nyata1 ?? 0)+($r->nyata2 ?? 0)+($r->nyata3 ?? 0))
        ];
        
        // Total Seluruh DSP (AD+AL+AU)
        $totalDSP = ($this->masterRanks->sum(fn($r) => $r->dsp_ad ?? 0))
                  + ($this->masterRanks->sum(fn($r) => $r->dsp_al ?? 0))
                  + ($this->masterRanks->sum(fn($r) => $r->dsp_au ?? 0));
        
        $rows[] = [
            'Total Seluruh DSP', '',$totalDSP
        ];
        
        return $rows;
    }
    
    public function styles(Worksheet $sheet)
    {
        // Merge header cells
        $sheet->mergeCells('A1:A2');
        $sheet->mergeCells('B1:B2');
        $sheet->mergeCells('C1:C2');
        $sheet->mergeCells('C9:C10');
        $sheet->mergeCells('C11:C13');
        $sheet->mergeCells('C14:C16');
        $sheet->mergeCells('C17:C19');
        $sheet->mergeCells('C20:C22');
        $sheet->mergeCells('D1:E1');
        $sheet->mergeCells('F1:F2');
        $sheet->mergeCells('F9:F10');
        $sheet->mergeCells('F11:F13');
        $sheet->mergeCells('F14:F16');
        $sheet->mergeCells('F17:F19');
        $sheet->mergeCells('F20:F22');
        $sheet->mergeCells('G1:G2');
        $sheet->mergeCells('I1:I2');
        $sheet->mergeCells('I9:I10');
        $sheet->mergeCells('I11:I13');
        $sheet->mergeCells('I14:I16');
        $sheet->mergeCells('I17:I19');
        $sheet->mergeCells('I20:I22');
        $sheet->mergeCells('J1:K1');
        $sheet->mergeCells('L1:L2');
        $sheet->mergeCells('L9:L10');
        $sheet->mergeCells('L11:L13');
        $sheet->mergeCells('L14:L16');
        $sheet->mergeCells('L17:L19');
        $sheet->mergeCells('L20:L22');
        $sheet->mergeCells('M1:M2');
        $sheet->mergeCells('M9:M10');
        $sheet->mergeCells('M11:M13');
        $sheet->mergeCells('M14:M16');
        $sheet->mergeCells('M17:M19');
        $sheet->mergeCells('M20:M22');
        $sheet->mergeCells('N1:N2');
        $sheet->mergeCells('O1:O2');
        $sheet->mergeCells('O9:O10');
        $sheet->mergeCells('O11:O13');
        $sheet->mergeCells('O14:O16');
        $sheet->mergeCells('O17:O19');
        $sheet->mergeCells('O20:O22');
        $sheet->mergeCells('P1:Q1');
        $sheet->mergeCells('R1:R2');
        $sheet->mergeCells('R9:R10');
        $sheet->mergeCells('R11:R13');
        $sheet->mergeCells('R14:R16');
        $sheet->mergeCells('R17:R19');
        $sheet->mergeCells('R20:R22');
        $sheet->mergeCells('S1:S2');
        $sheet->mergeCells('S9:S10');
        $sheet->mergeCells('S11:S13');
        $sheet->mergeCells('S14:S16');
        $sheet->mergeCells('S17:S19');
        $sheet->mergeCells('S20:S22');
        $sheet->mergeCells('T1:T2');
        $sheet->mergeCells('U1:U2');
        
        // Header colors
        $sheet->getStyle('A1:U2')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('f0f0f0');
        
        $totalRows = 2 + $this->masterRanks->count() + $this->masterRanks->groupBy('category_id')->count() + 2; // data + jumlah kategori + totalKeseluruhan + totalDSP
        
        // Center align
        $sheet->getStyle('A1:U'.$totalRows)
            ->getAlignment()->setHorizontal('center')
            ->setVertical('center');
        
        // Borders
        $sheet->getStyle('A1:U'.$totalRows)
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Warna baris khusus
        for ($row = 3; $row <= $totalRows; $row++) {
            $cellValue = $sheet->getCell('A'.$row)->getValue();
            if (str_contains($cellValue, 'Jumlah')) {
                $sheet->getStyle('A'.$row.':U'.$row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('D9D9D9'); // abu-abu muda
            } elseif ($cellValue === 'Total Keseluruhan') {
                $sheet->getStyle('A'.$row.':U'.$row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFFF00'); // kuning cerah
            } elseif ($cellValue === 'Total Seluruh DSP') {
                $sheet->getStyle('A'.$row.':U'.$row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFC000'); // oranye cerah
            }
        }
        
        // Warna kolom TNI AD/AL/AU
        $sheet->getStyle('D3:F'.$totalRows)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('025c21'); // hijau muda
        $sheet->getStyle('J3:L'.$totalRows)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('13c8ffff'); // hijau muda
        $sheet->getStyle('P3:R'.$totalRows)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('95bde2ff'); // hijau muda
        
        return [];
    }
}