<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rank extends Model
{
    /** @use HasFactory<\Database\Factories\RankFactory> */
    use HasFactory;
    protected $fillable = [
        'code', // Unique code for the rank, e.g., RANK-001
        'name', // Name of the rank, e.g., Sergeant, Lieutenant
        'active', // Status of the rank, Y for active, N for inactive
        'category_id' // Foreign key to categories table
    ];


    public const CPNS_RANKS = ['I/a', 'II/a', 'II/c', 'III/a', 'III/b', 'III/c'];

    private const PPPK_EDUCATION = [
        'PPPK-I' => 'SD sederajat',
        'PPPK-IV' => 'SMP sederajat',
        'PPPK-V' => 'SMA/SMK/D1 sederajat',
        'PPPK-VI' => 'D2',
        'PPPK-VII' => 'D3',
        'PPPK-IX' => 'S1/D4',
        'PPPK-X' => 'S2/Profesi',
        'PPPK-XI' => 'S3',
    ];

    public function selectionLabel(): string
    {
        $education = self::PPPK_EDUCATION[$this->code] ?? null;

        return $education ? "{$this->name} — $education" : $this->name;
    }

    public function scopeForBranch(Builder $query, ?Branch $branch): Builder
    {
        $query->where('category_id', $branch?->category_id)->whereNotNull('category_id');

        return match (strtoupper(trim($branch?->name ?? ''))) {
            'PPPK' => $query->where('code', 'like', 'PPPK-%'),
            'CPNS' => $query->where('code', 'not like', 'PPPK-%')->whereIn('name', self::CPNS_RANKS),
            default => $query->where('code', 'not like', 'PPPK-%'),
        };
    }

    public static function selectableForBranch(?Branch $branch, ?int $savedRankId = null): Builder
    {
        return static::query()->forBranch($branch)
            ->where(fn ($query) => $query->where('active', 'Y')->orWhere('id', $savedRankId));
    }

    public function personels()
    {
        return $this->hasMany(Personel::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function activePersonelsWithPosition()
    {
        return $this->hasMany(Personel::class)
                    ->where('active', 'Y')
                    ->whereNotNull('position_id');
    }
}
