<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanySettingsController extends Controller
{
    public function edit()
    {
        $company = Company::find(auth()->user()->company_id);

        $taxPricingPolicy = DB::table('company_settings')
            ->where('company_id', auth()->user()->company_id)
            ->where('setting_group', 'pos')
            ->where('setting_key', 'tax_pricing_policy')
            ->value('setting_value') ?? 'exclusive';

        return view('settings.company', compact('company', 'taxPricingPolicy'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_code' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'gst_number' => 'nullable|string|max:20',
            'pan_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'tax_pricing_policy' => 'required|in:inclusive,exclusive',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_logo' => 'nullable|boolean',
        ]);

        $companyId = auth()->user()->company_id;
        $company = Company::findOrFail($companyId);

        $oldLogo = $company->logo;
        $newLogo = $oldLogo;

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store('company-logos', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $newLogo = null;
        }

        $companyData = collect($validated)
            ->except(['tax_pricing_policy', 'logo', 'remove_logo'])
            ->all();

        $companyData['logo'] = $newLogo;

        $company->update($companyData);

        DB::table('company_settings')->updateOrInsert(
            [
                'company_id' => $companyId,
                'setting_group' => 'pos',
                'setting_key' => 'tax_pricing_policy',
            ],
            [
                'setting_value' => $validated['tax_pricing_policy'],
                'value_type' => 'string',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        if ($oldLogo && $oldLogo !== $newLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('settings.company.edit')
            ->with('success', 'Company profile, logo and POS tax settings saved successfully.');
    }
}
