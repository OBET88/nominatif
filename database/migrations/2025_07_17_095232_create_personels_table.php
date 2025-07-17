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
        Schema::create('personels', function (Blueprint $table) {
            $table->id();
            $table->string('nrp'); // NRP or NIP
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->foreignId('religion_id')->nullable()->constrained('religions')->onDelete('set null'); // Foreign key to religions table
           // $table->foreignId('marital_status_id')->nullable()->constrained('marital_statuses')->onDelete('set null'); // Foreign key to marital statuses table
           // $table->string('marital_status')->nullable(); // e.g., Single, Married, Divorced
           $table->foreignId('marital_status_id')->nullable()->constrained('marital_statuses')->onDelete('set null');

            $table->string('photo')->nullable(); // Path to the photo file
            $table->string('rank')->nullable(); // e.g., Junior, Senior, Manager // pangkat
            $table->string('position')->nullable(); // e.g., Software Engineer, Sales Executive //jabatan
            $table->string('place_of_birth')->nullable();           
            $table->string('actual_department')->nullable(); // e.g., HR, IT, Sales //satker nyata
            $table->enum('is_status', ['active', 'inactive'])->default('inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personels');
    }
};
