<?php

namespace App\Imports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PositionsImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Position([
            //
            'code' => $row['code'] ?? null, // Assuming 'code' is a column in your Excel file
            'name' => $row['name'] ?? null,
            'description' => $row['description'] ?? null,
            'branch_id' => $row['branch_id'] ?? null, // Assuming 'branch_id' is a column in your Excel file
            'department_id' => $row['department_id'] ?? null, // Assuming 'department_id' is a column in your Excel file
            'level_id' => $row['level_id'] ?? null, // Assuming 'level_id' is a column in your Excel file
            'status' => $row['status'] ?? null, // Assuming 'status' is a column in your Excel file
            'taken' => $row['taken'] ?? 'N', // Default to 'N' if not provided
        ]);
    }
}
