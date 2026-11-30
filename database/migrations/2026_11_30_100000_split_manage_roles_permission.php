<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah permission baru
        $rolePermission = Permission::firstOrCreate(
            ['name' => 'manage-role-permission'],
            ['guard_name' => 'web']
        );
        $roleMenu = Permission::firstOrCreate(
            ['name' => 'manage-role-menu'],
            ['guard_name' => 'web']
        );

        // Assign ke role admin
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching([
                $rolePermission->id,
                $roleMenu->id,
            ]);
        }

        // Hapus permission lama manage-roles
        Permission::where('name', 'manage-roles')->delete();
    }

    public function down(): void
    {
        $old = Permission::firstOrCreate(
            ['name' => 'manage-roles'],
            ['guard_name' => 'web']
        );

        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching([$old->id]);
        }

        Permission::whereIn('name', ['manage-role-permission', 'manage-role-menu'])->delete();
    }
};
