<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view role-management')->only(['index']);
        $this->middleware('permission:create role-management')->only(['create','store']);
        $this->middleware('permission:update role-management')->only(['edit','update']);
        $this->middleware('permission:delete role-management')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $roles = Role::query()->withCount('permissions')->orderBy('name')->paginate(10)->withQueryString();
        return Inertia::render('Management/Role/Index', [
            'roles' => $roles,
        ]);
    }

    public function create()
    {
        $permissions = Permission::where('guard_name','web')->orderBy('name')->get();
        return Inertia::render('Management/Role/Form', [
            'mode' => 'create',
            'role' => null,
            'permissions' => $permissions,
            'selected' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success','Role created');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::where('guard_name','web')->orderBy('name')->get();
        $selected = $role->permissions()->pluck('name');
        return Inertia::render('Management/Role/Form', [
            'mode' => 'edit',
            'role' => $role,
            'permissions' => $permissions,
            'selected' => $selected,
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,'.$role->id,
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success','Role updated');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success','Role deleted');
    }
}
