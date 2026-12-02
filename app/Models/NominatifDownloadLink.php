<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NominatifDownloadLink extends Model
{
    public const CURRENT_ID = 1;

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = ['id', 'token', 'expires_at'];

    protected $hidden = ['token'];

    protected $casts = [
        'token' => 'encrypted',
        'expires_at' => 'immutable_datetime',
    ];

    public function isActive(): bool
    {
        return $this->expires_at?->isFuture() ?? false;
    }
}
