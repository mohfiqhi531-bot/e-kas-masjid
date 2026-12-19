<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RoleLoginTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, bool $active = true): User
    {
        return User::query()->create([
            'name' => 'User '.$role,
            'email' => $role.'@example.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => $active,
        ]);
    }

    public function test_halaman_login_dialihkan_ke_beranda(): void
    {
        $this->get('/login')->assertRedirect(route('public.home'));
    }

    public function test_setiap_pintu_role_dapat_dibuka(): void
    {
        foreach (['jamaah', 'bendahara', 'admin'] as $slug) {
            $this->get('/login/'.$slug)->assertOk();
        }
    }

    public function test_pintu_role_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/login/operator')->assertNotFound();
    }

    public function test_setiap_role_berhasil_login_di_pintunya_sendiri(): void
    {
        $expected = [
            User::ROLE_JAMAAH => 'jamaah.dashboard',
            User::ROLE_BENDAHARA => 'bendahara.dashboard',
            User::ROLE_ADMINISTRATOR => 'admin.dashboard',
        ];

        $slugs = [
            User::ROLE_JAMAAH => 'jamaah',
            User::ROLE_BENDAHARA => 'bendahara',
            User::ROLE_ADMINISTRATOR => 'admin',
        ];

        Mail::fake();
        foreach ($expected as $role => $dashboard) {
            $user = $this->makeUser($role);

            $response = $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])
                ->post('/login/'.$slugs[$role], [
                    'email' => $user->email, 'password' => 'password123', 'captcha' => '10',
                ]);
            $response->assertRedirect($role === User::ROLE_ADMINISTRATOR ? route('admin.otp.challenge') : route($dashboard));

            $this->assertAuthenticatedAs($user);

            $this->post('/logout');
        }
    }

    public function test_login_di_pintu_role_lain_ditolak(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH);

        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->from('/login/bendahara')
            ->post('/login/bendahara', [
                'email' => $user->email,
                'password' => 'password123',
                'captcha' => '10',
            ])
            ->assertRedirect('/login/bendahara')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH, active: false);

        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->from('/login/jamaah')
            ->post('/login/jamaah', [
                'email' => $user->email,
                'password' => 'password123',
                'captcha' => '10',
            ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_kredensial_salah_ditolak(): void
    {
        $user = $this->makeUser(User::ROLE_ADMINISTRATOR);

        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->from('/login/admin')
            ->post('/login/admin', [
                'email' => $user->email,
                'password' => 'kata-sandi-salah',
                'captcha' => '10',
            ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pengguna_yang_sudah_login_diarahkan_ke_dashboard_sesuai_role(): void
    {
        $user = $this->makeUser(User::ROLE_BENDAHARA);

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect(route('bendahara.dashboard'));
    }
}
