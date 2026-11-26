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
        if (DB::table('ranks')->count() > 0) {
            return;
        }
        //
        DB::table('ranks')->insert([
            [
                'code' => 'RANK-001',
                'name' => 'Bintang 2',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 1, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-002',
                'name' => 'Bintang 1',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 1, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-003',
                'name' => 'Kolonel',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 5, // DSP for ADM
                'dsp_al'    => 3, // DSP for AL
                'dsp_au'    => 2, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-004',
                'name' => 'Letkol',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 17, // DSP for ADM
                'dsp_al'    => 10, // DSP for AL
                'dsp_au'    => 7, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-005',
                'name' => 'Mayor',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 36, // DSP for ADM
                'dsp_al'    => 22, // DSP for AL
                'dsp_au'    => 14, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-006',
                'name' => 'Kapten',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 40, // DSP for ADM
                'dsp_al'    => 23, // DSP for AL
                'dsp_au'    => 16, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-007',
                'name' => 'Lettu',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 10, // DSP for ADM
                'dsp_al'    => 6, // DSP for AL
                'dsp_au'    => 4, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-008',
                'name' => 'Letda',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-009',
                'name' => 'Peltu',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 58, // DSP for ADM
                'dsp_al'    => 34, // DSP for AL
                'dsp_au'    => 23, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-010',
                'name' => 'Pelda',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-011',
                'name' => 'Serma',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-012',
                'name' => 'Serka',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 54, // DSP for ADM
                'dsp_al'    => 32, // DSP for AL
                'dsp_au'    => 21, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-013',
                'name' => 'Sertu',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-014',
                'name' => 'Serda',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-015',
                'name' => 'Kopka',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 144, // DSP for ADM
                'dsp_al'    => 86, // DSP for AL
                'dsp_au'    => 58, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-016',
                'name' => 'Koptu',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-017',
                'name' => 'Kopda',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-018',
                'name' => 'Praka',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 47, // DSP for ADM
                'dsp_al'    => 28, // DSP for AL
                'dsp_au'    => 19, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-019',
                'name' => 'Pratu',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-020',
                'name' => 'Prada',
                'category_id' => 2, // Assuming 'TNI' has ID 2 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-021',
                'name' => 'IV/c',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-022',
                'name' => 'IV/b',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-023',
                'name' => 'IV/a',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 1, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-024',
                'name' => 'III/d',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 2, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-025',
                'name' => 'III/c',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-026',
                'name' => 'III/b',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-027',
                'name' => 'III/a',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-028',
                'name' => 'II/d',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 14, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-029',
                'name' => 'II/c',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-030',
                'name' => 'II/b',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-031',
                'name' => 'II/a',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-032',
                'name' => 'I/d',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-033',
                'name' => 'I/c',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-034',
                'name' => 'I/b',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'RANK-035',
                'name' => 'I/a',
                'category_id' => 1, // Assuming 'PNS' has ID 1 in categories table
                'active' => 'Y', // Active status
                'dsp_ad' => 0, // DSP for ADM
                'dsp_al'    => 0, // DSP for AL
                'dsp_au'    => 0, // DSP for AU
                'dsp_pns'   => 0, // DSP for PNS
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more ranks as needed
        ]);
    }
}
