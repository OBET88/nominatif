<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    /** @use HasFactory<\Database\Factories\LevelFactory> */
    use HasFactory;

    protected $table = 'levels'; // ganti sesuai nama tabel di database kamu
    protected $fillable = [
        'code', // Unique code for the level, e.g., LVL-001
        'name', // Name of the level, e.g., Junior, Senior, Manager
    ];

    public function position()
    {
        return $this->hasMany(Position::class); // Assuming 'level' in positions table references 'code' in levels table
    }
}
