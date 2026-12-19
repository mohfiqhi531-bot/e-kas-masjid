@extends('layouts.admin', ['title' => 'Dashboard Administrator', 'pageTitle' => 'Dashboard Tata Kelola Administrator'])

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Saldo Kas Resmi" :value="'Rp ' . number_format($summary['current_balance'], 0, ',', '.')" subtext="Total pemasukan & pengeluaran Approved" tone="emerald" />
        <x-stat-card label="Transaksi Pending" :value="$stats['pending_transactions']" subtext="Menunggu persetujuan Anda" tone="gold" />
        <x-stat-card label="Koreksi Pending" :value="$stats['pending_corrections']" subtext="Pengajuan koreksi menunggu review" tone="red" />
        <x-stat-card label="Total Pengguna" :value="$stats['total_users']" :subtext="$stats['total_bendahara'] . ' Bendahara • ' . $stats['trashed_transactions'] . ' arsip hapus'" tone="navy" />
    </div>

    <!-- Grafik & Antrean Persetujuan -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Grafik Keuangan Masjid {{ $year }}</h2>
            <div class="h-72">
                <canvas id="adminChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Koreksi Menunggu Review</h3>
                <a href="{{ route('corrections.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3 flex-1">
                @forelse($pendingCorrections as $correction)
                    <div class="rounded-xl border border-amber-200/80 dark:border-amber-900/60 bg-amber-50/40 dark:bg-amber-950/20 p-3 text-xs space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('transactions.show', $correction->transaction_id) }}" class="font-mono font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
                                {{ $correction->transaction?->transaction_code ?? '-' }}
                            </a>
                            <span class="text-[11px] text-slate-500">{{ $correction->requester?->name ?? '-' }}</span>
                        </div>
                        <p class="text-slate-700 dark:text-slate-300 line-clamp-2">{{ $correction->reason }}</p>
                        <div class="flex items-center gap-2 pt-1">
                            <form method="POST" action="{{ route('admin.corrections.approve', $correction) }}">
                                @csrf
                                <button type="submit" class="rounded-lg bg-emerald-700 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-800">
                                    Setujui
                                </button>
                            </form>
                            <button type="button"
                                    onclick="document.getElementById('reject-corr-{{ $correction->id }}').classList.remove('hidden'); document.getElementById('reject-corr-{{ $correction->id }}').classList.add('flex');"
                                    class="rounded-lg bg-rose-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-rose-700">
                                Tolak
                            </button>
                        </div>
                    </div>
                    <x-confirm-modal
                        :id="'reject-corr-' . $correction->id"
                        title="Tolak Pengajuan Koreksi"
                        :message="'Tolak pengajuan koreksi untuk transaksi ' . ($correction->transaction?->transaction_code ?? '') . '?'"
                        :action="route('admin.corrections.reject', $correction)"
                        confirmText="Tolak Koreksi"
                        confirmColor="rose"
                        reasonField="review_notes"
                        reasonLabel="Catatan Penolakan"
                        :reasonRequired="true"
                    />
                @empty
                    <x-empty-state title="Tidak ada antrean koreksi" description="Semua pengajuan koreksi telah ditinjau." />
                @endforelse
            </div>
        </div>
    </div>

    <!-- Transaksi Pending & Audit Trail Terbaru -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <!-- Transaksi Pending -->
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Transaksi Menunggu Persetujuan</h3>
                <a href="{{ route('transactions.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Kelola Semua</a>
            </div>
            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($pendingTransactions as $tx)
                    <div class="p-4 sm:px-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('transactions.show', $tx) }}" class="font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                                    {{ $tx->transaction_code }}
                                </a>
                                <x-status-badge :status="$tx->type" />
                                <span class="text-xs text-slate-500">{{ $tx->transaction_date->format('d/m/Y') }}</span>
                            </div>
                            <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $tx->category?->name ?? '-' }} — Rp {{ number_format($tx->amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $tx->description }} (Oleh {{ $tx->creator?->name ?? '-' }})</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('admin.transactions.approve', $tx) }}">
                                @csrf
                                <button type="submit" class="rounded-xl bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800">
                                    Setujui
                                </button>
                            </form>
                            <button type="button"
                                    onclick="document.getElementById('reject-tx-{{ $tx->id }}').classList.remove('hidden'); document.getElementById('reject-tx-{{ $tx->id }}').classList.add('flex');"
                                    class="rounded-xl border border-rose-300 dark:border-rose-800 px-3 py-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                Tolak
                            </button>
                        </div>
                    </div>
                    <x-confirm-modal
                        :id="'reject-tx-' . $tx->id"
                        title="Tolak Transaksi"
                        :message="'Anda akan menolak transaksi ' . $tx->transaction_code . '. Berikan alasan yang jelas.'"
                        :action="route('admin.transactions.reject', $tx)"
                        confirmText="Tolak Transaksi"
                        confirmColor="rose"
                        reasonField="rejection_reason"
                        reasonLabel="Alasan Penolakan"
                        :reasonRequired="true"
                    />
                @empty
                    <div class="p-6">
                        <x-empty-state title="Tidak ada transaksi pending" description="Seluruh transaksi telah diproses." />
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Audit Log Terbaru -->
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Audit Trail Terbaru</h3>
                <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Lihat Log Lengkap</a>
            </div>
            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($recentAuditLogs as $log)
                    <div class="px-6 py-3.5 text-xs flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 dark:text-white">
                                <span class="font-mono text-emerald-700 dark:text-emerald-400">{{ $log->activity }}</span>
                            </p>
                            <p class="mt-0.5 text-slate-500 dark:text-slate-400 truncate">
                                {{ $log->user_name ?? 'Sistem' }}
                                @if($log->reason)
                                    • "{{ $log->reason }}"
                                @endif
                            </p>
                        </div>
                        <span class="shrink-0 text-[11px] text-slate-400">{{ $log->created_at?->format('d/m H:i') }}</span>
                    </div>
                @empty
                    <div class="p-6">
                        <x-empty-state title="Belum ada log aktivitas" description="Aktivitas sistem akan tercatat otomatis di sini." />
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('adminChart');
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
