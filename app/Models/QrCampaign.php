<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QrCampaign extends Model
{
    use HasFactory;

    public const DEFAULT_EDIT_WINDOW_DAYS = 7;

    protected $attributes = [
        'edit_window_days' => self::DEFAULT_EDIT_WINDOW_DAYS,
    ];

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
        'edit_window_days',
        'show_downloads_for_active',
        'required_fields',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'required_fields' => 'array',
        'max_registrations' => 'integer',
        'current_registrations' => 'integer',
        'allow_edit_existing' => 'boolean',
        'edit_window_days' => 'integer',
        'show_downloads_for_active' => 'boolean',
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

    public function isActive(): bool
    {
        return $this->isOpen() && (! $this->max_registrations || $this->current_registrations < $this->max_registrations);
    }

    public function isOpen(): bool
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
        return true;
    }

    public function registrationSessionKey(): string
    {
        return 'qr_registration_' . $this->token . '_' . session()->getId();
    }

    public function canEditPersonel(Personel $personel): bool
    {
        return $this->allow_edit_existing
            && $this->isActive()
            && $personel->created_at !== null
            && $personel->created_at->gt(now()->subDays($this->edit_window_days));
    }

    public function showsStepFiveDownloads(?string $personelStatus): bool
    {
        return $personelStatus !== 'active' || $this->show_downloads_for_active;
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