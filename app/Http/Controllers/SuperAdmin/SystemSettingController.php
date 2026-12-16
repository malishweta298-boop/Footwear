<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $settings = PlatformSetting::pluck(
            'setting_value',
            'setting_key'
        );

        return view('super-admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'platform_name' => 'required|string|max:255',
            'support_email' => 'nullable|email|max:255',
            'support_phone' => 'nullable|string|max:20',
            'default_currency' => 'required|string|max:10',
            'date_format' => 'required|string|max:30',
            'platform_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Save text settings
        $textSettings = [
            'platform_name',
            'support_email',
            'support_phone',
            'default_currency',
            'date_format',
        ];

        foreach ($textSettings as $key) {
            PlatformSetting::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $validated[$key] ?? null,
                    'setting_type' => 'text',
                    'setting_group' => 'general',
                ]
            );
        }

        // Save platform logo
        if ($request->hasFile('platform_logo')) {
            $logoPath = $request->file('platform_logo')
                ->store('platform', 'public');

            PlatformSetting::updateOrCreate(
                ['setting_key' => 'platform_logo'],
                [
                    'setting_value' => $logoPath,
                    'setting_type' => 'image',
                    'setting_group' => 'branding',
                ]
            );
        }

        return redirect()
            ->route('super-admin.settings.index')
            ->with('success', 'Platform settings updated successfully!');
    }
}
