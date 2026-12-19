<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Session Security
    |--------------------------------------------------------------------------
    |
    | idle_timeout: detik tanpa aktivitas sebelum sesi diakhiri.
    | idle_warning: detik kapan peringatan mulai ditampilkan.
    | absolute_timeout: batas maksimal sesi sejak login (detik).
    |
    */

    'session' => [
        'idle_timeout' => (int) env('SECURITY_IDLE_TIMEOUT', 1800),
        'idle_timeout_admin' => (int) env('SECURITY_IDLE_TIMEOUT_ADMIN', 900),
        'idle_timeout_staff' => (int) env('SECURITY_IDLE_TIMEOUT_STAFF', 1800),
        'idle_warning' => (int) env('SECURITY_IDLE_WARNING', 45),
        'absolute_timeout' => (int) env('SECURITY_ABSOLUTE_TIMEOUT', 28800),
        'single_session' => (bool) env('SECURITY_SINGLE_SESSION', true),
        'single_session_admin_only' => (bool) env('SECURITY_SINGLE_SESSION_ADMIN_ONLY', true),
        'keep_alive_interval' => (int) env('SECURITY_KEEP_ALIVE_INTERVAL', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Two-Factor Authentication
    |--------------------------------------------------------------------------
    */

    'two_factor' => [
        'require_admin' => (bool) env('SECURITY_REQUIRE_2FA_ADMIN', true),
        'issuer' => env('SECURITY_2FA_ISSUER', env('APP_NAME', 'E-Kas Masjid')),
        'digits' => 6,
        'expiry_minutes' => 5,
        'max_attempts' => 5,
        'resend_cooldown_seconds' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Login Rate Limiting
    |--------------------------------------------------------------------------
    */

    'login' => [
        'max_attempts' => (int) env('SECURITY_LOGIN_MAX_ATTEMPTS', 5),
        'decay_seconds' => (int) env('SECURITY_LOGIN_DECAY', 60),
        'ip_max_attempts' => (int) env('SECURITY_LOGIN_IP_MAX_ATTEMPTS', 20),
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Security
    |--------------------------------------------------------------------------
    */

    'uploads' => [
        'max_kb' => (int) env('SECURITY_UPLOAD_MAX_KB', 2048),
        'max_image_dimension' => (int) env('SECURITY_UPLOAD_MAX_DIMENSION', 4000),
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'application/pdf',
        ],
        'allowed_extensions' => [
            'jpg',
            'jpeg',
            'png',
            'pdf',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Privacy
    |--------------------------------------------------------------------------
    */

    'privacy' => [
        'show_demo_credentials' => (bool) env('SECURITY_SHOW_DEMO', env('APP_ENV', 'production') === 'local'),
        'allow_public_proof' => (bool) env('SECURITY_ALLOW_PUBLIC_PROOF', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Trail
    |--------------------------------------------------------------------------
    */

    'audit' => [
        'retention_days' => (int) env('SECURITY_AUDIT_RETENTION_DAYS', 365),
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Security Headers
    |--------------------------------------------------------------------------
    */

    'headers' => [
        'csp_enabled' => (bool) env('SECURITY_CSP_ENABLED', true),
    ],

];
