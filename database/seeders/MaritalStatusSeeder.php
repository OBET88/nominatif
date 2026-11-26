<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaritalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('marital_statuses')->count() > 0) {
            return;
        }
        //
        DB::table('marital_statuses')->insert([
            [
                'status' => 'Single',
                'description' => 'Not married or in a committed relationship',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status' => 'Married',
                'description' => 'Legally united in marriage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status' => 'Divorced',
                'description' => 'Legally dissolved marriage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status' => 'Widowed',
                'description' => 'Surviving spouse after the death of a partner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
