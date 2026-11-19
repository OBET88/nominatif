<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QrCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'token',
        'status',
        'starts_at',
        'ends_at',
        'max_registrations',
        'current_registrations',
        'allow_edit_existing',
        'required_fields',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'required_fields' => 'array',
        'max_registrations' => 'integer',
        'current_registrations' => 'integer',
        'allow_edit_existing' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->token)) {
                $model->token = Str::random(40);
            }
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name) . '-' . Str::random(6);
            }
        });
    }

    public function registrations()
    {
        return $this->hasMany(RegistrationLog::class);
    }

    public function isActive()
    {
        if ($this->status !== 'active') {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }
        if ($this->max_registrations && $this->current_registrations >= $this->max_registrations) {
            return false;
        }
        return true;
    }

    public function getRegistrationUrl()
    {
        return url("/register/qr/{$this->token}");
    }

    public function getQrCodeData()
    {
        return $this->getRegistrationUrl();
    }
}