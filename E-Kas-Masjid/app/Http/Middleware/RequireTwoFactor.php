<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireTwoFactor
{
    /** OTP email hanya diwajibkan untuk Administrator. */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->isAdministrator() || ! config('security.two_factor.require_admin', true)) {
            return $next($request);
        }
        if ($request->routeIs('admin.otp.*', 'logout', 'session.keep-alive')) {
            return $next($request);
        }
        if (! (bool) $request->session()->get('auth.2fa_passed', false)) {
            return redirect()->guest(route('admin.otp.challenge'));
        }
        return $next($request);
    }
}
