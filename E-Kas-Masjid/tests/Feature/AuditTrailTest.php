<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use LogicException;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_login_membuat_audit_log_ber_hash(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH);

        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/login/jamaah', [
            'email' => $user->email,
            'password' => 'password123',
            'captcha' => '10',
        ])->assertRedirect(route('jamaah.dashboard'));

        $log = AuditLog::query()->where('activity', 'auth.login')->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->hash);
        $this->assertSame(str_repeat('0', 64), $log->previous_hash);
    }

    public function test_hash_chain_valid_setelah_login_dan_logout(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH);

        $login = $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/login/jamaah', [
            'email' => $user->email,
            'password' => 'password123',
            'captcha' => '10',
        ]);

        $this->persistSession($login);

        $this->post('/logout');

        $this->artisan('audit:verify')->assertSuccessful();
    }

    public function test_audit_log_tidak_dapat_diubah(): void
    {
        $log = app(AuditLogService::class)->log(activity: 'test.immutable');

        $this->expectException(LogicException::class);

        $log->update(['activity' => 'diubah']);
    }

    public function test_audit_log_tidak_dapat_dihapus(): void
    {
        $log = app(AuditLogService::class)->log(activity: 'test.undeletable');

        $this->expectException(LogicException::class);

        $log->delete();
    }

    public function test_nilai_sensitif_diredaksi(): void
    {
        $log = app(AuditLogService::class)->log(
            activity: 'test.redaction',
            newValues: [
                'password' => 'rahasia',
                'token' => 'abc',
                'safe' => 'boleh',
                'nested' => ['recovery_codes' => ['A-B']],
            ]
        );

        $values = $log->fresh()->new_values;

        $this->assertSame('[REDACTED]', $values['password']);
        $this->assertSame('[REDACTED]', $values['token']);
        $this->assertSame('boleh', $values['safe']);
        $this->assertSame('[REDACTED]', $values['nested']['recovery_codes']);
    }

    public function test_verifikasi_mendeteksi_tampering(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH);

        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/login/jamaah', [
            'email' => $user->email,
            'password' => 'password123',
            'captcha' => '10',
        ]);

        DB::table('audit_logs')
            ->where('activity', 'auth.login')
            ->update(['activity' => 'auth.tampered']);

        $this->artisan('audit:verify')->assertFailed();
    }

    public function test_pruning_menghapus_log_lama(): void
    {
        DB::table('audit_logs')->insert([
            'user_name' => 'System',
            'activity' => 'legacy.log',
            'event' => 'legacy.log',
            'severity' => 'info',
            'created_at' => now()->subDays(31),
        ]);

        $this->artisan('audit:prune', ['--days' => 30])->assertSuccessful();

        $this->assertDatabaseMissing('audit_logs', ['activity' => 'legacy.log']);
    }
}
