<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonelDocument extends Model
{
    protected $fillable = [
        'personel_id',
        'document_name',
        'file_path',
        'original_name',
    ];

    public function personel()
    {
        return $this->belongsTo(Personel::class);
    }
}
