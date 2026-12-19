@extends('layouts.public', ['title' => 'Daftar Akun Jamaah'])

@section('content')
<div class="mx-auto max-w-md py-6">
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-7 shadow-sm">
        <div class="mb-6 text-center">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Pendaftaran Akun Jamaah</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Akses portal transparansi keuangan dan unduh laporan PDF</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Nomor HP (Opsional)</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required minlength="10"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                    Minimal 10 karakter, kombinasi huruf besar/kecil, angka, dan simbol.
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
            </div>

            <div>
                <label for="captcha" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">CAPTCHA: Berapa hasil {{ session('security.captcha_question') }}?</label>
                <input id="captcha" name="captcha" type="number" inputmode="numeric" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" placeholder="Masukkan hasil penjumlahan">
                @error('captcha') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-start gap-2 text-xs text-slate-600 dark:text-slate-300">
                <input type="checkbox" name="consent" value="1" required @checked(old('consent'))
                    class="mt-0.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span>
                    Saya menyetujui
                    <a href="{{ route('privacy') }}" target="_blank" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">kebijakan privasi</a>
                    dan pengelolaan data untuk keperluan transparansi kas masjid.
                </span>
            </label>

            <button type="submit"
                class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500 dark:text-slate-400">
            Sudah memiliki akun?
            <a href="{{ route('login.role', ['role' => 'jamaah']) }}" class="font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Masuk sebagai Jamaah</a>
        </p>
    </div>
</div>
@endsection
