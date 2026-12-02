<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Role;
use App\Models\Permission;

class RoleMenuManager extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Role Menu',
    ])]

    public ?int $selectedRoleId = null;
    public array $selectedPermissions = [];
    public string $roleNameInput = '';
    public string $newRoleName = '';

    public function mount(): void
    {
        $firstRole = Role::orderBy('name')->first();
        if ($firstRole) {
            $this->selectRole($firstRole->id);
        }
    }

    public function selectRole(int $id): void
    {
        $role = Role::with('permissions')->find($id);
        if (!$role) {
            $this->selectedRoleId = null;
            $this->selectedPermissions = [];
            $this->roleNameInput = '';
            return;
        }

        $this->selectedRoleId = (int) $role->id;
        $this->roleNameInput = $role->name;
        $this->selectedPermissions = $role->permissions
            ->pluck('id')
            ->map(fn ($pid) => (string) $pid)
            ->values()
            ->all();
    }

    public function selectAllPermissions(): void
    {
        $this->selectedPermissions = Permission::pluck('id')
            ->map(fn ($pid) => (string) $pid)
            ->values()
            ->all();
    }

    public function clearAllPermissions(): void
    {
        $this->selectedPermissions = [];
    }

    public function toggleGroup(array $permIds): void
    {
        $stringIds = array_map('strval', $permIds);
        $allSelected = count(array_intersect($stringIds, $this->selectedPermissions)) === count($stringIds);

        if ($allSelected) {
            $this->selectedPermissions = array_values(array_diff($this->selectedPermissions, $stringIds));
        } else {
            $this->selectedPermissions = array_values(array_unique(array_merge($this->selectedPermissions, $stringIds)));
        }
    }

    public function savePermissions(): void
    {
        if (!$this->selectedRoleId) {
            return;
        }

        $role = Role::findOrFail($this->selectedRoleId);
        $permIds = array_values(array_unique(array_map('intval', array_filter($this->selectedPermissions))));
        $role->permissions()->sync($permIds);

        // Reload from DB to ensure state is 100% in sync
        $this->selectRole($role->id);
        session()->flash('success', "Izin menu untuk role \"{$role->name}\" berhasil disimpan (" . count($permIds) . " izin aktif).");
    }

    public function renameRole(): void
    {
        if (!$this->selectedRoleId) {
            return;
        }

        $this->validate([
            'roleNameInput' => ['required', 'string', 'max:50', 'unique:roles,name,' . $this->selectedRoleId],
        ], [
            'roleNameInput.required' => 'Nama role wajib diisi.',
            'roleNameInput.unique'   => 'Nama role sudah digunakan.',
        ]);

        $role = Role::findOrFail($this->selectedRoleId);
        $role->name = trim($this->roleNameInput);
        $role->save();

        session()->flash('success', "Nama role berhasil diubah menjadi \"{$role->name}\".");
    }

    public function createRole(): void
    {
        $this->validate([
            'newRoleName' => ['required', 'string', 'max:50', 'unique:roles,name'],
        ], [
            'newRoleName.required' => 'Nama role baru wajib diisi.',
            'newRoleName.unique'   => 'Role sudah ada.',
        ]);

        $role = Role::create([
            'name' => trim($this->newRoleName),
            'guard_name' => 'web',
        ]);

        $this->newRoleName = '';
        $this->selectRole($role->id);
        session()->flash('success', "Role \"{$role->name}\" berhasil dibuat.");
    }

    protected function getPermissionGroups(): array
    {
        return [
            'Dashboard' => [
                'view-dashboard' => 'Dashboard Utama',
            ],
            'Master Data' => [
                'manage-religions'      => 'Menu Religions',
                'manage-marital-status' => 'Menu Marital Statuses',
                'manage-departments'    => 'Menu Departments',
                'manage-positions'      => 'Menu Positions',
                'view-master-rank'      => 'Menu Master Rank',
                'manage-strength-types'      => 'Menu Master Jenis Kekuatan',
                'export-master-rank'    => 'Export Master Rank',
                'manage-campaign'       => 'Menu QR Registrasi',
            ],
            'Personel & Aktivasi' => [
                'manage-personel'   => 'Menu Personel (Nominatif & Form)',
                'manage-activation' => 'Menu Activation Personel',
            ],
            'Laporan (Report)' => [
                'view-report-nominatif-nik'    => 'Nominatif NIK',
                'view-report-nominatif-custom' => 'Nominatif Custom',
                'view-report-nominatif'        => 'Nominatif Rutin dan QR Unduh Terisi',
                'view-report-keluarga'         => 'Nominatif Keluarga',
                'view-report-nomnyata'         => 'Nominatif Nyata Personel',
                'edit-reports'                 => 'Edit / Export Laporan',
            ],
'Laporan Bulanan (Monthly Report)' => [
                 'view-monthly-110'                => 'Report 110.1 & 110 Matra',
                 'view-monthly-112'                => 'Report 112.1',
                 'view-monthly-210'                => 'Report 210 PNS',
                 'view-monthly-212'                => 'Report 212',
                 'view-monthly-rekap'              => 'Report Rekap',
                 'view-monthly-rekap-pangkat-matra'=> 'Rekap Pangkat Matra',
             ],
            'Rekapitulasi' => [
                'view-rekap-rutin-pmpp' => 'Rekap Rutin PMPP',
                'view-rekap-rutin-pmpp-pangkat' => 'Rekap Rutin PMPP (Pangkat)',
                'view-rekap-personel-per-satker' => 'Rekap Personel per Satker',
                'view-rekap-personel-per-satker-pangkat' => 'Rekap Personel per Satker (Pangkat)',
                'view-rekap-personel-per-matra' => 'Rekap Personel per Matra',
                'view-rekap-personel-per-matra-pangkat' => 'Rekap Personel per Matra (Pangkat)',
            ],
            'Admin' => [
                'manage-users'            => 'Menu Users',
                'manage-role-permission'  => 'Menu Roles & Permissions',
                'manage-role-menu'        => 'Menu Role Menu',
            ],
        ];
    }

    public function render()
    {
        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();
        $allPermissions = Permission::orderBy('name')->get()->keyBy('name');
        $selectedRole = $this->selectedRoleId
            ? Role::withCount('users')->find($this->selectedRoleId)
            : null;

        $groupedMenus = [];
        $mappedNames = [];

        foreach ($this->getPermissionGroups() as $groupName => $items) {
            $groupItems = [];
            foreach ($items as $permName => $label) {
                if ($allPermissions->has($permName)) {
                    $perm = $allPermissions->get($permName);
                    $groupItems[] = [
                        'id'    => $perm->id,
                        'name'  => $perm->name,
                        'label' => $label,
                    ];
                    $mappedNames[] = $permName;
                }
            }
            if (!empty($groupItems)) {
                $groupedMenus[$groupName] = $groupItems;
            }
        }

        // Include any unmapped/legacy permissions (e.g. manage-master, view-reports, or custom)
        $otherItems = [];
        foreach ($allPermissions as $permName => $perm) {
            if (!in_array($permName, $mappedNames, true)) {
                $otherItems[] = [
                    'id'    => $perm->id,
                    'name'  => $perm->name,
                    'label' => $perm->name . ' (Legacy / Lainnya)',
                ];
            }
        }
        if (!empty($otherItems)) {
            $groupedMenus['Lainnya / Legacy'] = $otherItems;
        }

        return view('livewire.role-menu', [
            'roles'        => $roles,
            'selectedRole' => $selectedRole,
            'groupedMenus' => $groupedMenus,
            'totalPerms'   => $allPermissions->count(),
        ]);
    }
}
