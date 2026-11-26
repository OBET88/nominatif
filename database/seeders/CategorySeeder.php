<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('categories')->count() > 0) {
            return;
        }
        //

        DB::table('categories')->insert([
            [
                'name' => 'PNS',
                'description' => 'Pegawai Negeri Sipil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TNI',
                'description' => 'Tentara Nasional Indonesia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'POLRI',
                'description' => 'Kepolisian Negara Republik Indonesia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HONORER',
                'description' => 'Pegawai Honorer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
