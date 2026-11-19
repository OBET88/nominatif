<?php

namespace App\Http\Controllers;

use App\Models\QrCampaign;
use App\Models\RegistrationLog;
use Illuminate\Support\Carbon;
use Illuminate\Http\JsonResponse;

class QrCampaignController extends Controller
{
    public function print(QrCampaign $qrCampaign)
    {
        return view('livewire.partials.qr-campaign-print', ['campaign' => $qrCampaign]);
    }

    public function registrationsDetail(QrCampaign $qrCampaign)
    {
        $regs = RegistrationLog::where('qr_campaign_id', $qrCampaign->id)
            ->latest('submitted_at')
            ->get();

        return view('livewire.partials.qr-campaign-registrations', [
            'campaign' => $qrCampaign,
            'registrations' => $regs,
        ]);
    }

    public function registrations(QrCampaign $qrCampaign): JsonResponse
    {
        $regs = RegistrationLog::where('qr_campaign_id', $qrCampaign->id)
            ->latest('submitted_at')
            ->get()
            ->map(fn ($r) => [
                'nrp'    => $r->nrp,
                'status' => $r->status,
                'ip'     => $r->ip_address,
                'time'   => $r->submitted_at ? Carbon::parse($r->submitted_at)->format('d M Y H:i') : '-',
            ]);

        return response()->json(['registrations' => $regs]);
    }
}
