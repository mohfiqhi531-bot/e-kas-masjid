@extends(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Daftar Transaksi', 'pageTitle' => 'Manajemen Transaksi Kas'])

@section('content')
<div class="space-y-6">
    <!-- Header & Action -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Seluruh Transaksi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola pencatatan, filter status, dan pantau persetujuan transaksi kas masjid.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->isAdministrator())
                <a href="{{ route('transactions.index', array_merge(request()->except('page', 'trashed'), ['trashed' => request()->boolean('trashed') ? null : 1])) }}"
                   class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ request()->boolean('trashed') ? 'border-amber-500 bg-amber-50 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300' : 'border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                    {{ request()->boolean('trashed') ? 'Kembali ke Transaksi Aktif' : 'Lihat Arsip Terhapus' }}
                </a>
            @endif
            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Catat Transaksi
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('transactions.index') }}" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        @if(request()->boolean('trashed'))
            <input type="hidden" name="trashed" value="1">
        @endif
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Cari Kode / Keterangan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: TRX-2026 atau Infaq..."
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Jenis</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="pemasukan" @selected(request('type') === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected(request('type') === 'pengeluaran')>Pengeluaran</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu (Pending)</option>
                    <option value="approved" @selected(request('status') === 'approved')>Disetujui (Approved)</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak (Rejected)</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }} ({{ ucfirst($category->type) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Filter
                </button>
                <a href="{{ route('transactions.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Reset
                </a>
            </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-4 pt-3 border-t border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-500">Dari:</span>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs">
                <span class="text-slate-500">s/d</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300 cursor-pointer">
                <input type="checkbox" name="mine" value="1" @checked(request()->boolean('mine')) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                Hanya transaksi yang saya catat
            </label>
        </div>
    </form>

    <!-- Table -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Kode</th>
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-left">Keterangan</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-right">Nominal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-600 dark:text-slate-300">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                                    {{ $tx->transaction_code }}
                                </a>
                                @if($tx->pending_corrections_count > 0)
                                    <span class="ml-1 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800">
                                        {{ $tx->pending_corrections_count }} Koreksi
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <span class="font-medium text-slate-900 dark:text-white">{{ $tx->category?->name ?? '-' }}</span>
                            </td>
                            <td class="px-5 py-3 max-w-xs truncate text-slate-600 dark:text-slate-300">{{ $tx->description }}</td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <x-status-badge :status="$tx->status" />
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-semibold {{ $tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-xs font-semibold space-x-2">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="text-emerald-700 dark:text-emerald-400 hover:underline">Detail</a>
                                @if($tx->isPending() && (auth()->user()->isAdministrator() || $tx->created_by === auth()->id()))
                                    <a href="{{ route('transactions.edit', $tx) }}" class="text-amber-600 dark:text-amber-400 hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6">
                                <x-empty-state title="Tidak ada transaksi ditemukan" description="Coba ubah kata kunci pencarian atau filter Anda." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
