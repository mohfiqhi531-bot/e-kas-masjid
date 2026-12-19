<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_login_dibatasi_setelah_lima_kegagalan(): void
    {
        $user = $this->makeUser(User::ROLE_JAMAAH);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/login/jamaah', [
                'email' => $user->email,
                'password' => 'salah-terus', 'captcha' => '10',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/login/jamaah', [
            'email' => $user->email,
            'password' => 'salah-terus', 'captcha' => '10',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak',
            (string) session('errors')->first('email')
        );
    }

    public function test_registrasi_dibatasi_per_ip(): void
    {
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $this->post('/register', [])->assertRedirect();
        }

        $this->post('/register', [])->assertStatus(429);
    }
}
