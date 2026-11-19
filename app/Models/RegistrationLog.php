<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'qr_campaign_id',
        'nrp',
        'action',
        'status',
        'personel_id',
        'form_data',
        'validation_errors',
        'ip_address',
        'user_agent',
        'submitted_at',
        'verified_at',
        'verified_by',
        'notes',
    ];

    protected $casts = [
        'form_data' => 'array',
        'validation_errors' => 'array',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(QrCampaign::class, 'qr_campaign_id');
    }

    public function personel()
    {
        return $this->belongsTo(Personel::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}