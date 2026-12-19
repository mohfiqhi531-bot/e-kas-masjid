<div class="space-y-6">
    <!-- Filter -->
    <form method="GET" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode atau keterangan..."
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Jenis</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="pemasukan" @selected(request('type') === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected(request('type') === 'pengeluaran')>Pengeluaran</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) request('category_id') === $cat->id)>{{ $cat->name }} ({{ ucfirst($cat->type) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Sampai</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Filter</button>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        @if($transactions->isEmpty())
            <div class="p-6">
                <x-empty-state title="Tidak ada transaksi ditemukan" description="Coba ubah filter tanggal atau kategori pencarian Anda." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-left">Kode</th>
                            <th class="px-6 py-3 text-left">Kategori</th>
                            <th class="px-6 py-3 text-left">Keterangan</th>
                            <th class="px-6 py-3 text-left">Jenis</th>
                            <th class="px-6 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($transactions as $tx)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-600 dark:text-slate-300">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                    <a href="{{ route($detailRoute, $tx) }}" class="hover:underline">{{ $tx->transaction_code }}</a>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5">{{ $tx->category->name }}</td>
                                <td class="px-6 py-3.5 max-w-md truncate text-slate-600 dark:text-slate-300">{{ $tx->description }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5"><x-status-badge :status="$tx->type" /></td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold {{ $tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
