<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class InputValidationTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_kata_sandi_lemah_ditolak_saat_registrasi(): void
    {
        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '081234567890',
            'password' => 'lemah',
            'password_confirmation' => 'lemah',
            'consent' => '1',
            'captcha' => '10',
        ])->assertSessionHasErrors('password');
    }

    public function test_persetujuan_privasi_wajib(): void
    {
        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi2@example.test',
            'phone' => '081234567890',
            'password' => 'KuatSekali1!',
            'password_confirmation' => 'KuatSekali1!',
            'captcha' => '10',
        ])->assertSessionHasErrors('consent');
    }

    public function test_role_tidak_bisa_dipaksa_dari_form_registrasi(): void
    {
        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi3@example.test',
            'phone' => '081234567890',
            'password' => 'KuatSekali1!',
            'password_confirmation' => 'KuatSekali1!',
            'consent' => '1',
            'role' => User::ROLE_ADMINISTRATOR,
            'captcha' => '10',
        ])->assertRedirect(route('jamaah.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi3@example.test',
            'role' => User::ROLE_JAMAAH,
        ]);
    }

    public function test_email_login_tidak_valid_ditolak(): void
    {
        $this->withSession(['security.captcha_answer' => 10, 'security.captcha_question' => '5 + 5'])->post('/login/jamaah', [
            'email' => 'bukan-email',
            'password' => 'password123',
            'captcha' => '10',
        ])->assertSessionHasErrors('email');
    }

    public function test_transaksi_tanggal_masa_depan_ditolak(): void
    {
        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => 100000,
            'transaction_date' => now()->addDay()->toDateString(),
            'description' => 'Transaksi masa depan',
            'is_published' => '1',
            'is_proof_public' => '0',
        ])->assertSessionHasErrors('transaction_date');
    }

    public function test_kategori_harus_sesuai_jenis_transaksi(): void
    {
        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PENGELUARAN,
            'category_id' => $category->id,
            'amount' => 100000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Kategori tidak cocok',
            'is_published' => '1',
            'is_proof_public' => '0',
        ])->assertSessionHasErrors('category_id');
    }

    public function test_nominal_negatif_ditolak(): void
    {
        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => -100,
            'transaction_date' => now()->toDateString(),
            'description' => 'Nominal negatif',
            'is_published' => '1',
            'is_proof_public' => '0',
        ])->assertSessionHasErrors('amount');
    }

    private function makeCategory(User $creator): Category
    {
        return Category::query()->create([
            'name' => 'Infaq',
            'type' => Category::TYPE_PEMASUKAN,
            'is_active' => true,
            'created_by' => $creator->id,
        ]);
    }
}
