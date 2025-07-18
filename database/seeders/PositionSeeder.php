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
        //
        DB::table('positions')->insert([
            [
                'code' => 1,
                'name' => 'Software Engineer',
                'description' => 'Responsible for developing software applications.',
                'department_id' => 1, // Assuming department ID 1 exists
                'level' => 'Junior',
                'status' => 'P', // Promosi
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 2,
                'name' => 'Project Manager',
                'description' => 'Oversees project execution and team management.',
                'department_id' => 2, // Assuming department ID 2 exists
                'level' => 'Senior',
                'status' => 'M', // Mantap
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more positions as needed
        ]);
    }
}
