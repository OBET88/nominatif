<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class marital_status extends Model
{
    /** @use HasFactory<\Database\Factories\MaritalStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'status', // e.g., Single, Married, Divorced, Widowed
        'description', // Optional description of the marital status
    ];

    public function personels()
    {
        return $this->hasMany(Personel::class);
    }
}
