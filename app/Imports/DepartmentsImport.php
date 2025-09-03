<?php

namespace App\Imports;

use App\Models\Department;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DepartmentsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // $row will now be an associative array: ['name' => ..., 'description' => ...]
        if (empty($row['name'])) {
            return null;
        }
        return new Department([
            'name' => $row['name'],
            'alias1' => $row['alias1'] ?? null,
            'alias2' => $row['alias2'] ?? null,
            'alias3' => $row['alias3'] ?? null,
            'code' => $row['code'] ?? null, // Assuming 'code' is also a column in your Excel file
        ]);
    }
}
