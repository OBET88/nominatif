<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    /** @use HasFactory<\Database\Factories\BranchFactory> */
    use HasFactory;
    protected $fillable = ['name', 'category_id'];

    public function personels()
    {
        return $this->hasMany(Personel::class);
    }
    public function positions()
    {
        return $this->hasMany(Position::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
