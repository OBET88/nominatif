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
            $table->string('nrp')->unique(); // NRP or NIP
            $table->string('name');
            $table->foreignId('gender_id')->nullable()->constrained('genders')->onDelete('set null'); // Foreign
            $table->string('children')->nullable(); // Number of children
            $table->string('nik',16)->unique(); // National Identification Number
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('set null'); // Foreign key to branches table
            $table->string('korps')->nullable(); // Corps or Division
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->foreignId('religion_id')->nullable()->constrained('religions')->onDelete('set null'); // Foreign key to religions table
            $table->foreignId('marital_status_id')->nullable()->constrained('marital_statuses')->onDelete('set null');
            $table->string('photo')->nullable(); // Path to the photo file
            $table->foreignId('rank_id')->nullable()->constrained('ranks')->onDelete('set null'); // e.g., Junior, Senior, Manager // pangkat
            $table->foreignId('position_id')->nullable()->unique()->constrained('positions')->onDelete('set null'); // Foreign key to positions table 
            $table->foreignId('actual_department_id')->nullable()->constrained('departments')->onDelete('set null'); // Foreign key to departments table
            $table->date('date_of_joining')->nullable(); // Date when the personel joined the organization
            $table->enum('is_status', ['active', 'inactive'])->default('inactive');
            $table->timestamps();

            // Foreign key ke t_position.code (bukan id)
            // $table->foreign('position_code')->references('code')->on('positions')->onDelete('set null');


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
