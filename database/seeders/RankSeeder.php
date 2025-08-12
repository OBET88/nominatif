<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class RankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('ranks')->insert([
            [
                'code' => 'RANK-001',
                'name' => 'Sergeant',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-002',
                'name' => 'Lieutenant',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-003',
                'name' => 'Captain',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-004',
                'name' => 'Major',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-005',
                'name' => 'Colonel',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-006',
                'name' => 'General',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-007',
                'name' => 'Admiral',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-008',
                'name' => 'Commander',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-009',
                'name' => 'Chief Warrant Officer',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-010',
                'name' => 'Warrant Officer',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-011',
                'name' => 'Staff Sergeant',
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more ranks as needed
        ]);

    }
}
