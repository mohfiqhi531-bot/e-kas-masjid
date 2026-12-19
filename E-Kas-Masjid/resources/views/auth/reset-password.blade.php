@extends('layouts.public', ['title' => 'Reset Kata Sandi'])

@section('content')
<div class="mx-auto max-w-md py-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-6 text-center">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Buat Kata Sandi Baru</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Minimal 10 karakter, kombinasi huruf besar/kecil, angka, dan simbol.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-emerald-600 focus:ring-emerald-600/20">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Kata Sandi Baru</label>
                <input id="password" name="password" type="password" required minlength="10"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-emerald-600 focus:ring-emerald-600/20">
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-emerald-600 focus:ring-emerald-600/20">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</div>
@endsection
