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
            'view-dashboard',
            'manage-master',
            'manage-religions',
            'manage-marital-status',
            'manage-departments',
            'manage-positions',
            'manage-campaign',
            'manage-users',
            'manage-role-permission',
            'manage-role-menu',
            'manage-personel',
            'manage-activation',
            'view-reports',
            'edit-reports',
            'view-report-nominatif-nik',
            'view-report-nominatif-custom',
            'view-report-nominatif',
            'view-report-keluarga',
            'view-report-nomnyata',
            'view-monthly-110',
            'view-monthly-112',
            'view-monthly-210',
            'view-monthly-212',
            'view-monthly-rekap',
            'view-rekap-rutin-pmpp',
            'view-rekap-rutin-pmpp-pangkat',
            'view-rekap-personel-per-satker',
            'view-rekap-personel-per-satker-pangkat',
            'view-rekap-personel-per-matra',
            'view-rekap-personel-per-matra-pangkat',
            'view-monthly-rekap-pangkat-matra',
            'view-master-rank',
            'manage-strength-types',
            'export-master-rank',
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
            $permModels['view-report-nominatif-nik']->id,
            $permModels['view-report-nominatif-custom']->id,
            $permModels['view-report-nominatif']->id,
            $permModels['view-report-keluarga']->id,
            $permModels['view-report-nomnyata']->id,
            $permModels['view-monthly-110']->id,
            $permModels['view-monthly-112']->id,
            $permModels['view-monthly-210']->id,
            $permModels['view-monthly-212']->id,
            $permModels['view-monthly-rekap']->id,
            $permModels['view-monthly-rekap-pangkat-matra']->id,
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
