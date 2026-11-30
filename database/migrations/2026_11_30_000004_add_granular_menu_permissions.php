<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const PERMISSIONS = [
        'view-dashboard',
        'manage-master',
        'manage-religions',
        'manage-marital-status',
        'manage-departments',
        'manage-positions',
        'manage-campaign',
        'manage-users',
        'manage-roles',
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
        'view-monthly-rekap-pangkat-matra',
    ];

    public function up(): void
    {
        $permIds = [];
        foreach (self::PERMISSIONS as $name) {
            $perm = Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
            $permIds[$name] = $perm->id;
        }

        // Pastikan role admin memiliki semua izin
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching(array_values($permIds));
        }

        // Pastikan role user yang sudah punya view-reports tetap mendapat izin granular laporan
        $user = Role::where('name', 'user')->first();
        if ($user && $user->permissions()->where('name', 'view-reports')->exists()) {
            $reportPerms = array_filter($permIds, fn ($k) => str_starts_with($k, 'view-report-') || str_starts_with($k, 'view-monthly-'), ARRAY_FILTER_USE_KEY);
            $user->permissions()->syncWithoutDetaching(array_values($reportPerms));
        }
    }

    public function down(): void
    {
        $granular = array_diff(self::PERMISSIONS, [
            'view-dashboard',
            'manage-master',
            'manage-campaign',
            'manage-users',
            'manage-roles',
            'manage-personel',
            'view-reports',
            'edit-reports',
        ]);

        Permission::whereIn('name', $granular)->delete();
    }
};
