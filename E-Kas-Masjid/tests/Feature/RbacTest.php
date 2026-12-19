<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_jamaah_tidak_bisa_mengakses_area_bendahara(): void
    {
        $jamaah = $this->makeUser(User::ROLE_JAMAAH);

        $this->actingAs($jamaah)
            ->get('/transaksi')
            ->assertForbidden();
    }

    public function test_bendahara_tidak_bisa_mengakses_area_admin(): void
    {
        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);

        $this->actingAs($bendahara)
            ->get('/admin/pengguna')
            ->assertForbidden();
    }

    public function test_admin_bisa_mengakses_manajemen_pengguna(): void
    {
        $admin = $this->makeUser(User::ROLE_ADMINISTRATOR);

        $this->actingAs($admin)
            ->get('/admin/pengguna')
            ->assertOk();
    }

    public function test_akun_nonaktif_langsung_dikeluarkan_dari_sesi(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH, ['is_active' => false]);

        $this->actingAs($user)
            ->get('/jamaah/dashboard')
            ->assertRedirect(route('login.role', ['role' => 'jamaah']));

        $this->assertGuest();
    }
}
