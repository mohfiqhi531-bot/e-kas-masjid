<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    /**
     * Perpanjang sesi saat pengguna menekan "Tetap Masuk" atau beraktivitas.
     *
     * Endpoint ini tetap memeriksa idle/absolute timeout agar tab background
     * yang timer JavaScript-nya di-throttle browser tidak bisa menghidupkan
     * kembali sesi yang sudah kedaluwarsa.
     */
    public function keepAlive(Request $request): JsonResponse
    {
        $user = $request->user();
        $now = now()->timestamp;

        $lastActivity = (int) $request->session()->get('auth.last_activity', $now);
        $loginAt = (int) $request->session()->get('auth.login_at', $now);

        $idleTimeout = $user->isAdministrator()
            ? (int) config('security.session.idle_timeout_admin', 900)
            : (int) config('security.session.idle_timeout_staff', config('security.session.idle_timeout', 1800));
        $absoluteTimeout = (int) config('security.session.absolute_timeout', 28800);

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
                    'source' => 'keep_alive',
                    'idle_seconds' => max(0, $now - $lastActivity),
                ],
                actor: $user
            );

            if ($user->active_session_id === $request->session()->getId()) {
                $user->forceFill(['active_session_id' => null])->save();
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'ok' => false,
                'reason' => $reason,
            ], 401);
        }

        $request->session()->put('auth.last_activity', $now);

        return response()->json([
            'ok' => true,
            'idle_timeout' => $idleTimeout,
            'warning_at' => $user->isAdministrator() ? 720 : 1440,
        ]);
    }
}
