<?php

namespace App\Providers;

use App\Models\Company;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer([
            'layouts.admin',
            'dashboard',
            'reports.sales',
            'reports.expenses',
            'reports.branch-overview',
        ], function ($view) {
            $user = auth()->user();

            $company = $user && $user->company_id
                ? Company::find($user->company_id)
                : null;

            $view->with('company', $company);
        });
    }
}
