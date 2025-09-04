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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // kode posisi yang unik
            //$table->string('code')->unique(); // Unique code for the position, e.g., POS-001
            $table->string('name'); // Name of the position, e.g., Software Engineer, Sales Executive
            $table->string('description')->nullable(); // Optional description of the position // nama sesuai perpang 73
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('set null'); // Foreign key to branches table
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null'); // Foreign key to departments table
            $table->foreignId('level_id')->nullable()->constrained('levels')->onDelete('set null');; // Level of the position, e.g., Junior, Senior, Manager //jjg pangkat jabatan
            $table->enum('status', ['P', 'M', '-'])->nullable(); //P Promosi M Mantap
            $table->enum('taken',['Y','N'])->default('N')->nullable(); // User who created the position
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
