<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid login details or your account is inactive.',
            ]);
        }

        $request->session()->regenerate();

        // Clear previous 2FA verification.
        $request->session()->forget('two_factor_verified');

        app(ActivityLogger::class)->log(
            'Authentication',
            'Login Initiated',
            'Password accepted. Security verification is pending.'
        );

        $user = Auth::user();

        // If 2FA is already enabled, ask for authenticator verification.
        if ($user->two_factor_confirmed_at) {
            return redirect()->route('two-factor.challenge');
        }

        // If 2FA is not enabled, open Security Settings first.
        return redirect()->route('settings.security');
    }

    public function logout(Request $request)
    {
        app(ActivityLogger::class)->log(
            'Authentication',
            'Logout',
            'User logged out successfully.'
        );

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have logged out successfully.');
    }
}
