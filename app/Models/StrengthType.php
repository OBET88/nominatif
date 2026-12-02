<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrengthType extends Model
{
    public $timestamps = false;

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('code');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function options(?string $currentCode = null)
    {
        return static::ordered()
            ->where(function ($query) use ($currentCode) {
                $query->active()->orWhere('code', $currentCode);
            })
            ->pluck('name', 'code');
    }
}
