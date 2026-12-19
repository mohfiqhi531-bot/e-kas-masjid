@extends('layouts.jamaah', ['title' => 'Dashboard Jamaah', 'pageTitle' => 'Dashboard Transparansi Jamaah'])

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Saldo Kas Masjid" :value="'Rp ' . number_format($summary['current_balance'], 0, ',', '.')" subtext="Saldo resmi terverifikasi" tone="emerald" />
        <x-stat-card label="Total Pemasukan" :value="'Rp ' . number_format($summary['total_income'], 0, ',', '.')" subtext="Seluruh pemasukan Approved" tone="green" />
        <x-stat-card label="Total Pengeluaran" :value="'Rp ' . number_format($summary['total_expense'], 0, ',', '.')" subtext="Seluruh pengeluaran Approved" tone="red" />
        <x-stat-card label="Surplus / Defisit Bulan Ini" :value="'Rp ' . number_format($monthlySummary['net_period'], 0, ',', '.')" :subtext="'Masuk: Rp ' . number_format($monthlySummary['total_income'], 0, ',', '.')" tone="gold" />
    </div>

    <!-- Chart + Ringkasan Kategori Bulan Ini -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Grafik Keuangan Tahun {{ $year }}</h2>
            <div class="h-72">
                <canvas id="jamaahChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-5">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pemasukan Bulan Ini</h3>
                <ul class="mt-2.5 space-y-2 text-xs">
                    @forelse($incomeBreakdown as $row)
                        <li class="flex items-center justify-between text-slate-600 dark:text-slate-300">
                            <span>{{ $row->category->name ?? '-' }}</span>
                            <span class="font-semibold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="text-slate-400">Belum ada pemasukan bulan ini.</li>
                    @endforelse
                </ul>
            </div>

            <div class="border-t border-slate-200 dark:border-slate-800 pt-4">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pengeluaran Bulan Ini</h3>
                <ul class="mt-2.5 space-y-2 text-xs">
                    @forelse($expenseBreakdown as $row)
                        <li class="flex items-center justify-between text-slate-600 dark:text-slate-300">
                            <span>{{ $row->category->name ?? '-' }}</span>
                            <span class="font-semibold text-rose-600 dark:text-rose-400">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="text-slate-400">Belum ada pengeluaran bulan ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Riwayat Transaksi Dipublikasikan</h2>
            <a href="{{ route('jamaah.transactions.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Kode</th>
                        <th class="px-6 py-3 text-left">Kategori</th>
                        <th class="px-6 py-3 text-left">Keterangan</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach($recentTransactions as $tx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-6 py-3 text-slate-600 dark:text-slate-300">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-6 py-3 font-mono text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                <a href="{{ route('jamaah.transactions.show', $tx) }}" class="hover:underline">{{ $tx->transaction_code }}</a>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3">{{ $tx->category->name }}</td>
                            <td class="px-6 py-3 max-w-xs truncate text-slate-600 dark:text-slate-300">{{ $tx->description }}</td>
                            <td class="whitespace-nowrap px-6 py-3 text-right font-semibold {{ $tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('jamaahChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [
                    { label: 'Pemasukan', data: @json($chartData['income']), borderColor: '#059669', backgroundColor: 'rgba(5, 150, 105, 0.12)', fill: true, tension: 0.35 },
                    { label: 'Pengeluaran', data: @json($chartData['expense']), borderColor: '#D4A853', backgroundColor: 'rgba(212, 168, 83, 0.12)', fill: true, tension: 0.35 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
</script>
@endpush
