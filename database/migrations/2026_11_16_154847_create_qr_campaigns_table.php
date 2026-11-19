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
        Schema::create('qr_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama kampanye, mis: "Registrasi Personel 2026"
            $table->string('slug')->unique(); // URL slug, mis: "registrasi-personel-2026"
            $table->text('description')->nullable(); // Deskripsi kampanye
            $table->string('token')->unique(); // Token unik untuk QR code
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            $table->dateTime('starts_at')->nullable(); // Tanggal mulai
            $table->dateTime('ends_at')->nullable(); // Tanggal berakhir
            $table->integer('max_registrations')->nullable(); // Maksimal registrasi (null = unlimited)
            $table->integer('current_registrations')->default(0); // Counter registrasi
            $table->boolean('allow_edit_existing')->default(true); // Boleh edit data existing
            $table->json('required_fields')->nullable(); // Field wajib custom per kampanye
            $table->timestamps();
            
            $table->index(['token', 'status']);
            $table->index(['slug', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_campaigns');
    }
};
