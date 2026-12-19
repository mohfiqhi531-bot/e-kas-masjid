@extends('layouts.public', ['title' => $mosqueName . ' — Transparansi Kas'])

@section('content')
<div class="space-y-8">
    <!-- Hero Transparansi -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#047857] via-[#059669] to-[#0F172A] p-7 sm:p-10 text-white shadow-lg">
        <div class="max-w-3xl">
            <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tracking-wide text-amber-200 backdrop-blur">
                Transparansi Keuangan Masjid
            </span>
            <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold tracking-tight">{{ $mosqueName }}</h1>
            @if($mosqueAddress)
                <p class="mt-2 text-sm text-emerald-100">{{ $mosqueAddress }}</p>
            @endif
            <p class="mt-3 text-sm sm:text-base text-emerald-50/90 leading-relaxed">
                Laporan saldo kas, pemasukan, dan pengeluaran masjid yang telah diverifikasi dan disetujui secara resmi demi akuntabilitas bersama jamaah.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('public.transactions.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-800 shadow-sm hover:bg-emerald-50 transition">
                    Lihat Riwayat Transaksi
                </a>
                <a href="{{ route('reports.index') }}" class="rounded-xl border border-white/30 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition">
                    Laporan &amp; Unduh PDF
                </a>
            </div>

            @guest
                <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-white/15 pt-4">
                    <span class="mr-1 text-xs font-semibold uppercase tracking-wider text-emerald-100">Pintu masuk</span>
                    <a href="{{ route('login.role', ['role' => 'jamaah']) }}"
                        class="rounded-lg bg-emerald-600/90 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-600 transition">
                        Jamaah
                    </a>
                    <a href="{{ route('login.role', ['role' => 'bendahara']) }}"
                        class="rounded-lg bg-sky-600/90 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-600 transition">
                        Bendahara
                    </a>
                    <a href="{{ route('login.role', ['role' => 'admin']) }}"
                        class="rounded-lg bg-violet-600/90 px-3 py-1.5 text-xs font-semibold text-white hover:bg-violet-600 transition">
                        Admin
                    </a>
                </div>
            @endguest
        </div>
    </section>

    <!-- Stat Cards -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card
            label="Saldo Kas Saat Ini"
            :value="'Rp ' . number_format($summary['current_balance'], 0, ',', '.')"
            subtext="Saldo awal + pemasukan - pengeluaran"
            tone="emerald">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Total Pemasukan"
            :value="'Rp ' . number_format($summary['total_income'], 0, ',', '.')"
            subtext="Akumulasi pemasukan Approved"
            tone="green">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Total Pengeluaran"
            :value="'Rp ' . number_format($summary['total_expense'], 0, ',', '.')"
            subtext="Akumulasi pengeluaran Approved"
            tone="red">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Pemasukan Bulan Ini"
            :value="'Rp ' . number_format($monthlySummary['total_income'], 0, ',', '.')"
            :subtext="'Pengeluaran: Rp ' . number_format($monthlySummary['total_expense'], 0, ',', '.')"
            tone="gold">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </x-slot:icon>
        </x-stat-card>
    </section>

    <!-- Grafik Perkembangan Keuangan -->
    <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Grafik Perkembangan Keuangan ({{ $year }})</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Perbandingan pemasukan dan pengeluaran yang telah disetujui per bulan</p>
            </div>
        </div>
        <div class="h-72">
            <canvas id="publicFinanceChart"></canvas>
        </div>
    </section>

    <!-- Transaksi Terbaru -->
    <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Transaksi Terbaru Dipublikasikan</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Hanya menampilkan transaksi berstatus Approved</p>
            </div>
            <a href="{{ route('public.transactions.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Lihat Semua</a>
        </div>

        @if($recentTransactions->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada transaksi dipublikasikan" description="Transaksi yang telah disetujui akan tampil di sini." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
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
                        @foreach($recentTransactions as $tx)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-600 dark:text-slate-300">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                    <a href="{{ route('public.transactions.show', $tx) }}" class="hover:underline">{{ $tx->transaction_code }}</a>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-800 dark:text-slate-200">{{ $tx->category->name }}</td>
                                <td class="px-6 py-3.5 text-slate-600 dark:text-slate-300 max-w-xs truncate">{{ $tx->description }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5"><x-status-badge :status="$tx->type" /></td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold {{ $tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('publicFinanceChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($chartData['income']),
                        backgroundColor: '#059669',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartData['expense']),
                        backgroundColor: '#D4A853',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
</script>
@endpush
