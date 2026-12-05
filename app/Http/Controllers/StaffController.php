<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use App\Models\Role;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function branchesQuery()
    {
        $query = Branch::where('company_id', $this->companyId())
            ->where('is_active', true);

        if (auth()->user()->branch_id) {
            $query->where('id', auth()->user()->branch_id);
        }

        return $query;
    }

    private function rolesQuery()
    {
        return Role::where('company_id', $this->companyId())
            ->where('is_active', true)
            ->where('role_code', '!=', 'SUPER_ADMIN')
            ->orderBy('role_name');
    }

    private function staffQuery()
    {
        $query = User::where('company_id', $this->companyId());

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    private function authorizeStaff(User $staff): void
    {
        abort_unless(
            (int) $staff->company_id === $this->companyId(),
            403
        );

        if (auth()->user()->branch_id) {
            abort_unless(
                (int) $staff->branch_id ===
                (int) auth()->user()->branch_id,
                403
            );
        }
    }

    public function index(Request $request)
    {
        $branches = $this->branchesQuery()
            ->orderBy('branch_name')
            ->get();

        $staff = $this->staffQuery()
            ->with(['company', 'branch', 'roles'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->branch_id, function ($query, $branchId) use ($branches) {
                abort_unless(
                    $branches->contains('id', (int) $branchId),
                    403
                );

                $query->where('branch_id', $branchId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staff', 'branches'));
    }

    public function create()
    {

        abort_unless(
    auth()->user()->hasPermission('USER_MANAGEMENT_ASSIGN_ROLES'),
    403,
    'You do not have permission to assign roles.'
);
        $companies = Company::where('id', $this->companyId())
            ->where('is_active', true)
            ->get();

        $branches = $this->branchesQuery()
            ->orderBy('branch_name')
            ->get();

        $roles = $this->rolesQuery()->get();

        return view('staff.create', compact(
            'companies',
            'branches',
            'roles'
        ));
    }

    public function store(Request $request)
    {

    abort_unless(
    auth()->user()->hasPermission('USER_MANAGEMENT_ASSIGN_ROLES'),
    403,
    'You do not have permission to assign roles.'
);
        $companyId = $this->companyId();

        $validated = $request->validate([
            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('company_id', $companyId)
                    ->where('is_active', true),
            ],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')
                    ->where('company_id', $companyId)
                    ->where('is_active', true)
                    ->where('role_code', '!=', 'SUPER_ADMIN'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        abort_unless(
            $this->branchesQuery()
                ->where('id', $validated['branch_id'])
                ->exists(),
            403
        );

        DB::transaction(function () use ($validated, $companyId) {
            $user = User::create([
                'company_id' => $companyId,
                'branch_id' => $validated['branch_id'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'is_active' => true,
            ]);

            $user->roles()->sync([
                $validated['role_id'] => [
                    'branch_id' => $validated['branch_id'],
                    'assigned_by' => auth()->id(),
                ],
            ]);
        });

        return redirect()
            ->route('staff.index')
            ->with('success', 'User created and role assigned successfully.');
    }

    public function edit(User $staff)
    {
        $this->authorizeStaff($staff);

        $companies = Company::where('id', $this->companyId())
            ->where('is_active', true)
            ->get();

        $branches = $this->branchesQuery()
            ->orderBy('branch_name')
            ->get();

        $roles = $this->rolesQuery()->get();

        $staff->load('roles');

        $isSuperAdmin = $staff->roles()
            ->where('role_code', 'SUPER_ADMIN')
            ->exists();

        $selectedRoleId = $isSuperAdmin
            ? null
            : $staff->roles->first()?->id;

        return view('staff.edit', compact(
            'staff',
            'companies',
            'branches',
            'roles',
            'isSuperAdmin',
            'selectedRoleId'
        ));
    }

    public function update(Request $request, User $staff)
    {
        $this->authorizeStaff($staff);

        $isSuperAdmin = $staff->roles()
            ->where('role_code', 'SUPER_ADMIN')
            ->exists();

        $rules = [
            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('company_id', $this->companyId())
                    ->where('is_active', true),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if (!$isSuperAdmin) {
            $rules['role_id'] = [
                'required',
                Rule::exists('roles', 'id')
                    ->where('company_id', $this->companyId())
                    ->where('is_active', true)
                    ->where('role_code', '!=', 'SUPER_ADMIN'),
            ];
        }

        $validated = $request->validate($rules);

        abort_unless(
            $this->branchesQuery()
                ->where('id', $validated['branch_id'])
                ->exists(),
            403
        );

        DB::transaction(function () use (
            $validated,
            $staff,
            $isSuperAdmin
        ) {
            $updateData = [
                'company_id' => $this->companyId(),
                'branch_id' => $validated['branch_id'],
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $updateData['password'] = $validated['password'];
            }

            $staff->update($updateData);

            if (!$isSuperAdmin) {
                $staff->roles()->sync([
                    $validated['role_id'] => [
                        'branch_id' => $validated['branch_id'],
                        'assigned_by' => auth()->id(),
                    ],
                ]);
            }
        });

        return redirect()
            ->route('staff.index')
            ->with('success', 'User details and role updated successfully.');
    }

    // Existing Deactivate function - unchanged.
    public function destroy(User $staff)
    {
        $this->authorizeStaff($staff);

        if (auth()->id() === $staff->id) {
            return back()->with(
                'error',
                'You cannot deactivate your own account.'
            );
        }

        $staff->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member deactivated successfully.');
    }

    // Permanently delete multiple selected users safely.
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => ['required', 'array', 'min:1', 'max:100'],
            'user_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ], [
            'user_ids.required' => 'Please select at least one user.',
            'user_ids.min' => 'Please select at least one user.',
        ]);

        $userIds = array_map('intval', $validated['user_ids']);

        // Only users belonging to the current company/branch are allowed.
        $selectedUsers = $this->staffQuery()
            ->whereIn('id', $userIds)
            ->with('roles')
            ->lockForUpdate()
            ->get();

        if ($selectedUsers->count() !== count($userIds)) {
            return back()->with(
                'error',
                'Some selected users are not available for deletion.'
            );
        }

        // Never allow deletion of the logged-in account or Super Admin.
        foreach ($selectedUsers as $user) {
            if ((int) $user->id === (int) auth()->id()) {
                return back()->with(
                    'error',
                    'You cannot delete your own account.'
                );
            }

            if ($user->roles->contains('role_code', 'SUPER_ADMIN')) {
                return back()->with(
                    'error',
                    'Super Admin accounts cannot be deleted.'
                );
            }
        }

        DB::transaction(function () use ($selectedUsers) {
            foreach ($selectedUsers as $user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('staff.index')
            ->with(
                'success',
                $selectedUsers->count() . ' user(s) permanently deleted successfully.'
            );
    }
}
