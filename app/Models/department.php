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
        'description', // Optional description of the department
    ];
    
    public function position()
    {
        return $this->hasMany(Position::class);
    }
    public function personels()
    {
        return $this->hasMany(Personel::class);
    }
}
