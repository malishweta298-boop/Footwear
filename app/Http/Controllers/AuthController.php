<?php

namespace App\Http\Controllers;

use App\Models\CentralCompany;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'company_code' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Find the registered company in the central database.
        $company = CentralCompany::query()
            ->where('company_code', strtoupper(trim($data['company_code'])))
            ->where('status', 'active')
            ->first();

        if (!$company) {
            throw ValidationException::withMessages([
                'company_code' => 'Invalid company code or inactive company.',
            ]);
        }

        // Keep the original default connection for failure recovery.
        $originalConnection = config('database.default');

        // Prepare the selected company's database connection.
        $mysqlConfig = Config::get('database.connections.mysql');

        Config::set('database.connections.tenant', array_merge(
            $mysqlConfig,
            [
                'host' => $company->database_host,
                'port' => $company->database_port,
                'database' => $company->database_name,
                'username' => $company->database_username,
                'password' => $company->database_password,
            ]
        ));

        DB::purge('tenant');
        DB::setDefaultConnection('tenant');

        // Confirm that the selected tenant database is reachable.
        try {
            DB::connection('tenant')->getPdo();
        } catch (Throwable $exception) {
            DB::purge('tenant');
            DB::setDefaultConnection($originalConnection);

            throw ValidationException::withMessages([
                'company_code' => 'Unable to connect to the selected company database.',
            ]);
        }

        // Authenticate against the selected company's users table.
        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
            'is_active' => true,
        ];

        if (!Auth::guard('web')->attempt($credentials)) {
            Auth::guard('web')->logout();

            DB::setDefaultConnection($originalConnection);

            throw ValidationException::withMessages([
                'email' => 'Invalid login details or your account is inactive.',
            ]);
        }

        // Store the selected company for subsequent requests.
        $request->session()->put([
            'central_company_id' => $company->id,
            'company_code' => $company->company_code,
        ]);

        $request->session()->regenerate();

        // Clear previous 2FA verification.
        $request->session()->forget('two_factor_verified');

        app(ActivityLogger::class)->log(
            'Authentication',
            'Login Initiated',
            'Password accepted. Security verification is pending.'
        );

        $user = Auth::guard('web')->user();

        // If 2FA is enabled, ask for authenticator verification.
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

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have logged out successfully.');
    }
}
