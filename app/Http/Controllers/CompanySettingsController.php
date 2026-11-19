<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanySettingsController extends Controller
{
    public function edit()
    {
        $company = Company::first();

        return view('settings.company', compact('company'));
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
        ]);

        DB::transaction(function () use ($validated) {
            $company = Company::first();

            if ($company) {
                $company->update($validated);
            } else {
                Company::create($validated + ['is_active' => true]);
            }
        });

        return redirect()
            ->route('settings.company.edit')
            ->with('success', 'Company profile saved successfully.');
    }
}
