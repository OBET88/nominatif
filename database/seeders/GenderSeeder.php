<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('genders')->count() > 0) {
            return;
        }
        //
        DB::table('genders')->insert([
            ['name' => 'Laki-laki'],
            ['name' => 'Perempuan'],
        ]);
    }
}
