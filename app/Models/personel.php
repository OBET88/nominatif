<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personel extends Model
{
    /** @use HasFactory<\Database\Factories\PersonelFactory> */
    use HasFactory;

    protected $fillable = [
        'nrp',
        'name',
        'email',
        'phone',
        'address',
        'place_of_birth',
        'date_of_birth',
        'religion_id', // Assuming this is a foreign key to the religions table
        'marital_status_id',
        'photo',
        'rank_id',
        'position_id', // Foreign key to the positions table
        'actual_department_id', // Foreign key to the departments table
        'is_status',
        'date_of_joining',
        'nik', // National Identification Number   
        'branch_id', // Foreign key to the branches table  
        'korps', // Corps or Division   
        'gender_id',
        'children', // Number of children
        'date_of_joining'
    ];
    public function religion()
    {
        return $this->belongsTo(Religions::class);
    }
    public function maritalStatus()
    {
        return $this->belongsTo(MaritalStatus::class);
    }
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'id');
        // return $this->hasOne(Position::class);
        // return $this->belongsTo(Position::class);
        // return $this->hasOne(Position::class, 'positions_code', 'code');
    }
    
    public function actual_department()
    {
        return $this->belongsTo(Department::class, 'actual_department_id', 'id'); // Department nama model relasinya, actual_department_id nama field di tabel personels, id nama field di tabel departments
        // return $this->belongsTo(Department::class);
    }
    public function actualDepartment()
{
    return $this->belongsTo(Department::class, 'actual_department_id');
}

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    
}
