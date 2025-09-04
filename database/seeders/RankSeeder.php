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
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-002',
                'name' => 'Lieutenant',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-003',
                'name' => 'Captain',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-004',
                'name' => 'Major',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-005',
                'name' => 'Colonel',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-006',
                'name' => 'General',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-007',
                'name' => 'Admiral',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-008',
                'name' => 'Commander',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-009',
                'name' => 'Chief Warrant Officer',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-010',
                'name' => 'Warrant Officer',
                'category_id' => 1, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [                'code' => 'RANK-011',
                'name' => 'Staff Sergeant',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more ranks as needed
        ]);

    }
}
