<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReligionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        if (DB::table('religions')->count() > 0) {
            return;
        }

        DB::table('religions')->insert([
            [
                'name' => 'Islam',
                'description' => 'A monotheistic religion founded on the teachings of the Prophet Muhammad.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Protestant Christianity',
                'description' => 'A monotheistic religion based on the life and teachings of Jesus Christ.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hinduism',
                'description' => 'An ancient religion with a variety of beliefs and practices, primarily practiced in India.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Buddhism',
                'description' => 'A spiritual tradition focusing on personal spiritual development and the attainment of a deep insight into the true nature of life.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Catholicism',
                'description' => 'A Christian denomination led by the Pope, with a rich tradition of rituals and teachings.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Add more religions as needed
        ]);
        // You can add more religion data here as needed    
    }
}
