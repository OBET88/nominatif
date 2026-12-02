<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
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
        $categories = DB::table('categories')->whereIn('name', ['TNI', 'PNS'])->pluck('id', 'name');

        DB::table('branches')->insert([
            [
                'name' => 'TNI AD',
                'category_id' => $categories->get('TNI'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TNI AL',
                'category_id' => $categories->get('TNI'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TNI AU',
                'category_id' => $categories->get('TNI'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PNS',
                'category_id' => $categories->get('PNS'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CPNS',
                'category_id' => $categories->get('PNS'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PPPK',
                'category_id' => $categories->get('PNS'),
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
