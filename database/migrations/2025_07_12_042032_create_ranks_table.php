<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ranks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Unique code for the rank, e.g., RANK-001
            $table->string('name'); // Name of the rank, e.g., Sergeant, Lieutenant
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Foreign key to categories table
            $table->enum('active', ['Y', 'N'])->default('Y'); // Status of the rank
            $table->integer('dsp_ad')->default(0); // DSP for ADM
            $table->integer('dsp_al')->default(0); // DSP for AL
            $table->integer('dsp_au')->default(0); // DSP for AU
            $table->integer('dsp_pns')->default(0); // DSP for PNS
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ranks');
    }
};
