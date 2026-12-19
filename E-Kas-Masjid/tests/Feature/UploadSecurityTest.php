<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class UploadSecurityTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    private function pngFile(string $name = 'bukti.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(self::PNG_1X1));
    }

    private function pdfFile(string $name = 'bukti.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF"
        );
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

    private function makeApprovedTransaction(
        User $bendahara,
        User $admin,
        Category $category,
        array $overrides = []
    ): Transaction {
        return Transaction::query()->create(array_merge([
            'transaction_code' => 'KM-IN-TEST-'.uniqid(),
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => 100000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Transaksi untuk pengujian bukti',
            'proof_path' => 'transaction-proofs/test.png',
            'proof_original_name' => 'test.png',
            'proof_mime_type' => 'image/png',
            'is_proof_public' => false,
            'is_published' => true,
            'status' => Transaction::STATUS_APPROVED,
            'created_by' => $bendahara->id,
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ], $overrides));
    }

    public function test_upload_png_valid_disimpan_dengan_ekstensi_server_side(): void
    {
        Storage::fake('local');

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $response = $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => 150000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Infaq Jumat untuk pengujian upload',
            'is_published' => '1',
            'is_proof_public' => '0',
            'proof' => $this->pngFile(),
        ]);

        $transaction = Transaction::query()->latest('id')->firstOrFail();

        $response->assertRedirect(route('transactions.show', $transaction));

        $this->assertNotNull($transaction->proof_path);
        $this->assertStringEndsWith('.png', $transaction->proof_path);
        $this->assertSame('image/png', $transaction->proof_mime_type);
        Storage::disk('local')->assertExists($transaction->proof_path);
    }

    public function test_pdf_palsu_ditolak(): void
    {
        Storage::fake('local');

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => 150000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Percobaan upload file palsu',
            'is_published' => '1',
            'is_proof_public' => '0',
            'proof' => UploadedFile::fake()->createWithContent('evil.pdf', 'bukan pdf sebenarnya'),
        ])->assertSessionHasErrors('proof');
    }

    public function test_pdf_valid_diterima(): void
    {
        Storage::fake('local');

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $response = $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => 150000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Infaq dengan bukti PDF valid',
            'is_published' => '1',
            'is_proof_public' => '0',
            'proof' => $this->pdfFile(),
        ]);

        $transaction = Transaction::query()->latest('id')->firstOrFail();

        $response->assertRedirect(route('transactions.show', $transaction));

        $this->assertStringEndsWith('.pdf', $transaction->proof_path);
        $this->assertSame('application/pdf', $transaction->proof_mime_type);
    }

    public function test_dimensi_gambar_berlebih_ditolak(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('Ekstensi GD tidak tersedia.');
        }

        Storage::fake('local');

        $path = tempnam(sys_get_temp_dir(), 'wide').'.png';
        $image = imagecreatetruecolor(4100, 10);
        imagepng($image, $path);
        imagedestroy($image);

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $category = $this->makeCategory($bendahara);

        $this->actingAs($bendahara)->post('/transaksi', [
            'type' => Transaction::TYPE_PEMASUKAN,
            'category_id' => $category->id,
            'amount' => 150000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Gambar dengan dimensi berlebihan',
            'is_published' => '1',
            'is_proof_public' => '0',
            'proof' => new UploadedFile($path, 'wide.png', 'image/png', null, true),
        ])->assertSessionHasErrors('proof');

        @unlink($path);
    }

    public function test_url_bukti_wajib_bertanda_tangan(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transaction-proofs/test.png', base64_decode(self::PNG_1X1));

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $admin = $this->makeUser(User::ROLE_ADMINISTRATOR);
        $category = $this->makeCategory($bendahara);
        $transaction = $this->makeApprovedTransaction($bendahara, $admin, $category);

        $this->get(route('transactions.proof.signed', ['id' => $transaction->id]))
            ->assertForbidden();
    }

    public function test_bukti_publik_butuh_login_atau_konfigurasi_khusus(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transaction-proofs/test.png', base64_decode(self::PNG_1X1));

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $admin = $this->makeUser(User::ROLE_ADMINISTRATOR);
        $jamaah = $this->makeUser(User::ROLE_JAMAAH);
        $category = $this->makeCategory($bendahara);
        $transaction = $this->makeApprovedTransaction($bendahara, $admin, $category, [
            'is_proof_public' => true,
        ]);

        $signedUrl = URL::temporarySignedRoute(
            'transactions.proof.signed',
            now()->addMinutes(10),
            ['id' => $transaction->id]
        );

        config(['security.privacy.allow_public_proof' => false]);
        $this->get($signedUrl)->assertForbidden();

        config(['security.privacy.allow_public_proof' => true]);
        $this->get($signedUrl)->assertOk();
    }

    public function test_bukti_non_publik_hanya_untuk_pengguna_berhak(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transaction-proofs/test.png', base64_decode(self::PNG_1X1));

        $bendahara = $this->makeUser(User::ROLE_BENDAHARA);
        $admin = $this->makeUser(User::ROLE_ADMINISTRATOR);
        $jamaah = $this->makeUser(User::ROLE_JAMAAH);
        $category = $this->makeCategory($bendahara);
        $transaction = $this->makeApprovedTransaction($bendahara, $admin, $category, [
            'is_proof_public' => false,
        ]);

        $signedUrl = URL::temporarySignedRoute(
            'transactions.proof.signed',
            now()->addMinutes(10),
            ['id' => $transaction->id]
        );

        $this->actingAs($jamaah)->get($signedUrl)->assertForbidden();
        $this->actingAs($admin)->get($signedUrl)->assertOk();
    }
}
