<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class branch extends Model
{
    /** @use HasFactory<\Database\Factories\BranchFactory> */
    use HasFactory;
    protected $fillable = ['name'];

    public function personels()
    {
        return $this->hasMany(Personel::class);
        // Personel nama model relasinya, personels nama functionnya, personel_id nama field di tabel personels, id nama field di tabel branches
    }
    public function positions()
    {
        return $this->hasMany(Position::class);
        // Position nama model relasinya, positions nama functionnya, position_id nama field di tabel positions, id nama field di tabel branches
    }
}
