<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function rolesQuery()
    {
        return Role::where('company_id', $this->companyId());
    }

    private function authorizeRole(Role $role): void
    {
        abort_unless(
            (int) $role->company_id === $this->companyId(),
            403
        );
    }

    public function index()
    {
        $roles = $this->rolesQuery()
            ->withCount(['users', 'permissions'])
            ->orderBy('role_name')
            ->paginate(10);

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('module_name')
            ->orderBy('permission_name')
            ->get()
            ->groupBy('module_name');

        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => ['required', 'string', 'max:255'],
            'role_code' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Z0-9_]+$/',
                Rule::unique('roles', 'role_code')
                    ->where('company_id', $this->companyId()),
            ],
            'description' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);

        $role = Role::create([
            'company_id' => $this->companyId(),
            'role_name' => $validated['role_name'],
            'role_code' => $validated['role_code'],
            'description' => $validated['description'] ?? null,
            'is_system_role' => false,
            'is_active' => true,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $this->authorizeRole($role);

        $permissions = Permission::orderBy('module_name')
            ->orderBy('permission_name')
            ->get()
            ->groupBy('module_name');

        $role->load('permissions');

        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $this->authorizeRole($role);

        $validated = $request->validate([
            'role_name' => ['required', 'string', 'max:255'],
            'role_code' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Z0-9_]+$/',
                Rule::unique('roles', 'role_code')
                    ->where('company_id', $this->companyId())
                    ->ignore($role->id),
            ],
            'description' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);

        $role->update([
            'role_name' => $validated['role_name'],
            'role_code' => $validated['role_code'],
            'description' => $validated['description'] ?? null,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        $this->authorizeRole($role);

        if ($role->is_system_role) {
            return back()->with('error', 'Default system roles cannot be deleted.');
        }

        if ($role->users()->exists()) {
            return back()->with('error', 'This role is assigned to users and cannot be deleted.');
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
