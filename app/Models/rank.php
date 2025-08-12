<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rank extends Model
{
    /** @use HasFactory<\Database\Factories\RankFactory> */
    use HasFactory;
    protected $fillable = [
        'code', // Unique code for the rank, e.g., RANK-001
        'name', // Name of the rank, e.g., Sergeant, Lieutenant
        'active', // Status of the rank, Y for active, N for inactive
    ];


        public function personels()
    {
        return $this->hasMany(Personel::class);
    }
}
