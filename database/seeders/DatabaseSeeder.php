<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            RolePermissionSeeder::class,
            ReligionsSeeder::class, // Assuming you have a ReligionSeeder
            MaritalStatusSeeder::class, // Assuming you have a MaritalStatusSeeder
            DepartmentSeeder::class,
            LevelSeeder::class,
            CategorySeeder::class, // Seeder for categories
            BranchSeeder::class, // Seeder for branches
            RankSeeder::class, // Seeder for ranks
            PppkRankSeeder::class,
            GenderSeeder::class, //
            // PositionSeeder::class,                     
            // PersonelSeeder::class,


        ]);
        // You can add more seeders here as needed
    }
}
