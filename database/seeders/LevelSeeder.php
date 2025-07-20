<?php

namespace Database\Seeders;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('levels')->insert([
            [
                'code' => 'LVL-001',
                'name' => 'SERKA-SERMA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-002',
                'name' => 'TA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-003',
                'name' => 'KAPTEN',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-004',
                'name' => 'MAYOR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-005',
                'name' => 'SERDA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
