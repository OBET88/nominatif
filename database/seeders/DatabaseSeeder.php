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
            BranchSeeder::class, // Seeder for branches
            CategorySeeder::class, // Seeder for categories
            RankSeeder::class, // Seeder for ranks
            GenderSeeder::class, //
            // PositionSeeder::class,                     
            // PersonelSeeder::class,


        ]);
        // You can add more seeders here as needed
    }
}
