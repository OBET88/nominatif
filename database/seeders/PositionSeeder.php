<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('positions')->count() > 0) {
            return;
        }
        //
        DB::table('positions')->insert([
            [
                'code' => 1,
                'name' => 'Software Engineer',
                'description' => 'Responsible for developing software applications.',
                'branch_id' => 1, // Assuming branch ID 1 exists
                'department_id' => 1, // Assuming department ID 1 exists
                'level_id' => '1',
                'status' => 'P', // Promosi
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 2,
                'name' => 'Project Manager',
                'description' => 'Oversees project execution and team management.',
                'branch_id' => 2, // Assuming branch ID 2 exists
                'department_id' => 2, // Assuming department ID 2 exists
                'level_id' => '2',
                'status' => 'M', // Mantap
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more positions as needed
            [
                'code' => 3,
                'name' => 'Sales Executive',
                'description' => 'Handles client relationships and sales strategies.',
                'branch_id' => 3, // Assuming branch ID 3 exists
                'department_id' => 3, // Assuming department ID 3 exists
                'level_id' => '1',
                'status' => 'P', // Promosi
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ]);
    }
}
