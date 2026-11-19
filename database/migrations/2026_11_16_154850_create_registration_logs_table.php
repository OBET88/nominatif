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
        Schema::create('registration_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_campaign_id')->constrained('qr_campaigns')->onDelete('cascade');
            $table->string('nrp'); // NRP yang diinput user
            $table->enum('action', ['create', 'update', 'view'])->default('view');
            $table->enum('status', ['draft', 'submitted', 'verified', 'rejected'])->default('draft');
            $table->foreignId('personel_id')->nullable()->constrained('personels')->onDelete('set null');
            $table->json('form_data')->nullable(); // Snapshot data form yang diinput
            $table->json('validation_errors')->nullable(); // Error validasi jika ada
            $table->string('ip_address')->nullable(); // IP pengunjung
            $table->text('user_agent')->nullable(); // User agent browser
            $table->dateTime('submitted_at')->nullable(); // Waktu submit final
            $table->dateTime('verified_at')->nullable(); // Waktu verifikasi admin
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable(); // Catatan admin
            $table->timestamps();
            
            $table->index(['qr_campaign_id', 'nrp']);
            $table->index(['personel_id', 'status']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_logs');
    }
};
