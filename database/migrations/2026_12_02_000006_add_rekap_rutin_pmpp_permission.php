<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate([
            'name' => 'view-rekap-rutin-pmpp',
            'guard_name' => 'web',
        ]);

        Role::where('name', 'admin')->where('guard_name', 'web')->first()
            ?->permissions()->syncWithoutDetaching([$permission->id]);
    }

    public function down(): void
    {
        Permission::where('name', 'view-rekap-rutin-pmpp')->where('guard_name', 'web')->delete();
    }
};
