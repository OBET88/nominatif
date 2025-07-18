<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class personel extends Model
{
    /** @use HasFactory<\Database\Factories\PersonelFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'religion', // Assuming this is a foreign key to the religions table
        'marital_status',
        'photo',
        'rank',
    ];
    public function religion()
    {
        return $this->belongsTo(religions::class);
    }
    public function maritalStatus()
    {
        return $this->belongsTo(marital_status::class);
    }
    public function position()
    {
        return $this->belongsTo(Position::class, 'positions_code', 'code');
    }


}
