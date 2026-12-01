<?php

namespace App\Models;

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
