<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Permission;

trait HasRoles
{
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Check if user has the given role(s).
     * Also checks the legacy `role` column as a fallback.
     */
    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        // Multi-role pivot table
        if ($this->roles()->whereIn('name', $roles)->exists()) {
            return true;
        }

        // Legacy single `role` column fallback
        return in_array($this->role, $roles);
    }

    /**
     * Check if user has the given permission (supports pipe-separated OR list, e.g. 'a|b').
     * Permissions come from direct assignment or via roles.
     */
    public function canPermission(string $permission): bool
    {
        $names = array_values(array_filter(array_map('trim', explode('|', $permission))));
        if (empty($names)) {
            return false;
        }

        if ($this->permissions()->whereIn('name', $names)->exists()) {
            return true;
        }

        $roleIds = $this->roles()->pluck('roles.id');
        if ($roleIds->isEmpty()) {
            return false;
        }

        return Permission::whereIn('name', $names)
            ->whereHas('roles', fn($q) => $q->whereIn('roles.id', $roleIds))
            ->exists();
    }

    /**
     * Alias so `$user->can('manage-users')` works without clashing
     * with Laravel's Gate-based can() (which expects an Ability instance).
     */
    public function hasPermission(string $permission): bool
    {
        return $this->canPermission($permission);
    }

    public function assignRole(string|Role $role): void
    {
        $role = is_string($role) ? Role::firstOrCreate(['name' => $role], ['guard_name' => 'web']) : $role;

        if (!$this->roles()->where('roles.id', $role->id)->exists()) {
            $this->roles()->attach($role->id);
        }
    }

    public function removeRole(string|Role $role): void
    {
        $role = is_string($role) ? Role::where('name', $role)->first() : $role;

        if ($role) {
            $this->roles()->detach($role->id);
            // Bersihkan permission yang berasal dari role ini agar tidak
            // ada orphan permission_user yang tetap berlaku setelah role dihapus.
            $orphanPerms = Permission::whereHas('roles', fn($q) => $q->where('roles.name', $role->name))
                ->whereNotHas('users', fn($q) => $q->where('users.id', $this->id))
                ->pluck('id');
            $this->permissions()->detach($orphanPerms->all());
        }
    }

    /**
     * All permission names the user effectively has (direct + via roles).
     */
    public function allPermissions(): \Illuminate\Support\Collection
    {
        $direct = $this->permissions()->pluck('name');

        $viaRoles = Permission::whereHas('roles', fn($q) => $q->whereIn(
            'roles.id',
            $this->roles()->pluck('roles.id')
        ))->pluck('name');

        return $direct->merge($viaRoles)->unique()->values();
    }
}
