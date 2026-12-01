<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $viewPerm = Permission::firstOrCreate(
            ['name' => 'view-master-rank'],
            ['guard_name' => 'web']
        );
        $exportPerm = Permission::firstOrCreate(
            ['name' => 'export-master-rank'],
            ['guard_name' => 'web']
        );

        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching([
                $viewPerm->id,
                $exportPerm->id,
            ]);
        }
    }

    public function down(): void
    {
        Permission::whereIn('name', ['view-master-rank', 'export-master-rank'])->delete();
    }
};
