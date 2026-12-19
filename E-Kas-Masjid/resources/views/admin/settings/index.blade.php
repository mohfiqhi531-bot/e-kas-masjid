@extends('layouts.admin', ['title' => 'Konfigurasi Sistem', 'pageTitle' => 'Pengaturan Sistem E-Kas Masjid'])

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <form method="POST" action="{{ route('admin.settings.update') }}"
          class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Nama Masjid <span class="text-rose-500">*</span></label>
            <input type="text" name="mosque_name" value="{{ old('mosque_name', $settings['mosque_name']) }}" required
                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Alamat Masjid</label>
            <textarea name="mosque_address" rows="2"
                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">{{ old('mosque_address', $settings['mosque_address']) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Saldo Awal Kas (Rp) <span class="text-rose-500">*</span></label>
            <input type="number" name="initial_balance" value="{{ old('initial_balance', (float) $settings['initial_balance']) }}" min="0" step="0.01" required
                   class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
        </div>

        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/50 p-4 border border-slate-200 dark:border-slate-800">
            <label class="inline-flex items-start gap-2.5 text-xs text-slate-700 dark:text-slate-300 cursor-pointer">
                <input type="hidden" name="bendahara_can_manage_categories" value="0">
                <input type="checkbox" name="bendahara_can_manage_categories" value="1" @checked(old('bendahara_can_manage_categories', $settings['bendahara_can_manage_categories'])) class="mt-0.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                <span>
                    <strong class="block font-semibold text-slate-900 dark:text-white">Izinkan Bendahara Mengelola Kategori Kas</strong>
                    Jika diaktifkan, Bendahara dapat menambah dan mengubah kategori pemasukan/pengeluaran.
                </span>
            </label>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                Simpan Konfigurasi
            </button>
        </div>
    </form>
</div>
@endsection
