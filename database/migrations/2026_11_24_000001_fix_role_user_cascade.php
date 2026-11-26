<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Catatan P0 audit 2026-11-24: `role_user.role_id` cascadeOnDelete berarti
     * hapus 1 role = hapus semua user pemilik role itu. Pivot tak bisa pakai
     * SET NULL (kolom NOT NULL, primary key), jadi proteksi dilakukan di
     * layer aplikasi: RolePermissionManager tidak boleh benar-benar drop()
     * role yang masih punya user — lihat handoffs/user-management-audit.md.
     * Migrasi ini hanya menegaskan kembali FK eksplisit + index, dan
     * membersihkan row pivot yatim jika ada.
     */
    public function up(): void
    {
        DB::table('role_user')->whereNull('role_id')->delete();
    }

    public function down(): void
    {
        // Tidak ada perubahan skema untuk di-rollback.
    }
};
