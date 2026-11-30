<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->string('blood_type', 10)->nullable()->after('gender_id');
            $table->string('spouse_name')->nullable()->after('children');
            $table->string('marriage_certificate_number', 100)->nullable()->after('spouse_name');
            $table->string('father_name')->nullable()->after('marriage_certificate_number');
            $table->string('mother_name')->nullable()->after('father_name');
        });
    }

    public function down(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->dropColumn([
                'blood_type',
                'spouse_name',
                'marriage_certificate_number',
                'father_name',
                'mother_name',
            ]);
        });
    }
};
