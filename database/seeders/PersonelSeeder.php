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
                'nrp' => '123456789',
                'name' => 'John Doe',
                'email' => 'fasfas@gmail.com',
                'phone' => '08123456789',
                'address' => 'Jl. Contoh No. 1',
                'date_of_birth' => '1990-01-01',
                'religion_id' => '1', // Assuming '1' corresponds to Islam in the religions table
                'marital_status_id' => '1',
                'photo' => 'path/to/photo1.jpg',
                'rank' => 'Junior',
                'position' => 'Software Engineer',
                'place_of_birth' => 'Jakarta',
                'actual_department' => 'IT',
                'is_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nrp' => '987654321',
                'name' => 'Jane Smith',
                'email' => 'dada@gmail.com',
                'phone' => '08234567890',
                'address' => 'Jl. Contoh No. 2',
                'date_of_birth' => '1992-02-02',
                'religion_id' => '2',
                'marital_status_id' => '1', // Assuming '1' corresponds to Single in the marital statuses table
                'photo' => 'path/to/photo2.jpg',
                'rank' => 'Senior',
                'position' => 'Project Manager',
                'place_of_birth' => 'Bandung',
                'actual_department' => 'Management',
                'is_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tambahkan data lain sesuai kebutuhan
        ]);
        // You can add more personel data here as needed
    }
}
