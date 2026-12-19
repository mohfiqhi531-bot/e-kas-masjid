<?php

namespace Tests\Feature;

use App\Models\AdminEmailOtp;
use App\Models\User;
use App\Services\AdminEmailOtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_email_otp_is_hashed_and_single_use(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        $otp = AdminEmailOtp::create([
            'user_id' => $admin->id,
            'code_hash' => hash('sha256', '123456'),
            'expires_at' => now()->addMinutes(5),
            'sent_at' => now()->subSeconds(61),
            'attempts' => 0,
        ]);
        $service = app(AdminEmailOtpService::class);

        $this->assertTrue($service->verify($admin, '123456'));
        $this->assertFalse($service->verify($admin, '123456'));
        $this->assertNotNull($otp->fresh()->used_at);
    }

    public function test_expired_admin_email_otp_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        AdminEmailOtp::create([
            'user_id' => $admin->id,
            'code_hash' => hash('sha256', '123456'),
            'expires_at' => now()->subSecond(),
            'sent_at' => now()->subMinutes(6),
            'attempts' => 0,
        ]);
        $this->assertFalse(app(AdminEmailOtpService::class)->verify($admin, '123456'));
    }
}
