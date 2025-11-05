<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use HasFactory;

    protected $fillable = [
        'code', // Unique code for the department, e.g., HR-001
        'name', // Name of the department, e.g., Human Resources, IT Department
        'alias1',
        'alias2',
        'alias3',
    ];

    public function position()
    {
        return $this->hasMany(Position::class, 'department_id', 'id');
        // return $this->hasMany(Position::class);
    }

    public function positions()
{
    return $this->hasMany(\App\Models\Position::class, 'department_id', 'id');
}


    public function personels()
    {
        return $this->hasMany(Personel::class, 'position_id', 'id');
        // return $this->hasMany(Personel::class);
    }

    public function personels_actual()
    {
        return $this->hasMany(Personel::class, 'actual_department_id', 'id');
    }

}
