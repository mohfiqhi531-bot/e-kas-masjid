@extends('layouts.public', ['title' => 'Lupa Kata Sandi'])

@section('content')
<div class="mx-auto max-w-md py-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-6 text-center">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Lupa Kata Sandi</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.
            </p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-emerald-600 focus:ring-emerald-600/20"
                    placeholder="nama@contoh.com">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                Kirim Tautan Reset
            </button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500 dark:text-slate-400">
            <a href="{{ route('login.role', ['role' => 'jamaah']) }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Kembali ke halaman masuk</a>
        </p>
    </div>
</div>
@endsection
