@extends('layouts.bendahara', ['title' => 'Dashboard Bendahara', 'pageTitle' => 'Dashboard Workspace Bendahara'])

@section('content')
<div class="space-y-6">
    <!-- Quick Action Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Ringkasan Keuangan Masjid</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Pantau saldo kas, status persetujuan transaksi, dan pengajuan koreksi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Catat Transaksi Baru
            </a>
            <a href="{{ route('reports.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                Lihat Laporan
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Saldo Kas Saat Ini" :value="'Rp ' . number_format($summary['current_balance'], 0, ',', '.')" subtext="Berdasarkan transaksi Approved" tone="emerald" />
        <x-stat-card label="Total Pemasukan" :value="'Rp ' . number_format($summary['total_income'], 0, ',', '.')" subtext="Akumulasi pemasukan Approved" tone="green" />
        <x-stat-card label="Total Pengeluaran" :value="'Rp ' . number_format($summary['total_expense'], 0, ',', '.')" subtext="Akumulasi pengeluaran Approved" tone="red" />
        <x-stat-card label="Menunggu Persetujuan" :value="$counts['pending']" :subtext="$counts['pending_corrections'] . ' koreksi pending • ' . $counts['rejected'] . ' ditolak'" tone="gold" />
    </div>

    <!-- Status Badges Ringkas -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Transaksi Pending</span>
            <p class="mt-1 text-xl font-bold text-amber-600 dark:text-amber-400">{{ $counts['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Transaksi Disetujui</span>
            <p class="mt-1 text-xl font-bold text-emerald-700 dark:text-emerald-400">{{ $counts['approved'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Transaksi Ditolak</span>
            <p class="mt-1 text-xl font-bold text-rose-600 dark:text-rose-400">{{ $counts['rejected'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Koreksi Pending</span>
            <p class="mt-1 text-xl font-bold text-slate-900 dark:text-white">{{ $counts['pending_corrections'] }}</p>
        </div>
    </div>

    <!-- Grafik & Pengajuan Koreksi Terbaru -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4">Grafik Arus Kas Tahun {{ $year }}</h3>
            <div class="h-72">
                <canvas id="bendaharaChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Koreksi Terbaru</h3>
                <a href="{{ route('corrections.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Semua</a>
            </div>
            <div class="space-y-3 flex-1">
                @forelse($recentCorrections as $correction)
                    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3 text-xs space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-semibold text-emerald-700 dark:text-emerald-400">
                                {{ $correction->transaction?->transaction_code ?? '-' }}
                            </span>
                            <x-status-badge :status="$correction->status" />
                        </div>
                        <p class="text-slate-600 dark:text-slate-300 line-clamp-2">{{ $correction->reason }}</p>
                        <p class="text-[11px] text-slate-400">Oleh {{ $correction->requester?->name ?? '-' }} • {{ $correction->created_at?->diffForHumans() }}</p>
                    </div>
                @empty
                    <x-empty-state title="Belum ada koreksi" description="Belum ada pengajuan koreksi transaksi." />
                @endforelse
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Transaksi Terbaru</h3>
            <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Kode</th>
                        <th class="px-6 py-3 text-left">Kategori</th>
                        <th class="px-6 py-3 text-left">Pencatat</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($recentTransactions as $tx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-6 py-3 text-slate-600 dark:text-slate-300">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-6 py-3 font-mono text-xs font-semibold">
                                <a href="{{ route('transactions.show', $tx) }}" class="text-emerald-700 dark:text-emerald-400 hover:underline">{{ $tx->transaction_code }}</a>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3">{{ $tx->category?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-3 text-slate-600 dark:text-slate-300">{{ $tx->creator?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-3"><x-status-badge :status="$tx->status" /></td>
                            <td class="whitespace-nowrap px-6 py-3 text-right font-semibold {{ $tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada transaksi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('bendaharaChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [
                    { label: 'Pemasukan', data: @json($chartData['income']), backgroundColor: 'rgba(5, 150, 105, 0.8)', borderRadius: 6 },
                    { label: 'Pengeluaran', data: @json($chartData['expense']), backgroundColor: 'rgba(212, 168, 83, 0.85)', borderRadius: 6 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
</script>
@endpush
