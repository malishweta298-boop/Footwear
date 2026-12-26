<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Existing Security Settings
    |--------------------------------------------------------------------------
    */

    public function showSecuritySettings(Request $request)
    {
        $user = $request->user();

        $qrCodeUrl = null;

        if (!$user->two_factor_confirmed_at) {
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
        }

        $isReenrollment = false;
        $reenrollmentPasswordForm = false;

        return view('auth.two-factor-setup', compact(
            'qrCodeUrl',
            'isReenrollment',
            'reenrollmentPasswordForm'
        ));
    }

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
            ->with('success', 'A new QR code is ready. Scan it to continue.');
    }

    public function showSetup(Request $request)
    {
        return redirect()->route('settings.security');
    }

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

        return $this->completeEnrollment($request, $user);
    }

    /*
    |--------------------------------------------------------------------------
    | Recovery Codes
    |--------------------------------------------------------------------------
    */

    private function completeEnrollment(Request $request, $user)
    {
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

    public function showRecoveryCodes(Request $request)
    {
        $recoveryCodes = session('recovery_codes');

        if (!$recoveryCodes) {
            return redirect()->route('settings.security');
        }

        return view('auth.two-factor-recovery', compact('recoveryCodes'));
    }

    /*
    |--------------------------------------------------------------------------
    | Login Verification
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Secure Re-enrollment - Reuse Existing Security Settings View
    |--------------------------------------------------------------------------
    */

    public function showReenrollment(Request $request)
    {
        $user = $request->user();

        if (!$user->two_factor_confirmed_at || !$user->two_factor_secret) {
            return redirect()->route('settings.security');
        }

        $qrCodeUrl = null;
        $isReenrollment = true;
        $reenrollmentPasswordForm = true;

        return view('auth.two-factor-setup', compact(
            'qrCodeUrl',
            'isReenrollment',
            'reenrollmentPasswordForm'
        ));
    }

    public function startReenrollment(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (!$user->two_factor_confirmed_at || !$user->two_factor_secret) {
            return redirect()->route('two-factor.challenge');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'The account password is incorrect.',
            ]);
        }

        $google2fa = new Google2FA();

        $pendingSecret = $google2fa->generateSecretKey();

        $request->session()->put('two_factor_reenrollment', [
            'user_id' => $user->id,
            'company_id' => $request->session()->get('central_company_id'),
            'secret' => $pendingSecret,
        ]);

        return redirect()->route('two-factor.reenroll.qr');
    }

    public function showReenrollmentQr(Request $request)
    {
        $user = $request->user();

        $pending = $request->session()->get('two_factor_reenrollment');

        if (
            !$pending ||
            (int) $pending['user_id'] !== (int) $user->id ||
            (int) $pending['company_id'] !==
                (int) $request->session()->get('central_company_id')
        ) {
            return redirect()->route('two-factor.challenge')
                ->withErrors([
                    'code' => 'Your re-enrollment session expired. Please start again.',
                ]);
        }

        $google2fa = new Google2FA();

        $qrCodeUrl = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $pending['secret'],
            200
        );

        $isReenrollment = true;
        $reenrollmentPasswordForm = false;

        return view('auth.two-factor-setup', compact(
            'qrCodeUrl',
            'isReenrollment',
            'reenrollmentPasswordForm'
        ));
    }

    public function confirmReenrollment(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        $pending = $request->session()->get('two_factor_reenrollment');

        if (
            !$pending ||
            (int) $pending['user_id'] !== (int) $user->id ||
            (int) $pending['company_id'] !==
                (int) $request->session()->get('central_company_id')
        ) {
            return redirect()->route('two-factor.challenge')
                ->withErrors([
                    'code' => 'Your re-enrollment session expired. Please start again.',
                ]);
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $pending['secret'],
            trim($request->code),
            2
        );

        if (!$valid) {
            return redirect()->route('two-factor.reenroll.qr')
                ->withErrors([
                    'code' => 'Invalid code. Scan the QR code and try again.',
                ]);
        }

        // Replace the old secret only after the new code is verified.
        $user->two_factor_secret = $pending['secret'];

        $request->session()->forget('two_factor_reenrollment');

        return $this->completeEnrollment($request, $user);
    }

    /*
    |--------------------------------------------------------------------------
    | Disable 2FA
    |--------------------------------------------------------------------------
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
        $request->session()->forget('two_factor_reenrollment');

        return redirect()->route('settings.security')
            ->with('success', 'Two-factor authentication has been disabled.');
    }
}
