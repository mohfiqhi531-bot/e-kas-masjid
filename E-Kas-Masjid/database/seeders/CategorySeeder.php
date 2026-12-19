<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMINISTRATOR)->first();

        $incomeCategories = [
            ['name' => 'Infak Jumat', 'description' => 'Penerimaan infak rutin jamaah pada pelaksanaan salat Jumat.'],
            ['name' => 'Infak Harian', 'description' => 'Penerimaan infak harian dari jamaah masjid.'],
            ['name' => 'Sedekah', 'description' => 'Penerimaan sedekah umum dari donatur dan jamaah.'],
            ['name' => 'Zakat', 'description' => 'Penyaluran dan penerimaan zakat mal maupun fitrah.'],
            ['name' => 'Donasi Jamaah', 'description' => 'Donasi khusus dari jamaah untuk program masjid.'],
            ['name' => 'Sumbangan Pembangunan', 'description' => 'Dana sumbangan untuk renovasi dan pembangunan fasilitas masjid.'],
            ['name' => 'Kotak Amal', 'description' => 'Rekapitulasi penghitungan kotak amal masjid.'],
            ['name' => 'Pendapatan Lainnya', 'description' => 'Pemasukan sah lainnya untuk kas masjid.'],
        ];

        $expenseCategories = [
            ['name' => 'Listrik', 'description' => 'Pembayaran tagihan listrik bulanan masjid.'],
            ['name' => 'Air', 'description' => 'Pembayaran tagihan air bersih dan PDAM masjid.'],
            ['name' => 'Kebersihan', 'description' => 'Biaya perlengkapan kebersihan dan honor petugas kebersihan.'],
            ['name' => 'Renovasi Masjid', 'description' => 'Pengeluaran perbaikan, pemeliharaan, dan renovasi bangunan.'],
            ['name' => 'Kegiatan Keagamaan', 'description' => 'Biaya kajian, pengajian, PHBI, dan kegiatan dakwah.'],
            ['name' => 'Operasional Masjid', 'description' => 'Biaya operasional rutin dan administrasi DKM.'],
            ['name' => 'Perlengkapan Ibadah', 'description' => 'Pengadaan sajadah, mukena, Al-Quran, dan sound system.'],
            ['name' => 'Konsumsi Kegiatan', 'description' => 'Konsumsi jamaah untuk kajian, buka puasa, dan rapat DKM.'],
            ['name' => 'Pengeluaran Lainnya', 'description' => 'Pengeluaran operasional lain yang disetujui pengurus.'],
        ];

        foreach ($incomeCategories as $cat) {
            Category::query()->updateOrCreate(
                ['name' => $cat['name'], 'type' => Category::TYPE_PEMASUKAN],
                [
                    'description' => $cat['description'],
                    'is_active' => true,
                    'created_by' => $admin?->id,
                ]
            );
        }

        foreach ($expenseCategories as $cat) {
            Category::query()->updateOrCreate(
                ['name' => $cat['name'], 'type' => Category::TYPE_PENGELUARAN],
                [
                    'description' => $cat['description'],
                    'is_active' => true,
                    'created_by' => $admin?->id,
                ]
            );
        }
    }
}
