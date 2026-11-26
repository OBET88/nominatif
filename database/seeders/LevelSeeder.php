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
        if (DB::table('levels')->count() > 0) {
            return;
        }
        //
        DB::table('levels')->insert([
            [
                'code' => 'LVL-001',
                'name' => 'Bintang 2 (P)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-002',
                'name' => 'Bintang 1 (P)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-003',
                'name' => 'Kolonel (M)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-004',
                'name' => 'Kolonel (P)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-005',
                'name' => 'Letkol (M)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-006',
                'name' => 'Letkol (P)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-007',
                'name' => 'Mayor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-008',
                'name' => 'Kapten',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-009',
                'name' => 'Letnan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-010',
                'name' => 'Serma-Peltu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-011',
                'name' => 'Serda-Serka',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-012',
                'name' => 'Kopda - Kopka',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-013',
                'name' => 'Prada-Praka',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-014',
                'name' => 'PNS IV/a',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-015',
                'name' => 'PNS III/c-III/d',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LVL-016',
                'name' => 'PNS II/c-II/d',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
