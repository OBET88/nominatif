<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personel extends Model
{
    /** @use HasFactory<\Database\Factories\PersonelFactory> */
    use HasFactory;

    public const LEGACY_DOCUMENT_COLUMNS = [
        'riwayat_hidup_path' => 'Riwayat Hidup',
        'kep_path' => 'KEP',
        'skp_path' => 'SKP',
        'kk_path' => 'KK',
        'bpjs_path' => 'BPJS',
        'npwp_path' => 'NPWP',
    ];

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
        'kep_pangkat',
        'tmt_pangkat',
        'kep_jabatan',
        'tmt_jabatan',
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
    protected $casts = [
        'tmt_pangkat' => 'date',
        'tmt_jabatan' => 'date',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $personel) {
            if ($personel->isDirty('rank_id') && ! $personel->isDirty(['kep_pangkat', 'tmt_pangkat'])) {
                $personel->kep_pangkat = null;
                $personel->tmt_pangkat = null;
            }

            if (! $personel->isDirty(['position_id', 'temporary_position'])
                || $personel->isDirty(['kep_jabatan', 'tmt_jabatan'])) {
                return;
            }

            $previousTemporary = $personel->getOriginal('temporary_position');
            $oldPositionName = $previousTemporary
                ?: Position::whereKey($personel->getOriginal('position_id'))->value('name');
            $newPositionName = $personel->temporary_position
                ?: Position::whereKey($personel->position_id)->value('name');

            $sameAppointment = $personel->isDirty('position_id') && $personel->isDirty('temporary_position')
                && filled($previousTemporary) && blank($personel->temporary_position)
                && filled($newPositionName)
                && mb_strtolower(trim($oldPositionName)) === mb_strtolower(trim($newPositionName));

            $sameTemporaryLabel = ! $personel->isDirty('position_id') && filled($oldPositionName)
                && filled($newPositionName)
                && mb_strtolower(trim($oldPositionName)) === mb_strtolower(trim($newPositionName));

            if (! $sameAppointment && ! $sameTemporaryLabel) {
                $personel->kep_jabatan = null;
                $personel->tmt_jabatan = null;
            }
        });
    }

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
