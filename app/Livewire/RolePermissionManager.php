<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionManager extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Roles & Permissions',
    ])]

    public $selectedRoleId = null;
    public $selectedRolePerms = [];
    public $newRoleName = '';
    public $newPermissionName = '';

    public function mount()
    {
        $roleId = request()->query('roleId');
        $this->selectedRoleId = $roleId ? (int) $roleId : (int) (Role::first()?->id ?? 0);
        $this->loadRolePerms();
    }

    public function loadRolePerms()
    {
        if (!$this->selectedRoleId) {
            $this->selectedRolePerms = [];
            return;
        }
        $this->selectedRolePerms = Role::find($this->selectedRoleId)?->permissions->pluck('id')->map(fn($id) => (int) $id)->values()->all() ?? [];
    }

    /**
     * Normalize selectedRolePerms to integer IDs.
     * Livewire wire:model sends checkbox values as strings; sync() needs integers.
     */
    public function setselectedRolePerms($value)
    {
        $this->selectedRolePerms = array_map('intval', array_filter((array) $value));
    }

    public function togglePermission($permId)
    {
        $permId = (int) $permId;
        $this->selectedRolePerms = array_map('intval', $this->selectedRolePerms);

        if (in_array($permId, $this->selectedRolePerms)) {
            $this->selectedRolePerms = array_values(array_diff($this->selectedRolePerms, [$permId]));
        } else {
            $this->selectedRolePerms[] = $permId;
            sort($this->selectedRolePerms);
        }
    }

    public function selectRole($id)
    {
        $id = (int) $id;
        if ($id === (int) $this->selectedRoleId) return;
        $this->selectedRoleId = $id;
        $this->loadRolePerms();
    }

    public function saveRolePerms()
    {
        if (!$this->selectedRoleId) return;
        $role = Role::findOrFail($this->selectedRoleId);
        $role->permissions()->sync(array_map('intval', $this->selectedRolePerms));
        session()->flash('success', "Izin untuk role \"{$role->name}\" berhasil disimpan.");
    }

    public function createRole()
    {
        $this->validate([
            'newRoleName' => ['required', 'string', 'max:50', 'unique:roles,name'],
        ], [
            'newRoleName.required' => 'Nama role wajib diisi.',
            'newRoleName.unique'   => 'Role sudah ada.',
        ]);

        $name = $this->newRoleName;
        $role = Role::create(['name' => $name, 'guard_name' => 'web']);
        session()->flash('success', "Role \"$name\" berhasil dibuat.");
        $this->newRoleName = '';
        $this->selectedRoleId = (int) $role->id;
        $this->selectedRolePerms = [];
    }

    public function createPermission()
    {
        $this->validate([
            'newPermissionName' => ['required', 'string', 'max:50', 'unique:permissions,name'],
        ], [
            'newPermissionName.required' => 'Nama izin wajib diisi.',
            'newPermissionName.unique'   => 'Izin sudah ada.',
        ]);

        $name = $this->newPermissionName;
        Permission::create(['name' => $name, 'guard_name' => 'web']);
        session()->flash('success', "Izin \"$name\" berhasil dibuat.");
        $this->newPermissionName = '';
    }

    public function render()
    {
        $allRoles       = Role::withCount(['users', 'permissions'])->orderBy('name')->get();
        $allPermissions = Permission::withCount('roles')->orderBy('name')->get();
        $selectedRole   = $this->selectedRoleId
            ? Role::withCount('users')->find($this->selectedRoleId)
            : null;

        $selectedRoleId     = $this->selectedRoleId;
        $selectedRolePerms  = $this->selectedRolePerms;

        return view('livewire.roles-permissions', compact(
            'allRoles',
            'allPermissions',
            'selectedRole',
            'selectedRoleId',
            'selectedRolePerms'
        ));
    }
}
