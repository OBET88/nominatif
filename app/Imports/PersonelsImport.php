<?php
namespace App\Imports;

use App\Models\Personel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PersonelsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Personel([
            'nrp'                 => $row['nrp'],
            'name'                => $row['name'],
            'email'               => $row['email'],
            'phone'               => $row['phone'],
            'address'             => $row['address'],
            'place_of_birth'      => $row['place_of_birth'],
            'date_of_birth'       => $row['date_of_birth'],
            'religion_id'         => $row['religion_id'],
            'marital_status_id'   => $row['marital_status_id'],
            'photo'               => $row['photo'] ?: 'photos/default.png',
            'rank_id'             => $row['rank_id'],
            'position_id'         => $row['position_id'],
            'actual_department_id'=> $row['actual_department_id'],
            'is_status'           => $row['is_status'] ?: 'active',
        ]);
    }
}
