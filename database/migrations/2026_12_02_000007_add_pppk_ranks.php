<?php

use Database\Seeders\PppkRankSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new PppkRankSeeder)->run();
    }

    public function down(): void
    {
        // Personnel may already reference these ranks.
    }
};
