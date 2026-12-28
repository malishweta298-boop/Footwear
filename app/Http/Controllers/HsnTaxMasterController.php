<?php

namespace App\Http\Controllers;

use App\Models\HsnCode;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class HsnTaxMasterController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $query = HsnCode::where('company_id', $companyId)
            ->with('taxRate');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('hsn_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $hsnCodes = $query->latest()->paginate(15)->withQueryString();

        $taxRates = TaxRate::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('tax_percentage')
            ->get();

        return view('gst.hsn.index', compact('hsnCodes', 'taxRates'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $validated = $request->validate([
            'hsn_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('hsn_codes', 'hsn_code')
                    ->where('company_id', $companyId),
            ],
            'description' => ['required', 'string', 'max:255'],
            'tax_rate_id' => [
                'nullable',
                Rule::exists('tax_rates', 'id')
                    ->where('company_id', $companyId),
            ],
        ]);

        HsnCode::create([
            ...$validated,
            'company_id' => $companyId,
            'is_active' => true,
        ]);

        return redirect()->route('gst.hsn.index')
            ->with('success', 'HSN code added successfully.');
    }

    public function update(Request $request, HsnCode $hsnCode)
    {
        $companyId = Auth::user()->company_id;

        abort_unless($hsnCode->company_id === $companyId, 404);

        $validated = $request->validate([
            'hsn_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('hsn_codes', 'hsn_code')
                    ->where('company_id', $companyId)
                    ->ignore($hsnCode->id),
            ],
            'description' => ['required', 'string', 'max:255'],
            'tax_rate_id' => [
                'nullable',
                Rule::exists('tax_rates', 'id')
                    ->where('company_id', $companyId),
            ],
        ]);

        $hsnCode->update($validated);

        return redirect()->route('gst.hsn.index')
            ->with('success', 'HSN code updated successfully.');
    }

    public function toggleStatus(HsnCode $hsnCode)
    {
        abort_unless(
            $hsnCode->company_id === Auth::user()->company_id,
            404
        );

        $hsnCode->update([
            'is_active' => !$hsnCode->is_active,
        ]);

        return back()->with('success', 'HSN status updated successfully.');
    }
}
