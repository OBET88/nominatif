<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('branches')->count() > 0) {
            return;
        }
        //
        DB::table('branches')->insert([
            [
                'name' => 'TNI AD',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TNI AL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TNI AU',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PNS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CPNS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PPPK',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
