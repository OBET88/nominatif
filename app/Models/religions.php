<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class religions extends Model
{
    /** @use HasFactory<\Database\Factories\ReligionsFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description'];
    public function personels()
    {
        return $this->hasMany(Personel::class);
    }

}
