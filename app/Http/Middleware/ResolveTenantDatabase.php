<?php

namespace App\Http\Middleware;

use App\Models\CentralCompany;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantDatabase
{
    /**
     * Resolve the selected company's database for this request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // No tenant is selected yet (for example, the login page).
        $centralCompanyId = $request->session()->get('central_company_id');

        if (!$centralCompanyId) {
            return $next($request);
        }

        // Find the active company in the central database.
        $company = CentralCompany::query()
            ->whereKey($centralCompanyId)
            ->where('status', 'active')
            ->first();

        if (!$company) {
            $request->session()->forget([
                'central_company_id',
                'company_code',
            ]);

            abort(403, 'The selected company is unavailable.');
        }

        // Configure a separate connection for this company's database.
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

        // Reconnect using the selected tenant database.
        DB::purge('tenant');
        DB::setDefaultConnection('tenant');
        Auth::forgetGuards();

        return $next($request);
    }
}
