<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    /** @use HasFactory<\Database\Factories\PositionFactory> */
    use HasFactory;
    protected $fillable = [
        'code', // Unique code for the position, e.g., POS-001
        'name', // Name of the position, e.g., Software Engineer, Sales Executive
        'description', // Optional description of the position
        'branch_id', // Foreign key to branches table
        'department_id', // Foreign key to departments table
        'level_id', // Level of the position, e.g., Junior, Senior, Manager
        'status', // P for Promosi, M for Mantap
        'taken', // Y for Yes, N for No available
    ];
    public function scopeAvailableFor(Builder $query, ?int $personelId = null): Builder
    {
        return $query->whereDoesntHave('personels', function (Builder $owners) use ($personelId) {
            if ($personelId !== null) {
                $owners->where('personels.id', '!=', $personelId);
            }
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
        // return $this->belongsTo(Department::class);
    }
    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id'); // Assuming 'level' in positions table references 'code' in levels table
    }
    public function personel()
    {
        return $this->hasOne(Personel::class, 'position_id', 'id');
        // return $this->hasMany(Personel::class);
    }
    public function personels()
{
    return $this->hasMany(\App\Models\Personel::class, 'position_id', 'id');
}

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
        // return $this->belongsTo(Branch::class);
    }
    public function gender()
    {
        return $this->belongsTo(Gender::class,'gender_id','id');
        // return $this->belongsTo
    }
    
}
