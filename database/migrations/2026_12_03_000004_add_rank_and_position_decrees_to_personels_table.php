<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->string('kep_pangkat')->nullable();
            $table->date('tmt_pangkat')->nullable();
            $table->string('kep_jabatan')->nullable();
            $table->date('tmt_jabatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->dropColumn(['kep_pangkat', 'tmt_pangkat', 'kep_jabatan', 'tmt_jabatan']);
        });
    }
};
