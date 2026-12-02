<?php

namespace App\Livewire\Concerns;

use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait DownloadsReportPdf
{
    private function downloadReportPdf(string $view, array $data, string $filename, bool $pageNumbers = false, int $memoryBudget = 512): StreamedResponse
    {
        return response()->streamDownload(function () use ($view, $data, $pageNumbers, $memoryBudget) {
            $previousLimit = ini_get('memory_limit');
            $memoryLimit = $previousLimit === false ? -1 : ini_parse_quantity($previousLimit);

            if ($memoryLimit > 0 && $memoryLimit < $memoryBudget * 1024 * 1024) {
                ini_set('memory_limit', $memoryBudget . 'M');
            }

            try {
                $pdf = Pdf::loadView($view, $data)
                    ->setPaper('a4', 'landscape')
                    ->setOption('isFontSubsettingEnabled', true);

                if ($pageNumbers) {
                    $pdf->render();
                    $canvas = $pdf->getDomPDF()->getCanvas();
                    $canvas->page_text($canvas->get_width() - 107, $canvas->get_height() - 22, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', null, 8);
                }

                echo $pdf->output();
            } finally {
                unset($pdf, $canvas);
                if ($previousLimit !== false && ini_get('memory_limit') !== $previousLimit) {
                    // Dompdf keeps circular references to the rendered document.
                    gc_collect_cycles();
                    gc_mem_caches();

                    if (memory_get_usage(true) < $memoryLimit) {
                        ini_set('memory_limit', $previousLimit);
                    }
                }
            }
        }, $filename, ['Content-Type' => 'application/pdf']);
    }
}
