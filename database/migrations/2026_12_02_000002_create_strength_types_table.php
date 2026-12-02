<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('strength_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('included_by_default')->default(false);
        });

        DB::table('strength_types')->insert([
            ['code' => 'organic', 'name' => 'Organic', 'sort_order' => 1, 'included_by_default' => true],
            ['code' => 'bp', 'name' => 'BP', 'sort_order' => 2, 'included_by_default' => false],
            ['code' => 'luar_formasi', 'name' => 'Luar formasi', 'sort_order' => 3, 'included_by_default' => false],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('strength_types');
    }
};
