<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Default roles
        $admin = Role::firstOrCreate(['name' => 'admin'], ['guard_name' => 'web']);
        $user  = Role::firstOrCreate(['name' => 'user'],  ['guard_name' => 'web']);

        // Default permissions
        $permissions = [
            'manage-users',
            'manage-roles',
            'manage-campaign',
            'manage-personel',
            'manage-master',
            'view-reports',
            'edit-reports',
            'view-dashboard',
        ];

        $permModels = [];
        foreach ($permissions as $p) {
            $permModels[$p] = Permission::firstOrCreate(
                ['name' => $p],
                ['guard_name' => 'web']
            );
        }

        // admin gets all permissions
        $admin->permissions()->sync(array_column($permModels, 'id'));

        // user gets limited permissions
        $user->permissions()->sync([
            $permModels['view-dashboard']->id,
            $permModels['view-reports']->id,
        ]);

        // Sinkronkan user eksisting dengan role di kolom legacy → pivot
        // (agar permission enforcement di middleware benar-benar berjalan)
        User::where('role', 'admin')->get()->each(function ($u) use ($admin, $user) {
            $u->roles()->sync([$admin->id]);
        });
        User::where('role', 'user')->get()->each(function ($u) use ($user) {
            $u->roles()->sync([$user->id]);
        });
    }
}
