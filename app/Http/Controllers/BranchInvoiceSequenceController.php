<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\InvoiceSequence;
use Illuminate\Http\Request;

class BranchInvoiceSequenceController extends Controller
{
    private function authorizeBranch(Branch $branch): void
    {
        $user = auth()->user();

        abort_unless(
            (int) $branch->company_id === (int) $user->company_id,
            403
        );

        if ($user->branch_id) {
            abort_unless(
                (int) $branch->id === (int) $user->branch_id,
                403
            );
        }
    }

    private function authorizeSequence(
        Branch $branch,
        InvoiceSequence $invoiceSequence
    ): void {
        $this->authorizeBranch($branch);

        abort_unless(
            (int) $invoiceSequence->branch_id === (int) $branch->id &&
            (int) $invoiceSequence->company_id === (int) $branch->company_id,
            404
        );
    }

    public function index(Branch $branch)
    {
        $this->authorizeBranch($branch);

        $invoiceSequences = $branch->invoiceSequences()
            ->latest()
            ->paginate(10);

        return view('branches.invoice-sequences.index', compact(
            'branch',
            'invoiceSequences'
        ));
    }

    public function edit(Branch $branch, InvoiceSequence $invoiceSequence)
    {
        $this->authorizeSequence($branch, $invoiceSequence);

        return view('branches.invoice-sequences.edit', compact(
            'branch',
            'invoiceSequence'
        ));
    }

    public function store(Request $request, Branch $branch)
    {
        $this->authorizeBranch($branch);

        $validated = $request->validate([
            'document_type' => ['required', 'string', 'max:100'],
            'prefix' => ['required', 'string', 'max:50'],
            'financial_year' => ['required', 'string', 'max:20'],
            'number_padding' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $exists = $branch->invoiceSequences()
            ->where('document_type', $validated['document_type'])
            ->where('financial_year', $validated['financial_year'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'document_type' => 'An invoice series already exists for this document type and financial year.',
                ]);
        }

        $branch->invoiceSequences()->create([
            'company_id' => $branch->company_id,
            'document_type' => $validated['document_type'],
            'prefix' => $validated['prefix'],
            'financial_year' => $validated['financial_year'],
            'last_number' => 0,
            'number_padding' => $validated['number_padding'],
        ]);

        return back()->with('success', 'Invoice series created successfully.');
    }

    public function update(
        Request $request,
        Branch $branch,
        InvoiceSequence $invoiceSequence
    ) {
        $this->authorizeSequence($branch, $invoiceSequence);

        $validated = $request->validate([
            'document_type' => ['required', 'string', 'max:100'],
            'prefix' => ['required', 'string', 'max:50'],
            'financial_year' => ['required', 'string', 'max:20'],
            'number_padding' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $duplicate = $branch->invoiceSequences()
            ->where('document_type', $validated['document_type'])
            ->where('financial_year', $validated['financial_year'])
            ->where('id', '!=', $invoiceSequence->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'document_type' => 'An invoice series already exists for this document type and financial year.',
                ]);
        }

        $invoiceSequence->update($validated);

        return redirect()
            ->route('branches.invoice-sequences.index', $branch->id)
            ->with('success', 'Invoice series updated successfully.');
    }

    public function destroy(
        Branch $branch,
        InvoiceSequence $invoiceSequence
    ) {
        $this->authorizeSequence($branch, $invoiceSequence);

        $invoiceSequence->delete();

        return back()->with('success', 'Invoice series deleted successfully.');
    }
}
