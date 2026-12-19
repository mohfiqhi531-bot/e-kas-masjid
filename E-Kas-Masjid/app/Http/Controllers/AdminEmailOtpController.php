<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AdminEmailOtpService;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminEmailOtpController extends Controller
{
    public function __construct(private readonly AdminEmailOtpService $otp, private readonly AuditLogService $audit) {}

    public function show(Request $request): View|RedirectResponse
    {
        abort_unless($request->user()?->isAdministrator(), 403);
        if ($request->session()->get('auth.2fa_passed') === true) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-email-otp', ['email' => $request->user()->maskedEmail()]);
    }

    public function verify(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user?->isAdministrator(), 403);
        $data = $request->validate(['code' => ['required', 'digits:6']]);
        if (! $this->otp->verify($user, $data['code'])) {
            $this->audit->log(activity: 'auth.admin_otp_failed', event: 'security.admin_otp_failed', severity: 'warning', objectType: User::class, objectId: $user->id, actor: $user);
            throw ValidationException::withMessages(['code' => 'OTP salah, kedaluwarsa, atau sudah digunakan.']);
        }
        $request->session()->regenerate();
        $request->session()->put(['auth.2fa_passed' => true, 'auth.last_activity' => now()->timestamp]);
        $user->forceFill(['active_session_id' => $request->session()->getId()])->save();
        $this->audit->log(activity: 'auth.admin_otp_passed', event: 'security.admin_otp_passed', objectType: User::class, objectId: $user->id, actor: $user);
        return redirect()->intended(route('admin.dashboard'));
    }

    public function resend(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user?->isAdministrator(), 403);
        $this->otp->send($user);
        $this->audit->log(activity: 'auth.admin_otp_resent', event: 'security.admin_otp_resent', objectType: User::class, objectId: $user->id, actor: $user);
        return back()->with('status', 'OTP baru telah dikirim ke email terdaftar.');
    }
}
