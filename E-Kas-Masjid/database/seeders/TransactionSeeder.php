<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionCorrection;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Transaction::query()->exists()) {
            return;
        }

        $bendahara = User::query()->where('role', User::ROLE_BENDAHARA)->firstOrFail();
        $admin = User::query()->where('role', User::ROLE_ADMINISTRATOR)->firstOrFail();

        $incomeCategories = Category::query()->income()->pluck('id', 'name');
        $expenseCategories = Category::query()->expense()->pluck('id', 'name');

        $now = Carbon::now();

        $records = [
            // 3 months ago
            ['type' => 'pemasukan', 'cat' => 'Infak Jumat', 'amount' => '4250000.00', 'days_ago' => 85, 'desc' => 'Rekap infak salat Jumat pekan pertama', 'status' => 'approved', 'published' => true],
            ['type' => 'pemasukan', 'cat' => 'Kotak Amal', 'amount' => '3180000.00', 'days_ago' => 78, 'desc' => 'Penghitungan kotak amal serambi utama', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Listrik', 'amount' => '1450000.00', 'days_ago' => 75, 'desc' => 'Tagihan listrik PLN masjid bulan lalu', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Air', 'amount' => '480000.00', 'days_ago' => 74, 'desc' => 'Tagihan air PDAM area wudhu dan kamar mandi', 'status' => 'approved', 'published' => true],

            // 2 months ago
            ['type' => 'pemasukan', 'cat' => 'Sumbangan Pembangunan', 'amount' => '8500000.00', 'days_ago' => 55, 'desc' => 'Sumbangan pembangunan kanopi pelataran masjid', 'status' => 'approved', 'published' => true],
            ['type' => 'pemasukan', 'cat' => 'Infak Jumat', 'amount' => '4620000.00', 'days_ago' => 48, 'desc' => 'Infak salat Jumat pertengahan bulan', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Renovasi Masjid', 'amount' => '6200000.00', 'days_ago' => 45, 'desc' => 'Pembelian material dan jasa pemasangan kanopi tahap 1', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Kebersihan', 'amount' => '1200000.00', 'days_ago' => 40, 'desc' => 'Honor petugas kebersihan dan pengadaan cairan pembersih', 'status' => 'approved', 'published' => true],

            // 1 month ago
            ['type' => 'pemasukan', 'cat' => 'Donasi Jamaah', 'amount' => '5500000.00', 'days_ago' => 28, 'desc' => 'Donasi jamaah untuk program kajian akbar bulanan', 'status' => 'approved', 'published' => true],
            ['type' => 'pemasukan', 'cat' => 'Sedekah', 'amount' => '2750000.00', 'days_ago' => 20, 'desc' => 'Sedekah subuh berjamaah pekan ketiga', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Kegiatan Keagamaan', 'amount' => '2400000.00', 'days_ago' => 18, 'desc' => 'Penyelenggaraan kajian tematik dan santunan yatim', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Perlengkapan Ibadah', 'amount' => '1850000.00', 'days_ago' => 14, 'desc' => 'Pengadaan 20 mushaf Al-Quran dan perbaikan mikrofon mimbar', 'status' => 'approved', 'published' => true],

            // Current month
            ['type' => 'pemasukan', 'cat' => 'Infak Jumat', 'amount' => '4890000.00', 'days_ago' => 7, 'desc' => 'Infak salat Jumat pekan ini', 'status' => 'approved', 'published' => true],
            ['type' => 'pemasukan', 'cat' => 'Infak Harian', 'amount' => '1650000.00', 'days_ago' => 4, 'desc' => 'Rekap infak harian kotak masuk utama', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Konsumsi Kegiatan', 'amount' => '750000.00', 'days_ago' => 3, 'desc' => 'Konsumsi pengajian rutin malam Jumat', 'status' => 'approved', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Operasional Masjid', 'amount' => '950000.00', 'days_ago' => 2, 'desc' => 'ATK sekretariat DKM dan perawatan AC ruang utama', 'status' => 'approved', 'published' => true],

            // Pending & Rejected examples
            ['type' => 'pemasukan', 'cat' => 'Zakat', 'amount' => '3200000.00', 'days_ago' => 1, 'desc' => 'Penerimaan zakat mal dari muzakki wilayah timur', 'status' => 'pending', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Listrik', 'amount' => '1520000.00', 'days_ago' => 0, 'desc' => 'Tagihan listrik bulan berjalan (menunggu verifikasi admin)', 'status' => 'pending', 'published' => true],
            ['type' => 'pengeluaran', 'cat' => 'Pengeluaran Lainnya', 'amount' => '600000.00', 'days_ago' => 5, 'desc' => 'Pengajuan pembelian spanduk acara tanpa rincian ukuran', 'status' => 'rejected', 'published' => false, 'rejection_reason' => 'Mohon lampirkan rincian penawaran harga dari percetakan terlebih dahulu.'],
        ];

        $approvedForCorrection = null;

        foreach ($records as $index => $item) {
            $date = $now->copy()->subDays($item['days_ago']);
            $prefix = $item['type'] === 'pemasukan' ? 'KM-IN' : 'KM-OUT';
            $code = sprintf('%s-%s-%04d', $prefix, $date->format('Ymd'), $index + 1);

            $categoryId = $item['type'] === 'pemasukan'
                ? ($incomeCategories[$item['cat']] ?? $incomeCategories->first())
                : ($expenseCategories[$item['cat']] ?? $expenseCategories->first());

            $transaction = Transaction::query()->create([
                'transaction_code' => $code,
                'type' => $item['type'],
                'category_id' => $categoryId,
                'amount' => $item['amount'],
                'transaction_date' => $date->toDateString(),
                'description' => $item['desc'],
                'is_proof_public' => false,
                'is_published' => $item['published'],
                'status' => $item['status'],
                'created_by' => $bendahara->id,
                'approved_by' => $item['status'] !== 'pending' ? $admin->id : null,
                'approved_at' => $item['status'] !== 'pending' ? $date->copy()->addHours(3) : null,
                'rejection_reason' => $item['rejection_reason'] ?? null,
            ]);

            if ($index === 14) {
                $approvedForCorrection = $transaction;
            }

            AuditLog::query()->create([
                'user_id' => $bendahara->id,
                'user_name' => $bendahara->name,
                'activity' => 'transaction.created',
                'object_type' => Transaction::class,
                'object_id' => $transaction->id,
                'new_values' => [
                    'transaction_code' => $transaction->transaction_code,
                    'type' => $transaction->type,
                    'amount' => $transaction->amount,
                    'status' => Transaction::STATUS_PENDING,
                ],
                'ip_address' => '127.0.0.1',
                'created_at' => $date,
            ]);

            if ($item['status'] === 'approved') {
                AuditLog::query()->create([
                    'user_id' => $admin->id,
                    'user_name' => $admin->name,
                    'activity' => 'transaction.approved',
                    'object_type' => Transaction::class,
                    'object_id' => $transaction->id,
                    'old_values' => ['status' => Transaction::STATUS_PENDING],
                    'new_values' => ['status' => Transaction::STATUS_APPROVED],
                    'ip_address' => '127.0.0.1',
                    'created_at' => $date->copy()->addHours(3),
                ]);
            } elseif ($item['status'] === 'rejected') {
                AuditLog::query()->create([
                    'user_id' => $admin->id,
                    'user_name' => $admin->name,
                    'activity' => 'transaction.rejected',
                    'object_type' => Transaction::class,
                    'object_id' => $transaction->id,
                    'old_values' => ['status' => Transaction::STATUS_PENDING],
                    'new_values' => ['status' => Transaction::STATUS_REJECTED],
                    'reason' => $item['rejection_reason'] ?? null,
                    'ip_address' => '127.0.0.1',
                    'created_at' => $date->copy()->addHours(3),
                ]);
            }
        }

        if ($approvedForCorrection) {
            $correction = TransactionCorrection::query()->create([
                'transaction_id' => $approvedForCorrection->id,
                'requested_by' => $bendahara->id,
                'old_values' => [
                    'amount' => $approvedForCorrection->amount,
                    'description' => $approvedForCorrection->description,
                    'transaction_date' => $approvedForCorrection->transaction_date->toDateString(),
                    'category_id' => $approvedForCorrection->category_id,
                ],
                'new_values' => [
                    'amount' => '825000.00',
                    'description' => 'Konsumsi pengajian rutin malam Jumat dan tambahan air mineral jamaah',
                    'transaction_date' => $approvedForCorrection->transaction_date->toDateString(),
                    'category_id' => $approvedForCorrection->category_id,
                ],
                'reason' => 'Penyesuaian nominal nota tambahan air mineral dus dari vendor konsumsi.',
                'status' => TransactionCorrection::STATUS_PENDING,
            ]);

            AuditLog::query()->create([
                'user_id' => $bendahara->id,
                'user_name' => $bendahara->name,
                'activity' => 'correction.requested',
                'object_type' => TransactionCorrection::class,
                'object_id' => $correction->id,
                'old_values' => $correction->old_values,
                'new_values' => $correction->new_values,
                'reason' => $correction->reason,
                'ip_address' => '127.0.0.1',
                'created_at' => $now->copy()->subHours(5),
            ]);
        }
    }
}
