<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\ApprovalRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function expenseQuery()
    {
        $query = Expense::where('company_id', $this->companyId())
            ->with(['branch', 'category', 'bankAccount', 'creator', 'approver']);

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    private function formData(): array
    {
        $branches = Branch::where('company_id', $this->companyId());

        if (auth()->user()->branch_id) {
            $branches->whereKey(auth()->user()->branch_id);
        }

        return [
            'branches' => $branches->orderBy('branch_name')->get(),
            'categories' => ExpenseCategory::where('company_id', $this->companyId())
                ->where('is_active', true)
                ->orderBy('category_name')
                ->get(),
            'bankAccounts' => BankAccount::where('company_id', $this->companyId())
                ->where('is_active', true)
                ->orderBy('account_name')
                ->get(),
        ];
    }

    public function index(Request $request)
    {
        $query = $this->expenseQuery();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('expense_number', 'like', "%{$search}%")
                    ->orWhere('expense_title', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('expense_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('expense_date', '<=', $request->to_date);
        }

        $expenses = $query->latest('expense_date')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('expenses.index', [
            'expenses' => $expenses,
            ...$this->formData(),
        ]);
    }

    public function create()
    {
        return view('expenses.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
            'expense_category_id' => [
                'required',
                'integer',
                Rule::exists('expense_categories', 'id')->where(
                    fn ($q) => $q->where('company_id', $this->companyId())
                        ->where('is_active', true)
                ),
            ],
            'expense_date' => ['required', 'date'],
            'expense_title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,bank,upi,cheque,other'],
            'bank_account_id' => ['nullable', 'integer'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $branch = Branch::where('company_id', $this->companyId())
            ->whereKey(auth()->user()->branch_id ?: $validated['branch_id'])
            ->firstOrFail();

        $category = ExpenseCategory::where('company_id', $this->companyId())
            ->where('is_active', true)
            ->findOrFail($validated['expense_category_id']);

        $bankAccountId = null;

        if ($validated['payment_method'] === 'bank') {
            $bankAccount = BankAccount::where('company_id', $this->companyId())
                ->where('is_active', true)
                ->where(function ($q) use ($branch) {
                    $q->whereNull('branch_id')
                        ->orWhere('branch_id', $branch->id);
                })
                ->findOrFail($validated['bank_account_id'] ?? null);

            $bankAccountId = $bankAccount->id;
        }

        $amount = (float) $validated['amount'];
        $tax = (float) ($validated['tax_amount'] ?? 0);

        $expense = Expense::create([
            'company_id' => $this->companyId(),
            'branch_id' => $branch->id,
            'expense_category_id' => $category->id,
            'expense_number' => 'EXP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'expense_date' => $validated['expense_date'],
            'expense_title' => $validated['expense_title'],
            'description' => $validated['description'] ?? null,
            'amount' => $amount,
            'tax_amount' => $tax,
            'total_amount' => $amount + $tax,
            'payment_method' => $validated['payment_method'],
            'bank_account_id' => $bankAccountId,
            'reference_number' => $validated['reference_number'] ?? null,
            'attachment' => $request->file('attachment')
                ? $request->file('attachment')->store('expenses', 'public')
                : null,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        // Prevent duplicate approval requests for the same expense.
        $requestExists = ApprovalRequest::where('company_id', $expense->company_id)
            ->where('module_name', 'Expenses')
            ->where('request_data->expense_id', $expense->id)
            ->exists();

        if (!$requestExists) {
            ApprovalRequest::create([
                'company_id' => $expense->company_id,
                'branch_id' => $expense->branch_id,
                'requested_by' => auth()->id(),
                'module_name' => 'Expenses',
                'action_name' => 'Approve Expense: ' . $expense->expense_number,
                'reason' => 'Approval requested for expense: ' . $expense->expense_title,
                'request_data' => [
                    'expense_id' => $expense->id,
                    'expense_number' => $expense->expense_number,
                    'total_amount' => $expense->total_amount,
                ],
            ]);
        }

        return redirect()
            ->route('expenses.show', $expense)
            ->with('success', 'Expense created and approval request submitted successfully.');
    }

    public function show(Expense $expense)
    {
        $expense = $this->expenseQuery()->findOrFail($expense->id);

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $expense = $this->expenseQuery()->findOrFail($expense->id);

        if ($expense->status !== 'draft') {
            abort(422, 'Only draft expenses can be edited.');
        }

        return view('expenses.edit', [
            'expense' => $expense,
            ...$this->formData(),
        ]);
    }

    public function update(Request $request, Expense $expense)
    {
        $expense = $this->expenseQuery()->findOrFail($expense->id);

        if ($expense->status !== 'draft') {
            abort(422, 'Only draft expenses can be edited.');
        }

        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
            'expense_category_id' => [
                'required',
                'integer',
                Rule::exists('expense_categories', 'id')->where(
                    fn ($q) => $q->where('company_id', $this->companyId())
                ),
            ],
            'expense_date' => ['required', 'date'],
            'expense_title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,bank,upi,cheque,other'],
            'bank_account_id' => ['nullable', 'integer'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $branch = Branch::where('company_id', $this->companyId())
            ->whereKey(auth()->user()->branch_id ?: $validated['branch_id'])
            ->firstOrFail();

        $category = ExpenseCategory::where('company_id', $this->companyId())
            ->findOrFail($validated['expense_category_id']);

        $bankAccountId = null;

        if ($validated['payment_method'] === 'bank') {
            $bankAccount = BankAccount::where('company_id', $this->companyId())
                ->where('is_active', true)
                ->where(function ($q) use ($branch) {
                    $q->whereNull('branch_id')
                        ->orWhere('branch_id', $branch->id);
                })
                ->findOrFail($validated['bank_account_id'] ?? null);

            $bankAccountId = $bankAccount->id;
        }

        $amount = (float) $validated['amount'];
        $tax = (float) ($validated['tax_amount'] ?? 0);

        $data = [
            'branch_id' => $branch->id,
            'expense_category_id' => $category->id,
            'expense_date' => $validated['expense_date'],
            'expense_title' => $validated['expense_title'],
            'description' => $validated['description'] ?? null,
            'amount' => $amount,
            'tax_amount' => $tax,
            'total_amount' => $amount + $tax,
            'payment_method' => $validated['payment_method'],
            'bank_account_id' => $bankAccountId,
            'reference_number' => $validated['reference_number'] ?? null,
        ];

        if ($request->hasFile('attachment')) {
            if ($expense->attachment) {
                Storage::disk('public')->delete($expense->attachment);
            }

            $data['attachment'] = $request->file('attachment')
                ->store('expenses', 'public');
        }

        $expense->update($data);

        return redirect()
            ->route('expenses.show', $expense)
            ->with('success', 'Expense updated successfully.');
    }

    
public function approve(Expense $expense)
{
    $expense = $this->expenseQuery()->findOrFail($expense->id);

    if ($expense->status !== 'draft') {
        abort(422, 'Only draft expenses can be approved.');
    }

    DB::transaction(function () use ($expense) {

        $lockedExpense = Expense::where('company_id', $this->companyId())
            ->whereKey($expense->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($lockedExpense->status !== 'draft') {
            abort(422, 'This expense has already been processed.');
        }

        // Deduct only bank-paid expenses.
        if ($lockedExpense->payment_method === 'bank') {

            $bankAccount = BankAccount::where('company_id', $this->companyId())
                ->whereKey($lockedExpense->bank_account_id)
                ->lockForUpdate()
                ->first();

            if (!$bankAccount) {
                abort(422, 'Selected bank account not found.');
            }

            if ((float) $bankAccount->current_balance <
                (float) $lockedExpense->total_amount) {
                abort(422, 'Insufficient bank balance.');
            }

            $bankAccount->decrement(
                'current_balance',
                $lockedExpense->total_amount
            );
        }

        $lockedExpense->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    });

    return redirect()
        ->route('expenses.show', $expense)
        ->with('success', 'Expense approved successfully.');
}

    public function cancel(Expense $expense)
    {
        $expense = $this->expenseQuery()->findOrFail($expense->id);

        if (! in_array($expense->status, ['draft', 'approved'], true)) {
            abort(422, 'This expense cannot be cancelled.');
        }

        $expense->update(['status' => 'cancelled']);

        return redirect()
            ->route('expenses.show', $expense)
            ->with('success', 'Expense cancelled successfully.');
    }

    public function destroy(Expense $expense)
    {
        $expense = $this->expenseQuery()->findOrFail($expense->id);

        if ($expense->status !== 'draft') {
            abort(422, 'Only draft expenses can be deleted.');
        }

        if ($expense->attachment) {
            Storage::disk('public')->delete($expense->attachment);
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Draft expense deleted successfully.');
    }
}
