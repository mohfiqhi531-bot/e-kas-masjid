@extends('layouts.public', ['title' => $portal['title'] . ' - E-Kas Masjid'])

@section('content')
<div class="mx-auto max-w-md py-6">
    <a href="{{ route('public.home') }}"
        class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12l7.5-7.5M3 12h18" />
        </svg>
        Kembali ke beranda
    </a>

    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl text-white shadow-sm {{ $portal['icon_bg'] }}">
                @if ($portal['icon'] === 'wallet')
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5A2.5 2.5 0 015.5 7H19a1 1 0 011 1v9a2 2 0 01-2 2H6a3 3 0 01-3-3V9.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 13h2M3 10h17" />
                    </svg>
                @elseif ($portal['icon'] === 'shield')
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10" />
                    </svg>
                @else
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0116 0" />
                    </svg>
                @endif
            </div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $portal['title'] }}</h1>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $portal['subtitle'] }}</p>
        </div>

        <form method="POST" action="{{ route('login.role.attempt', ['role' => $portal['slug']]) }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white {{ $portal['input_focus'] }}"
                    placeholder="nama@contoh.com">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white {{ $portal['input_focus'] }}"
                    placeholder="Masukkan kata sandi">
            </div>

            <div>
                <label for="captcha" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">CAPTCHA: Berapa hasil {{ session('security.captcha_question') }}?</label>
                <input id="captcha" name="captcha" type="number" inputmode="numeric" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white" placeholder="Masukkan hasil penjumlahan">
                @error('captcha') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 focus:ring-2 {{ $portal['input_focus'] }}">
                    Ingat saya
                </label>
                @if ($portal['role'] === \App\Models\User::ROLE_JAMAAH)
                    <a href="{{ route('register') }}" class="font-semibold {{ $portal['link'] }} hover:underline">Daftar Akun Jamaah</a>
                @endif
            </div>

            <button type="submit"
                class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus:ring-2 {{ $portal['button'] }}">
                Masuk sebagai {{ $portal['label'] }}
            </button>
        </form>

        @if (config('security.privacy.show_demo_credentials') && isset($portal['demo']))
            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs dark:border-slate-800 dark:bg-slate-800/60">
                <p class="mb-2 font-semibold text-slate-700 dark:text-slate-200">Akun demo (seeder):</p>
                <p class="text-slate-600 dark:text-slate-300">
                    <span class="font-semibold">{{ $portal['label'] }}:</span>
                    {{ $portal['demo']['email'] }} / {{ $portal['demo']['password'] }}
                </p>
            </div>
        @endif

        @php
            $otherDoors = collect([
                ['slug' => 'jamaah', 'label' => 'Jamaah', 'class' => 'border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-800 dark:text-emerald-400 dark:hover:bg-emerald-950/40'],
                ['slug' => 'bendahara', 'label' => 'Bendahara', 'class' => 'border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400 dark:hover:bg-sky-950/40'],
                ['slug' => 'admin', 'label' => 'Admin', 'class' => 'border-violet-200 text-violet-700 hover:bg-violet-50 dark:border-violet-800 dark:text-violet-400 dark:hover:bg-violet-950/40'],
            ])->reject(fn (array $door): bool => $door['slug'] === $portal['slug']);
        @endphp

        <div class="mt-6 border-t border-slate-200 pt-4 dark:border-slate-800">
            <p class="mb-2 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                Pintu masuk lain
            </p>
            <div class="flex flex-wrap justify-center gap-2">
                @foreach ($otherDoors as $door)
                    <a href="{{ route('login.role', ['role' => $door['slug']]) }}"
                        class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition {{ $door['class'] }}">
                        {{ $door['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-slate-500 dark:text-slate-400">
            <a href="{{ route('public.home') }}" class="font-semibold {{ $portal['link'] }} hover:underline">Kembali ke beranda</a>
        </p>
    </div>
</div>
@endsection
