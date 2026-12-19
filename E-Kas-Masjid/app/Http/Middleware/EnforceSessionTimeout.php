<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceSessionTimeout
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    /**
     * Akhiri sesi setelah idle timeout atau absolute timeout.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $now = now()->timestamp;
        $loginAt = (int) $request->session()->get('auth.login_at', $now);
        $lastActivity = (int) $request->session()->get('auth.last_activity', $now);

        $idleTimeout = $user->isAdministrator()
            ? (int) config('security.session.idle_timeout_admin', 900)
            : (int) config('security.session.idle_timeout_staff', config('security.session.idle_timeout', 1800));
        $absoluteTimeout = (int) config('security.session.absolute_timeout', 28800);

        // Endpoint keep-alive tidak boleh ditolak oleh pemeriksaan idle;
        // endpoint ini justru memperbarui aktivitas.
        if ($request->routeIs('session.keep-alive')) {
            $request->session()->put('auth.last_activity', $now);

            return $next($request);
        }

        $idleExpired = ($now - $lastActivity) > $idleTimeout;
        $absoluteExpired = ($now - $loginAt) > $absoluteTimeout;

        if ($idleExpired || $absoluteExpired) {
            $reason = $absoluteExpired ? 'absolute_timeout' : 'idle_timeout';

            $this->auditLogService->log(
                activity: 'auth.session_expired',
                event: 'security.session_expired',
                severity: 'warning',
                objectType: $user::class,
                objectId: $user->id,
                newValues: [
                    'reason' => $reason,
                    'idle_seconds' => max(0, $now - $lastActivity),
                ],
                actor: $user
            );

            $roleSlug = match ($user->role) {
                $user::ROLE_BENDAHARA => 'bendahara',
                $user::ROLE_ADMINISTRATOR => 'admin',
                default => 'jamaah',
            };

            if ($user->active_session_id === $request->session()->getId()) {
                $user->forceFill(['active_session_id' => null])->save();
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login.role', ['role' => $roleSlug])
                ->with('session_expired', 'Sesi Anda berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
        }

        $request->session()->put('auth.last_activity', $now);
        $request->session()->put('auth.login_at', $loginAt);

        return $next($request);
    }
}
