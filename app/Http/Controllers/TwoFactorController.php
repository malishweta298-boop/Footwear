<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorController extends Controller
{
    /**
     * Open Security Settings and generate QR code.
     */
    public function showSecuritySettings(Request $request)
    {
        $user = $request->user();

        if ($user->two_factor_confirmed_at) {
            return redirect()->route('dashboard');
        }

        $google2fa = new Google2FA();

        if (!$user->two_factor_secret) {
            $user->two_factor_secret = $google2fa->generateSecretKey();
            $user->save();
        }

        $qrCodeUrl = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->two_factor_secret,
            200
        );

        return view('auth.two-factor-setup', compact('qrCodeUrl'));
    }

    /**
     * Start enabling 2FA.
     */
    public function startSetup(Request $request)
    {
        $user = $request->user();

        if ($user->two_factor_confirmed_at) {
            return redirect()->route('settings.security')
                ->with('success', 'Two-factor authentication is already enabled.');
        }

        $google2fa = new Google2FA();

        $user->two_factor_secret = $google2fa->generateSecretKey();
        $user->two_factor_recovery_codes = null;
        $user->save();

        return redirect()->route('settings.security')
            ->with('success', 'Scan the new QR code to continue enabling 2FA.');
    }

    /**
     * Keep the old setup URL compatible.
     */
    public function showSetup(Request $request)
    {
        return redirect()->route('settings.security');
    }

    /**
     * Confirm and activate 2FA.
     */
    public function confirmSetup(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->two_factor_confirmed_at) {
            return redirect()->route('settings.security');
        }

        if (!$user->two_factor_secret) {
            return redirect()->route('settings.security')
                ->withErrors([
                    'code' => 'Please generate your QR code first.',
                ]);
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            trim($request->code),
            2
        );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Invalid authentication code. Please try again.',
            ]);
        }

        $recoveryCodes = [];
        $displayCodes = [];

        for ($i = 0; $i < 8; $i++) {
            $plainCode = Str::upper(Str::random(10));

            $recoveryCodes[] = Hash::make($plainCode);
            $displayCodes[] = $plainCode;
        }

        $user->two_factor_recovery_codes = $recoveryCodes;
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->regenerate();
        $request->session()->put('two_factor_verified', $user->id);

        return redirect()
            ->route('two-factor.recovery')
            ->with('recovery_codes', $displayCodes);
    }

    /**
     * Display recovery codes once.
     */
    public function showRecoveryCodes(Request $request)
    {
        $recoveryCodes = session('recovery_codes');

        if (!$recoveryCodes) {
            return redirect()->route('settings.security');
        }

        return view(
            'auth.two-factor-recovery',
            compact('recoveryCodes')
        );
    }

    /**
     * Show login verification.
     */
    public function showChallenge(Request $request)
    {
        $user = $request->user();

        if (!$user->two_factor_confirmed_at) {
            return redirect()->route('settings.security');
        }

        if (
            (int) $request->session()->get('two_factor_verified') ===
            (int) $user->id
        ) {
            return redirect()->intended(route('dashboard'));
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify authenticator or one-time recovery code.
     */
    public function verifyChallenge(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $user = $request->user();

        if (!$user->two_factor_confirmed_at || !$user->two_factor_secret) {
            return redirect()->route('settings.security');
        }

        $code = strtoupper(trim($request->code));
        $verified = false;

        if (preg_match('/^\d{6}$/', $code)) {
            $google2fa = new Google2FA();

            $verified = $google2fa->verifyKey(
                $user->two_factor_secret,
                $code,
                2
            );
        }

        if (!$verified) {
            $recoveryCodes = $user->two_factor_recovery_codes ?? [];

            foreach ($recoveryCodes as $index => $hashedCode) {
                if (Hash::check($code, $hashedCode)) {
                    unset($recoveryCodes[$index]);

                    $user->two_factor_recovery_codes = array_values(
                        $recoveryCodes
                    );

                    $user->save();

                    $verified = true;
                    break;
                }
            }
        }

        if (!$verified) {
            return back()->withErrors([
                'code' => 'Invalid authentication or recovery code.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('two_factor_verified', $user->id);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Disable 2FA after password and authenticator verification.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Your current password is incorrect.',
            ]);
        }

        if (!$user->two_factor_confirmed_at || !$user->two_factor_secret) {
            return redirect()->route('settings.security')
                ->with('success', 'Two-factor authentication is already disabled.');
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            trim($request->code),
            2
        );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Invalid authenticator code. 2FA was not disabled.',
            ]);
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        $request->session()->forget('two_factor_verified');

        return redirect()->route('settings.security')
            ->with('success', 'Two-factor authentication has been disabled.');
    }
}
