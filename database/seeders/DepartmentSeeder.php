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
        //
        DB::table('departments')->insert([
            [
                'name' => 'Human Resources',
                'description' => 'Handles employee relations and benefits.',
                'code' => 'HR001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ditbinpers',
                'description' => 'Manages personnel and administrative tasks.',
                'code' => 'DBP001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Denma',
                'description' => 'Responsible for administrative and logistical support.',
                'code' => 'DEN001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
             
    ]);
    }
}
