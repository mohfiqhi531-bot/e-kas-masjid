<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class SessionSecurityTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_idle_timeout_mengakhiri_sesi(): void
    {
        $user = $this->makeUser(User::ROLE_ADMINISTRATOR);

        $this->actingAs($user)
            ->withSession([
                'auth.login_at' => now()->timestamp,
                'auth.last_activity' => now()->subSeconds(901)->timestamp,
            ])
            ->get('/admin/dashboard')
            ->assertRedirect(route('login.role', ['role' => 'admin']))
            ->assertSessionHas('session_expired');

        $this->assertGuest();
    }

    public function test_absolute_timeout_mengakhiri_sesi_walau_aktif(): void
    {
        $user = $this->makeUser(User::ROLE_BENDAHARA);

        $this->actingAs($user)
            ->withSession([
                'auth.login_at' => now()->subSeconds(28801)->timestamp,
                'auth.last_activity' => now()->timestamp,
            ])
            ->get('/bendahara/dashboard')
            ->assertRedirect(route('login.role', ['role' => 'bendahara']))
            ->assertSessionHas('session_expired');

        $this->assertGuest();
    }

    public function test_keep_alive_memperbarui_last_activity(): void
    {
        $user = $this->makeUser(User::ROLE_ADMINISTRATOR);

        $this->actingAs($user)
            ->withSession([
                'auth.login_at' => now()->timestamp,
                'auth.last_activity' => now()->subSeconds(500)->timestamp,
            ])
            ->postJson('/session/keep-alive')
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertGreaterThanOrEqual(
            now()->subSeconds(2)->timestamp,
            (int) session('auth.last_activity')
        );
    }

    public function test_keep_alive_menolak_sesi_yang_sudah_idle(): void
    {
        $user = $this->makeUser(User::ROLE_ADMINISTRATOR);

        $this->actingAs($user)
            ->withSession([
                'auth.login_at' => now()->timestamp,
                'auth.last_activity' => now()->subSeconds(901)->timestamp,
            ])
            ->postJson('/session/keep-alive')
            ->assertStatus(401)
            ->assertJson(['ok' => false, 'reason' => 'idle_timeout']);

        $this->assertGuest();
    }

    public function test_sesi_lama_diputus_saat_login_di_perangkat_lain(): void
    {
        $user = $this->makeUser(User::ROLE_ADMINISTRATOR, [
            'active_session_id' => 'sesi-perangkat-lain',
        ]);

        $this->actingAs($user)
            ->withSession([
                'auth.login_at' => now()->timestamp,
                'auth.last_activity' => now()->timestamp,
            ])
            ->get('/admin/dashboard')
            ->assertRedirect(route('login.role', ['role' => 'admin']))
            ->assertSessionHas('session_revoked');

        $this->assertGuest();
    }

    public function test_sesi_tanpa_penanda_diikat_ke_sesi_saat_ini(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH);

        $this->actingAs($user)
            ->withSession([
                'auth.login_at' => now()->timestamp,
                'auth.last_activity' => now()->timestamp,
            ])
            ->get('/jamaah/dashboard')
            ->assertOk();

        $this->assertNull($user->fresh()->active_session_id);
    }
}
