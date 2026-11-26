<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('departments')->count() > 0) {
            return;
        }
        //
        DB::table('departments')->insert([
            [
                'name' => 'Unsur Pimpinan',
                'alias1' => 'Unsur Pimpinan',
                'alias2' => '',
                'alias3' => '',
                'code' => 'HR001',
            ],
            [
                'name' => 'Inspektorat',
                'alias1' => 'Unsur Pembantu Pimpinan',
                'alias2' => 'Inspektorat',
                'alias3' => '',
                'code' => 'FIN001',
            ],
            [
                'name' => 'Denma',
                'alias1' => '',
                'alias2' => 'Denma',
                'alias3' => 'Pok Komando',
                'code' => 'IT001',
            ],
             
    ]);
    }
}
