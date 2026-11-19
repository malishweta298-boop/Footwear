<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            ->with(['company', 'branch'])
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
        $companies = \App\Models\Company::where(
            'id',
            $this->companyId()
        )->where('is_active', true)->get();

        $branches = $this->branchesQuery()
            ->orderBy('branch_name')
            ->get();

        return view('staff.create', compact('companies', 'branches'));
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $validated = $request->validate([
            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('company_id', $companyId)
                    ->where('is_active', true),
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

        User::create([
            'company_id' => $companyId,
            'branch_id' => $validated['branch_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    public function edit(User $staff)
    {
        $this->authorizeStaff($staff);

        $companies = \App\Models\Company::where(
            'id',
            $this->companyId()
        )->where('is_active', true)->get();

        $branches = $this->branchesQuery()
            ->orderBy('branch_name')
            ->get();

        return view('staff.edit', compact('staff', 'companies', 'branches'));
    }

    public function update(Request $request, User $staff)
    {
        $this->authorizeStaff($staff);

        $validated = $request->validate([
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
        ]);

        abort_unless(
            $this->branchesQuery()
                ->where('id', $validated['branch_id'])
                ->exists(),
            403
        );

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $staff->update([
            ...$validated,
            'company_id' => $this->companyId(),
        ]);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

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
}
