<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate([
            'name' => 'manage-strength-types',
            'guard_name' => 'web',
        ]);

        $admin = Role::where('name', 'admin')->where('guard_name', 'web')->first();
        $admin?->permissions()->syncWithoutDetaching([$permission->id]);
    }

    public function down(): void
    {
        Permission::where('name', 'manage-strength-types')->where('guard_name', 'web')->delete();
    }
};
