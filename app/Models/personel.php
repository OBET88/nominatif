<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personel extends Model
{
    /** @use HasFactory<\Database\Factories\PersonelFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'religion_id', // Assuming this is a foreign key to the religions table
        'marital_status_id',
        'photo',
        'rank',
        'positions_code', // Foreign key to the positions table
    ];
    public function religion()
    {
        return $this->belongsTo(Religions::class);
    }
    public function maritalStatus()
    {
        return $this->belongsTo(Marital_status::class);
    }
    public function position()
    {
        return $this->belongsTo(Position::class);
        // return $this->hasOne(Position::class, 'positions_code', 'code');
    }
    public function actual_department()
    {
        return $this->belongsTo(Department::class);
    }


}
