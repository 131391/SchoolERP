<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionManager extends Component
{
    public $roles;
    public $permissions;
    public $rolePermissions = [];

    public function mount()
    {
        $this->roles = Role::whereNotIn('name', ['superadmin', 'admin'])->get();
        $this->permissions = Permission::all();

        foreach ($this->roles as $role) {
            $this->rolePermissions[$role->id] = $role->permissions->pluck('id', 'id')->toArray();
        }
    }

    public function togglePermission($roleId, $permissionId)
    {
        $role = Role::findById($roleId);
        $permission = Permission::findById($permissionId);

        if (isset($this->rolePermissions[$roleId][$permissionId]) && $this->rolePermissions[$roleId][$permissionId]) {
            $role->givePermissionTo($permission);
        } else {
            $role->revokePermissionTo($permission);
            unset($this->rolePermissions[$roleId][$permissionId]);
        }
        
        session()->flash('success', 'Permissions updated automatically.');
    }

    public function render()
    {
        return view('livewire.admin.permission-manager');
    }
}
