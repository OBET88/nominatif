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
        Schema::create('rankreports', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Unique code for the rank, e.g., RANK-001
            $table->string('name'); // Name of the rank, e.g., Sergeant, Lieutenant
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Foreign key to categories table
            $table->enum('active', ['Y', 'N'])->default('Y'); // Status of the rank

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rankreports');
    }
};
