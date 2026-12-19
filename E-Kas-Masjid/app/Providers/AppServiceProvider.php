<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pengguna yang sudah login dan membuka halaman guest
        // diarahkan ke dashboard sesuai role-nya, bukan ke "/".
        RedirectIfAuthenticated::redirectUsing(function () {
            $user = Auth::user();

            return $user ? route($user->dashboardRouteName()) : '/';
        });

        $this->configurePasswordRules();
        $this->configureRateLimiters();
    }

    private function configurePasswordRules(): void
    {
        Password::defaults(function (): Password {
            return Password::min(10)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });
    }

    private function configureRateLimiters(): void
    {
        RateLimiter::for('login-ip', function (Request $request): Limit {
            return Limit::perMinute((int) config('security.login.ip_max_attempts', 20))
                ->by($request->ip())
                ->response(fn (): \Illuminate\Http\Response => response(
                    'Terlalu banyak percobaan login dari perangkat ini. Silakan coba lagi nanti.',
                    429
                ));
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perHour(3)
                ->by($request->ip())
                ->response(fn (): \Illuminate\Http\Response => response(
                    'Terlalu banyak pendaftaran dari perangkat ini. Silakan coba lagi nanti.',
                    429
                ));
        });

        RateLimiter::for('password-reset', function (Request $request): Limit {
            $key = Str::lower((string) $request->input('email')).'|'.$request->ip();

            return Limit::perHour(3)
                ->by($key)
                ->response(fn (): \Illuminate\Http\Response => response(
                    'Terlalu banyak permintaan reset kata sandi. Silakan coba lagi nanti.',
                    429
                ));
        });

        RateLimiter::for('two-factor', function (Request $request): Limit {
            $key = ($request->user()?->id ?? 'guest').'|'.$request->ip();

            return Limit::perMinute(5)
                ->by($key)
                ->response(fn (): \Illuminate\Http\Response => response(
                    'Terlalu banyak percobaan verifikasi. Silakan coba lagi nanti.',
                    429
                ));
        });

        RateLimiter::for('session-keepalive', function (Request $request): Limit {
            // Batas cukup longgar agar banyak tab tidak saling memblokir
            // keep-alive, tetapi tetap mencegah spam request.
            return Limit::perMinute(60)->by($request->user()?->id ?? $request->ip());
        });

        RateLimiter::for('reports', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('proof', function (Request $request): Limit {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
