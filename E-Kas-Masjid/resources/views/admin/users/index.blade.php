@extends('layouts.admin', ['title' => 'Manajemen Pengguna', 'pageTitle' => 'Manajemen Pengguna & Hak Akses'])

@section('content')
<div class="space-y-6">
    <!-- Tambah Pengguna -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Tambah Pengguna Baru</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Role *</label>
                <select name="role" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    <option value="jamaah">Jamaah</option>
                    <option value="bendahara">Bendahara</option>
                    <option value="administrator">Administrator</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Password *</label>
                <input type="password" name="password" required minlength="10" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Tambah Pengguna
                </button>
            </div>
        </form>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
            <select name="role" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
                <option value="">Semua Role</option>
                <option value="administrator" @selected(request('role') === 'administrator')>Administrator</option>
                <option value="bendahara" @selected(request('role') === 'bendahara')>Bendahara</option>
                <option value="jamaah" @selected(request('role') === 'jamaah')>Jamaah</option>
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 dark:bg-slate-700 px-4 py-2 text-xs font-semibold text-white">Filter</button>
        </div>
    </form>

    <!-- Daftar Pengguna -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Nama</th>
                        <th class="px-5 py-3 text-left">Email / HP</th>
                        <th class="px-5 py-3 text-left">Role</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3 font-semibold text-slate-900 dark:text-white">{{ $u->name }}</td>
                            <td class="px-5 py-3 text-xs text-slate-600 dark:text-slate-300">
                                <div>{{ $u->email }}</div>
                                @if($u->phone)<div class="text-slate-400">{{ $u->phone }}</div>@endif
                            </td>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('admin.users.update-role', $u) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs">
                                        <option value="jamaah" @selected($u->role === 'jamaah')>Jamaah</option>
                                        <option value="bendahara" @selected($u->role === 'bendahara')>Bendahara</option>
                                        <option value="administrator" @selected($u->role === 'administrator')>Administrator</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold {{ $u->is_active ? 'text-rose-600 hover:underline' : 'text-emerald-700 hover:underline' }}">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6"><x-empty-state title="Tidak ada pengguna" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
