<?php

namespace App\Http\Controllers;

use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaxConfigurationController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $query = TaxRate::where('company_id', $companyId);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('tax_name', 'like', "%{$search}%")
                    ->orWhere('tax_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $taxRates = $query->latest()->paginate(15)->withQueryString();

        return view('gst.tax-configuration.index', compact('taxRates'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $validated = $request->validate([
            'tax_name' => ['required', 'string', 'max:100'],
            'tax_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tax_rates', 'tax_code')
                    ->where('company_id', $companyId),
            ],
            'tax_type' => ['required', Rule::in(['GST', 'OTHER'])],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'cgst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sgst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'igst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        TaxRate::create([
            ...$validated,
            'company_id' => $companyId,
            'cgst_percentage' => $validated['cgst_percentage'] ?? 0,
            'sgst_percentage' => $validated['sgst_percentage'] ?? 0,
            'igst_percentage' => $validated['igst_percentage'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Tax rate added successfully.');
    }

    public function update(Request $request, TaxRate $taxRate)
    {
        $companyId = Auth::user()->company_id;

        abort_unless($taxRate->company_id == $companyId, 404);

        $validated = $request->validate([
            'tax_name' => ['required', 'string', 'max:100'],
            'tax_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tax_rates', 'tax_code')
                    ->where('company_id', $companyId)
                    ->ignore($taxRate->id),
            ],
            'tax_type' => ['required', Rule::in(['GST', 'OTHER'])],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'cgst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sgst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'igst_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $taxRate->update([
            ...$validated,
            'cgst_percentage' => $validated['cgst_percentage'] ?? 0,
            'sgst_percentage' => $validated['sgst_percentage'] ?? 0,
            'igst_percentage' => $validated['igst_percentage'] ?? 0,
        ]);

        return back()->with('success', 'Tax rate updated successfully.');
    }

    public function toggleStatus(TaxRate $taxRate)
    {
        abort_unless(
            $taxRate->company_id == Auth::user()->company_id,
            404
        );

        $taxRate->update([
            'is_active' => !$taxRate->is_active,
        ]);

        return back()->with('success', 'Tax rate status updated successfully.');
    }
}