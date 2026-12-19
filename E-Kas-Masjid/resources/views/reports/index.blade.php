@php
    $layout = match (auth()->user()?->role) {
        'administrator' => 'layouts.admin',
        'bendahara' => 'layouts.bendahara',
        'jamaah' => 'layouts.jamaah',
        default => 'layouts.public',
    };
@endphp

@extends($layout, ['title' => 'Laporan Keuangan', 'pageTitle' => 'Laporan Keuangan Kas Masjid'])

@section('content')
<div class="{{ $layout === 'layouts.public' ? 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' : '' }} space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $mosqueName }} — {{ $periodLabel }}</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Periode {{ \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') }}
                @if($publishedOnly)
                    • Menampilkan transaksi Approved & Dipublikasikan
                @else
                    • Menampilkan seluruh transaksi Approved
                @endif
            </p>
        </div>
        <a href="{{ route('reports.export-pdf', request()->query()) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            Unduh PDF
        </a>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('reports.index') }}" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Periode</label>
                <select name="period" id="report-period" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white">
                    <option value="harian" @selected($period === 'harian')>Harian</option>
                    <option value="bulanan" @selected($period === 'bulanan')>Bulanan</option>
                    <option value="tahunan" @selected($period === 'tahunan')>Tahunan</option>
                    <option value="custom" @selected($period === 'custom')>Kustom</option>
                </select>
            </div>

            <div class="period-field period-harian hidden">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ $selectedDate }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>

            <div class="period-field period-bulanan">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Bulan</label>
                <select name="month" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($selectedMonth === $m)>{{ \Illuminate\Support\Carbon::create(null, $m, 1)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>

            <div class="period-field period-bulanan period-tahunan">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Tahun</label>
                <input type="number" name="year" value="{{ $selectedYear }}" min="2020" max="2100" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>

            <div class="period-field period-custom hidden">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>

            <div class="period-field period-custom hidden">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Jenis</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    <option value="all" @selected($type === 'all')>Semua</option>
                    <option value="pemasukan" @selected($type === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($type === 'pengeluaran')>Pengeluaran</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Tampilkan
                </button>
            </div>
        </div>
    </form>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Pemasukan Periode" :value="'Rp ' . number_format($summary['total_income'], 0, ',', '.')" tone="green" />
        <x-stat-card label="Pengeluaran Periode" :value="'Rp ' . number_format($summary['total_expense'], 0, ',', '.')" tone="red" />
        <x-stat-card label="Surplus / Defisit" :value="'Rp ' . number_format($summary['net_period'], 0, ',', '.')" tone="gold" />
        <x-stat-card label="Saldo Kas Keseluruhan" :value="'Rp ' . number_format($summary['current_balance'], 0, ',', '.')" tone="emerald" />
    </div>

    <!-- Breakdown Kategori -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Rincian Pemasukan per Kategori</h3>
            <ul class="space-y-2 text-xs">
                @forelse($incomeBreakdown as $row)
                    <li class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2">
                        <span class="text-slate-600 dark:text-slate-300">{{ $row->category?->name ?? '-' }}</span>
                        <span class="font-semibold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="text-slate-400">Tidak ada pemasukan pada periode ini.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Rincian Pengeluaran per Kategori</h3>
            <ul class="space-y-2 text-xs">
                @forelse($expenseBreakdown as $row)
                    <li class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2">
                        <span class="text-slate-600 dark:text-slate-300">{{ $row->category?->name ?? '-' }}</span>
                        <span class="font-semibold text-rose-600 dark:text-rose-400">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="text-slate-400">Tidak ada pengeluaran pada periode ini.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Daftar Transaksi Laporan -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 dark:border-slate-800 px-6 py-4">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Rincian Transaksi ({{ $transactions->count() }} item)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Kode</th>
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-left">Keterangan</th>
                        <th class="px-5 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-600 dark:text-slate-300">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 font-mono text-xs font-semibold text-emerald-700 dark:text-emerald-400">{{ $tx->transaction_code }}</td>
                            <td class="whitespace-nowrap px-5 py-3">{{ $tx->category?->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600 dark:text-slate-300">{{ $tx->description }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-semibold {{ $tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $tx->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6">
                                <x-empty-state title="Tidak ada transaksi pada periode ini" description="Pilih rentang tanggal atau periode lain untuk melihat laporan." />
                            </td>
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
    (function () {
        const periodSelect = document.getElementById('report-period');
        if (!periodSelect) return;

        function toggleFields() {
            const p = periodSelect.value;
            document.querySelectorAll('.period-field').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.period-' + p).forEach(el => el.classList.remove('hidden'));
        }

        periodSelect.addEventListener('change', toggleFields);
        toggleFields();
    })();
</script>
@endpush
