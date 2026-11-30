<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->string('npwp', 30)->nullable()->after('nik');
            $table->string('no_bpjs', 30)->nullable()->after('npwp');
            $table->string('npwp_path')->nullable()->after('bpjs_path');
        });
    }

    public function down(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->dropColumn(['npwp', 'no_bpjs', 'npwp_path']);
        });
    }
};
