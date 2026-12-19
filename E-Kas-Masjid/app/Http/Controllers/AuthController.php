<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\AdminEmailOtpService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Pemetaan slug URL pintu masuk ke role pengguna.
     */
    private const LOGIN_SLUG_TO_ROLE = [
        'jamaah' => User::ROLE_JAMAAH,
        'bendahara' => User::ROLE_BENDAHARA,
        'admin' => User::ROLE_ADMINISTRATOR,
    ];

    public function __construct(
        private readonly AuditLogService $auditLogService,
        private readonly AdminEmailOtpService $adminEmailOtpService
    ) {}

    /**
     * Portal lama sudah tidak dipakai. Pengguna langsung memilih tombol
     * role di header/beranda, sehingga /login dialihkan ke beranda.
     */
    public function showPortal(): RedirectResponse
    {
        return redirect()->route('public.home');
    }

    /**
     * Halaman login khusus satu role.
     */
    public function showRoleLogin(Request $request, string $role): View|RedirectResponse
    {
        if ($user = Auth::user()) {
            return redirect()->route($user->dashboardRouteName());
        }

        $portal = $this->portalConfig($this->resolveRole($role));
        $this->refreshCaptcha($request);

        return view('auth.role-login', compact('portal'));
    }

    /**
     * Proses login yang hanya menerima akun dengan role sesuai pintu masuk.
     */
    public function loginRole(LoginRequest $request, string $role): RedirectResponse
    {
        $roleName = $this->resolveRole($role);
        $credentials = $request->validated();

        $throttleKey = $role.'|'.Str::transliterate(
            Str::lower($credentials['email']).'|'.$request->ip()
        );

        $maxAttempts = (int) config('security.login.max_attempts', 5);
        $decaySeconds = (int) config('security.login.decay_seconds', 60);

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->auditLogService->log(
                activity: 'auth.login_rate_limited',
                newValues: [
                    'email' => $credentials['email'],
                    'portal' => $role,
                    'wait_seconds' => $seconds,
                ]
            );

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        // "Ingat saya" sengaja tidak dipakai agar idle timeout tidak bisa ditembus.
        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], false)) {
            RateLimiter::hit($throttleKey, $decaySeconds);

            $this->auditLogService->log(
                activity: 'auth.login_failed',
                newValues: ['email' => $credentials['email'], 'portal' => $role]
            );

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        // Kredensial valid, tetapi akun ini bukan milik role pintu yang dipakai.
        if ($user->role !== $roleName) {
            $this->auditLogService->log(
                activity: 'auth.login_wrong_portal',
                objectType: User::class,
                objectId: $user->id,
                newValues: ['portal' => $role, 'actual_role' => $user->role],
                actor: $user
            );

            $this->logoutSession($request);

            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak dapat masuk melalui pintu yang dipilih. Periksa kembali pintu masuk Anda.',
            ]);
        }

        if (! $user->is_active) {
            $this->logoutSession($request);

            $this->auditLogService->log(
                activity: 'auth.login_inactive',
                objectType: User::class,
                objectId: $user->id,
                newValues: ['portal' => $role]
            );

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator masjid.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $request->session()->put([
            'auth.login_at' => now()->timestamp,
            'auth.last_activity' => now()->timestamp,
        ]);

        $user->forceFill([
            'active_session_id' => $request->session()->getId(),
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        $this->auditLogService->log(
            activity: 'auth.login',
            objectType: User::class,
            objectId: $user->id,
            newValues: ['portal' => $role],
            actor: $user
        );

        // Jangan mewarisi status 2FA dari sesi pengguna sebelumnya di browser ini.
        $request->session()->forget('auth.2fa_passed');

        // OTP melalui email hanya diwajibkan untuk Administrator.
        if ($user->isAdministrator() && config('security.two_factor.require_admin', true)) {
            $request->session()->put('auth.2fa_passed', false);
            try {
                $this->adminEmailOtpService->send($user);
            } catch (\Throwable $exception) {
                report($exception);
                $this->logoutSession($request);
                throw ValidationException::withMessages(['email' => 'OTP gagal dikirim. Periksa konfigurasi email SMTP Gmail atau coba lagi.']);
            }
            $this->auditLogService->log(activity: 'auth.admin_otp_sent', event: 'security.admin_otp_sent', objectType: User::class, objectId: $user->id, actor: $user);
            return redirect()->route('admin.otp.challenge');
        }

        $request->session()->put('auth.2fa_passed', true);

        return redirect()->intended(route($user->dashboardRouteName()));
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        $this->refreshCaptcha($request);
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Paksa role jamaah di sisi server.
        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => User::ROLE_JAMAAH,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put([
            'auth.login_at' => now()->timestamp,
            'auth.last_activity' => now()->timestamp,
        ]);

        $user->forceFill([
            'active_session_id' => $request->session()->getId(),
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        $this->auditLogService->log(
            activity: 'auth.registered',
            objectType: User::class,
            objectId: $user->id,
            newValues: ['role' => User::ROLE_JAMAAH],
            actor: $user
        );

        $request->session()->put('auth.2fa_passed', true);

        return redirect()
            ->route('jamaah.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di E-Kas Masjid.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            if ($user->active_session_id === $request->session()->getId()) {
                $user->forceFill(['active_session_id' => null])->save();
            }

            $this->auditLogService->log(
                activity: 'auth.logout',
                objectType: User::class,
                objectId: $user->id,
                actor: $user
            );
        }

        $this->logoutSession($request);

        return redirect()
            ->route('login.role', ['role' => 'jamaah'])
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        // Jangan bocorkan apakah email terdaftar atau tidak (anti-enumeration).
        Password::sendResetLink($request->only('email'));

        $this->auditLogService->log(
            activity: 'auth.password_reset_requested',
            newValues: ['email' => $request->input('email')]
        );

        return back()->with(
            'success',
            'Jika email tersebut terdaftar, tautan reset kata sandi telah dikirim. Periksa kotak masuk Anda.'
        );
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                    'password_changed_at' => now(),
                    'active_session_id' => null,
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __($status)]);
        }

        $this->auditLogService->log(
            activity: 'auth.password_reset',
            newValues: ['email' => $request->input('email')]
        );

        return redirect()
            ->route('login.role', ['role' => 'jamaah'])
            ->with('success', 'Kata sandi berhasil diubah. Silakan masuk kembali.');
    }

    /**
     * Hapus sesi saat ini beserta token CSRF.
     */
    private function logoutSession(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Ubah slug URL (jamaah/bendahara/admin) menjadi nama role.
     */
    private function resolveRole(string $slug): string
    {
        return self::LOGIN_SLUG_TO_ROLE[$slug] ?? $slug;
    }

    /**
     * Konfigurasi tampilan tiap pintu masuk.
     *
     * @return array<string, mixed>
     */
    private function refreshCaptcha(Request $request): void
    {
        if (! $request->session()->has('security.captcha_answer')) {
            $a = random_int(2, 9);
            $b = random_int(1, 9);
            $request->session()->put(['security.captcha_answer' => $a + $b, 'security.captcha_question' => $a.' + '.$b]);
        }
    }

    private function portalConfig(string $role): array
    {
        return match ($role) {
            User::ROLE_BENDAHARA => [
                'role' => User::ROLE_BENDAHARA,
                'slug' => 'bendahara',
                'label' => 'Bendahara',
                'title' => 'Masuk sebagai Bendahara',
                'subtitle' => 'Catat transaksi kas, ajukan koreksi, dan pantau saldo masjid.',
                'description' => 'Untuk bendahara yang mencatat pemasukan dan pengeluaran kas masjid.',
                'icon' => 'wallet',
                'icon_bg' => 'bg-sky-700',
                'button' => 'bg-sky-700 hover:bg-sky-800 focus:ring-sky-600/30',
                'link' => 'text-sky-700 dark:text-sky-400',
                'card_hover' => 'hover:border-sky-500 hover:shadow-md',
                'input_focus' => 'focus:border-sky-600 focus:ring-sky-600/20',
                'demo' => ['email' => 'bendahara@ekasmasjid.test', 'password' => 'bendahara123'],
            ],
            User::ROLE_ADMINISTRATOR => [
                'role' => User::ROLE_ADMINISTRATOR,
                'slug' => 'admin',
                'label' => 'Administrator',
                'title' => 'Masuk sebagai Administrator',
                'subtitle' => 'Kelola pengguna, setujui transaksi dan koreksi, serta audit sistem.',
                'description' => 'Untuk administrator yang mengelola pengguna dan menyetujui transaksi.',
                'icon' => 'shield',
                'icon_bg' => 'bg-violet-700',
                'button' => 'bg-violet-700 hover:bg-violet-800 focus:ring-violet-600/30',
                'link' => 'text-violet-700 dark:text-violet-400',
                'card_hover' => 'hover:border-violet-500 hover:shadow-md',
                'input_focus' => 'focus:border-violet-600 focus:ring-violet-600/20',
                'demo' => ['email' => 'admin@ekasmasjid.test', 'password' => 'admin123'],
            ],
            default => [
                'role' => User::ROLE_JAMAAH,
                'slug' => 'jamaah',
                'label' => 'Jamaah',
                'title' => 'Masuk sebagai Jamaah',
                'subtitle' => 'Pantau kas masjid dan lihat laporan keuangan yang dipublikasikan.',
                'description' => 'Untuk jamaah yang ingin memantau transparansi kas masjid.',
                'icon' => 'user',
                'icon_bg' => 'bg-emerald-700',
                'button' => 'bg-emerald-700 hover:bg-emerald-800 focus:ring-emerald-600/30',
                'link' => 'text-emerald-700 dark:text-emerald-400',
                'card_hover' => 'hover:border-emerald-500 hover:shadow-md',
                'input_focus' => 'focus:border-emerald-600 focus:ring-emerald-600/20',
                'demo' => ['email' => 'jamaah@gmail.com', 'password' => 'jamaah123'],
            ],
        };
    }
}
