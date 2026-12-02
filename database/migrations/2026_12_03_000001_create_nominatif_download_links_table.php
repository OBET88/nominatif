<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nominatif_download_links', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->text('token');
            $table->timestamp('expires_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nominatif_download_links');
    }
};
