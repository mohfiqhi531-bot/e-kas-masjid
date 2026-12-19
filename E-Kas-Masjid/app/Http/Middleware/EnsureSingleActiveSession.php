<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleActiveSession
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    /**
     * Satu akun hanya boleh punya satu sesi aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! config('security.session.single_session', true)
            || (config('security.session.single_session_admin_only', true) && ! $user->isAdministrator())) {
            return $next($request);
        }

        $currentSessionId = $request->session()->getId();

        // Sesi lama yang belum punya penanda (mis. setelah deploy) diikat
        // ke sesi saat ini agar tidak langsung ter-logout.
        if (blank($user->active_session_id)) {
            $user->forceFill(['active_session_id' => $currentSessionId])->save();

            return $next($request);
        }

        if (! hash_equals((string) $user->active_session_id, (string) $currentSessionId)) {
            $this->auditLogService->log(
                activity: 'auth.session_revoked',
                event: 'security.session_revoked',
                severity: 'warning',
                objectType: $user::class,
                objectId: $user->id,
                newValues: ['reason' => 'logged_in_elsewhere'],
                actor: $user
            );

            $roleSlug = match ($user->role) {
                $user::ROLE_BENDAHARA => 'bendahara',
                $user::ROLE_ADMINISTRATOR => 'admin',
                default => 'jamaah',
            };

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login.role', ['role' => $roleSlug])
                ->with('session_revoked', 'Akun Anda sedang aktif di perangkat lain. Sesi ini telah diakhiri.');
        }

        return $next($request);
    }
}
