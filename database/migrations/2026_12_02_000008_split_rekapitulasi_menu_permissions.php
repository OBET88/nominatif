<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const MENUS = [
        'view-rekap-rutin-pmpp-pangkat',
        'view-rekap-personel-per-satker',
        'view-rekap-personel-per-satker-pangkat',
        'view-rekap-personel-per-matra',
        'view-rekap-personel-per-matra-pangkat',
    ];

    public function up(): void
    {
        $legacy = Permission::where('name', 'view-rekap-rutin-pmpp')->where('guard_name', 'web')->first();
        $roleIds = $legacy?->roles()->pluck('roles.id') ?? collect();
        $userIds = $legacy?->users()->pluck('users.id') ?? collect();
        $adminId = Role::where('name', 'admin')->where('guard_name', 'web')->value('id');
        if ($adminId !== null) {
            $roleIds = $roleIds->push($adminId)->unique()->values();
        }

        foreach (self::MENUS as $name) {
            $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            $permission->roles()->syncWithoutDetaching($roleIds->all());
            $permission->users()->syncWithoutDetaching($userIds->all());
        }
    }

    public function down(): void
    {
        Permission::whereIn('name', self::MENUS)->where('guard_name', 'web')->delete();
    }
};
