<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\NominatifDownloadLink;
use App\Services\NominatifReportDownload;
use Illuminate\Http\Request;

class NominatifPublicDownloadController
{
    public function __invoke(Request $request, NominatifReportDownload $downloads, ?string $format = null)
    {
        $token = $request->query('token');
        abort_unless(is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token), 404);

        $link = NominatifDownloadLink::find(NominatifDownloadLink::CURRENT_ID);
        abort_unless($link && hash_equals($link->token, $token), 404);
        abort_unless($link->isActive(), 410, 'Tautan unduhan sudah tidak aktif.');

        if ($format === null) {
            $response = response()->view('nominatif-public-download', ['token' => $token]);
        } else {
            $query = Department::whereHas('position.personel')->with([
                'position' => fn ($query) => $query->whereHas('personel')->with(['personel.branch', 'personel.rank.category']),
            ]);

            $response = $format === 'pdf' ? $downloads->pdf($query) : $downloads->excel($query);
        }

        $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
