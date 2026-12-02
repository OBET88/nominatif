<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personel extends Model
{
    /** @use HasFactory<\Database\Factories\PersonelFactory> */
    use HasFactory;

    protected $hidden = ['notes', 'temporary_position'];

    protected $fillable = [
        'nrp',
        'notes',
        'temporary_position',
        'name',
        'email',
        'phone',
        'address',
        'place_of_birth',
        'date_of_birth',
        'religion_id',
        'marital_status_id',
        'photo',
        'riwayat_hidup_path',
        'kep_path',
        'skp_path',
        'kk_path',
        'bpjs_path',
        'npwp_path',
        'rank_id',
        'position_id',
        'actual_department_id',
        'is_status',
        'date_of_joining',
        'nik',
        'npwp',
        'no_bpjs',
        'branch_id',
        'strength_type',
        'korps',
        'gender_id',
        'blood_type',
        'children',
        'spouse_name',
        'marriage_certificate_number',
        'father_name',
        'mother_name',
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

    public function strengthType()
    {
        return $this->belongsTo(StrengthType::class, 'strength_type', 'code');
    }

    public function strengthTypeLabel(): string
    {
        return $this->strengthType?->name ?? 'Belum diisi';
    }

    public function scopeCountedInReport($query, array $strengthTypes, bool $includePppk)
    {
        $query->where('is_status', 'active');

        if ($strengthTypes === []) {
            return $query->whereRaw('0 = 1');
        }

        $query->whereIn('strength_type', StrengthType::active()->select('code')->whereIn('code', $strengthTypes));

        if (! $includePppk) {
            $query->whereDoesntHave('branch', function ($branch) {
                $branch->where('name', 'PPPK');
            });
        }

        return $query;
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class, 'gender_id');
    }

    public function documents()
    {
        return $this->hasMany(PersonelDocument::class);
    }
    
}
