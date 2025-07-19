<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaritalStatus extends Model
{
    //
    use HasFactory;
    protected $table = 'marital_statuses'; // ganti sesuai nama tabel di database kamu
    protected $fillable = [
        'status', // e.g., Single, Married, Divorced, Widowed
        'description', // Optional description of the marital status
    ];
    public function personels()
    {
        return $this->hasMany(Personel::class);
    }
}
