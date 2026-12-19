<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_JAMAAH = 'jamaah';
    public const ROLE_BENDAHARA = 'bendahara';
    public const ROLE_ADMINISTRATOR = 'administrator';

    public const ROLES = [
        self::ROLE_JAMAAH,
        self::ROLE_BENDAHARA,
        self::ROLE_ADMINISTRATOR,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'active_session_id',
        'last_login_at',
        'last_login_ip',
        'password_changed_at',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'two_factor_last_used_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_last_used_at' => 'datetime',
        ];
    }

    public function isJamaah(): bool
    {
        return $this->role === self::ROLE_JAMAAH;
    }

    public function isBendahara(): bool
    {
        return $this->role === self::ROLE_BENDAHARA;
    }

    public function isAdministrator(): bool
    {
        return $this->role === self::ROLE_ADMINISTRATOR;
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];

        return in_array($this->role, $roles, true);
    }

    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_ADMINISTRATOR => 'admin.dashboard',
            self::ROLE_BENDAHARA => 'bendahara.dashboard',
            default => 'jamaah.dashboard',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMINISTRATOR => 'Administrator',
            self::ROLE_BENDAHARA => 'Bendahara',
            default => 'Jamaah',
        };
    }

    /**
     * Masking email untuk tampilan non-admin.
     */
    public function maskedEmail(): string
    {
        [$local, $domain] = array_pad(explode('@', $this->email, 2), 2, '');

        if ($local === '' || $domain === '') {
            return '***';
        }

        $visible = mb_substr($local, 0, 2);

        return $visible.'***@'.$domain;
    }

    /**
     * Masking nomor HP untuk tampilan non-admin.
     */
    public function maskedPhone(): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->phone) ?? '';

        if (strlen($digits) <= 4) {
            return '****';
        }

        return substr($digits, 0, 4).'****'.substr($digits, -2);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'created_by');
    }

    public function correctionRequests(): HasMany
    {
        return $this->hasMany(TransactionCorrection::class, 'requested_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}
