<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('personels')->insert([
            [
                'nrp' => '1234567890',
                'name' => 'John Doe',
                'email' => 'adsa@dsas.com',
                'phone' => '081234567890',
                'address' => '123 Main St, City, Country',
                'date_of_birth' => '1990-01-01',
                'religion_id' => 1, // Assuming religion ID 1 exists
                'marital_status_id' => 1, // Assuming marital status ID 1 exists
                'photo' => 'path/to/photo.jpg',
                'rank_id' => '1',
                'position_id' => 1, // Assuming position code 1 exists
                'place_of_birth' => 'City, Country',
                'actual_department_id' => '1', // Assuming department ID 1 exists
                'is_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'nik' => '1234567890123456', // Example NIK
                'branch_id' => 1, // Assuming branch ID 1 exists
            ],
            [
                'nrp' => '0987654321',
                'name' => 'Jane Smith',
                'email' => 'ad@dasdsa.com',
                'phone' => '082345678901',
                'address' => '456 Elm St, City, Country',
                'date_of_birth' => '1992-02-02',
                'religion_id' => 2, // Assuming religion ID 2 exists
                'marital_status_id' => 2, // Assuming marital status ID 2 exists
                'photo' => 'path/to/photo2.jpg',
                'rank_id' => '2',
                'position_id' => 2, // Assuming position code 2 exists
                'place_of_birth' => 'Another City, Country',
                'actual_department_id' => '1', // Assuming department ID 1 exists
                'is_status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
                'nik' => '6543210987654321', // Example NIK
                'branch_id' => 2, // Assuming branch ID 2 exists
            ],
            // Add more personels as needed
            [
                'nrp' => '1122334455',
                'name' => 'Alice Johnson',
                'email' => 'sdad@dafs.com',
                'phone' => '083456789012',
                'address' => '789 Oak St, City, Country',
                'date_of_birth' => '1988-03-03',
                'religion_id' => 3, // Assuming religion ID 3 exists
                'marital_status_id' => 1, // Assuming marital status ID 1 exists
                'photo' => 'path/to/photo3.jpg',
                'rank_id' => '3',
                'position_id' => 3, // Assuming position code 1 exists
                'place_of_birth' => 'Third City, Country',
                'actual_department_id' => '2', // Assuming department ID 2 exists
                'is_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
                'nik' => '1122334455667788', // Example NIK
                'branch_id' => 1, // Assuming branch ID 1 exists
            ],
        ]);
    }
}
