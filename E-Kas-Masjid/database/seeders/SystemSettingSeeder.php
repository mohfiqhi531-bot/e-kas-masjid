<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'mosque_name',
                'value' => 'Masjid Agung Al-Ikhlas',
                'type' => 'string',
                'description' => 'Nama resmi masjid yang ditampilkan pada dashboard dan laporan PDF.',
            ],
            [
                'key' => 'mosque_address',
                'value' => 'Jl. Raya Cendekia No. 45, Kota Nusantara',
                'type' => 'string',
                'description' => 'Alamat lengkap masjid untuk kop laporan keuangan.',
            ],
            [
                'key' => 'initial_balance',
                'value' => '25000000.00',
                'type' => 'decimal',
                'description' => 'Saldo awal kas masjid sebelum pencatatan transaksi di sistem.',
            ],
            [
                'key' => 'bendahara_can_manage_categories',
                'value' => '0',
                'type' => 'boolean',
                'description' => 'Izinkan bendahara mengelola kategori pemasukan dan pengeluaran.',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
