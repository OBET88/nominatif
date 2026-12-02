<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PppkRankSeeder extends Seeder
{
    public function run(): void
    {
        $categoryId = DB::table('categories')->where('name', 'PNS')->value('id');

        if ($categoryId === null) {
            return;
        }

        $now = now();
        $ranks = [];
        foreach (['I', 'IV', 'V', 'VI', 'VII', 'IX', 'X', 'XI'] as $group) {
            $ranks[] = [
                'code' => 'PPPK-' . $group,
                'name' => 'Golongan ' . $group,
                'category_id' => $categoryId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('ranks')->insertOrIgnore($ranks);
    }
}
