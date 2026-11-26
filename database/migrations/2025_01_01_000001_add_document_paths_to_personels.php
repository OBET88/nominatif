<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->string('riwayat_hidup_path')->nullable()->after('photo');
            $table->string('kep_path')->nullable()->after('riwayat_hidup_path');
            $table->string('skp_path')->nullable()->after('kep_path');
            $table->string('kk_path')->nullable()->after('skp_path');
            $table->string('bpjs_path')->nullable()->after('kk_path');
        });
    }

    public function down(): void
    {
        Schema::table('personels', function (Blueprint $table) {
            $table->dropColumn(['riwayat_hidup_path', 'kep_path', 'skp_path', 'kk_path', 'bpjs_path']);
        });
    }
};
