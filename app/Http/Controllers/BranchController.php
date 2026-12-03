<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    private function branchesQuery()
    {
        $query = Branch::where(
            'company_id',
            auth()->user()->company_id
        );

        if (auth()->user()->branch_id) {
            $query->where('id', auth()->user()->branch_id);
        }

        return $query;
    }

    private function authorizeBranch(Branch $branch): void
    {
        abort_unless(
            (int) $branch->company_id ===
            (int) auth()->user()->company_id,
            403
        );

        if (auth()->user()->branch_id) {
            abort_unless(
                (int) $branch->id ===
                (int) auth()->user()->branch_id,
                403
            );
        }
    }

    private function authorizeBranchManagement(): void
    {
        abort_unless(
            auth()->user()->branch_id === null,
            403
        );
    }

    public function index()
    {
        $branches = $this->branchesQuery()
            ->with(['company', 'manager'])
            ->latest()
            ->paginate(10);

        return view('branches.index', compact('branches'));
    }


public function create()
{
    $this->authorizeBranchManagement();

    $companies = Company::orderBy('name')->get();

    $users = User::where('company_id', auth()->user()->company_id)
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('branches.create', compact('users', 'companies'));
}


    public function store(Request $request)
    {
        $this->authorizeBranchManagement();

        $companyId = auth()->user()->company_id;

        $validated = $request->validate([
            'manager_user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('company_id', $companyId)
                        ->where('is_active', true)
                ),
            ],
            'branch_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches')->where(
                    fn ($query) => $query->where('company_id', $companyId)
                ),
            ],
            'branch_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'opening_date' => ['nullable', 'date'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'gst_number' => ['nullable', 'string', 'max:30'],
            'is_main_branch' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $companyId) {
            if (!empty($validated['is_main_branch'])) {
                $this->branchesQuery()->update([
                    'is_main_branch' => false,
                ]);
            }

            Branch::create([
                ...$validated,
                'company_id' => $companyId,
                'manager_user_id' => $validated['manager_user_id'] ?? null,
                'is_main_branch' => $validated['is_main_branch'] ?? false,
                'is_active' => $validated['is_active'] ?? true,
                'opening_date' => $validated['opening_date'] ?? null,
            ]);
        });

        return redirect()->route('branches.index')
            ->with('success', 'Branch created successfully.');
    }

    public function show(Branch $branch)
    {
        $this->authorizeBranch($branch);

        $branch->load('company', 'users', 'manager');

        return view('branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        $this->authorizeBranchManagement();
        $this->authorizeBranch($branch);

        $users = User::where('company_id', auth()->user()->company_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('branches.edit', compact('branch', 'users'));
    }

    public function update(Request $request, Branch $branch)
    {
        $this->authorizeBranchManagement();
        $this->authorizeBranch($branch);

        $companyId = auth()->user()->company_id;

        $validated = $request->validate([
            'manager_user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('company_id', $companyId)
                        ->where('is_active', true)
                ),
            ],
            'branch_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches')
                    ->where(fn ($query) => $query->where('company_id', $companyId))
                    ->ignore($branch->id),
            ],
            'branch_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'gst_number' => ['nullable', 'string', 'max:30'],
            'opening_date' => ['nullable', 'date'],
            'is_main_branch' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $branch) {
            if (!empty($validated['is_main_branch'])) {
                $this->branchesQuery()
                    ->where('id', '!=', $branch->id)
                    ->update(['is_main_branch' => false]);
            }

            $branch->update([
                ...$validated,
                'manager_user_id' => $validated['manager_user_id'] ?? null,
                'is_main_branch' => $validated['is_main_branch'] ?? false,
                'is_active' => $validated['is_active'] ?? true,
            ]);
        });

        return redirect()->route('branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $this->authorizeBranchManagement();
        $this->authorizeBranch($branch);

        $branch->delete();

        return redirect()->route('branches.index')
            ->with('success', 'Branch deleted successfully.');
    }

    public function toggleStatus(Branch $branch)
    {
        $this->authorizeBranchManagement();
        $this->authorizeBranch($branch);

        $branch->update([
            'is_active' => !$branch->is_active,
        ]);

        return redirect()->route('branches.index')
            ->with('success', 'Branch status updated successfully.');
    }
}
