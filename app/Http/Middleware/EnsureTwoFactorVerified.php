<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Allow access to Security Settings while 2FA is not enabled.
        if (!$user->two_factor_confirmed_at) {
            if ($request->routeIs('settings.security*')) {
                return $next($request);
            }

            return redirect()->route('settings.security');
        }

        // 2FA is enabled: require verification before accessing protected pages.
        if (
            (int) $request->session()->get('two_factor_verified') !==
            (int) $user->id
        ) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
