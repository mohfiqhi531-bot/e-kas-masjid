@extends(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Pengajuan Koreksi', 'pageTitle' => 'Daftar Pengajuan Koreksi Transaksi'])

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Riwayat & Antrean Koreksi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Koreksi transaksi Approved diproses secara atomik setelah disetujui Administrator.</p>
        </div>
        <div class="flex items-center gap-2">
            @foreach(['' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $val => $label)
                <a href="{{ route('corrections.index', $val ? ['status' => $val] : []) }}"
                   class="rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request('status', '') === $val ? 'bg-emerald-700 text-white' : 'border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="space-y-4">
        @forelse($corrections as $correction)
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('transactions.show', $correction->transaction_id) }}" class="font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                            {{ $correction->transaction?->transaction_code ?? '-' }}
                        </a>
                        <x-status-badge :status="$correction->status" />
                        <span class="text-xs text-slate-500">{{ $correction->created_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Diajukan oleh <strong class="text-slate-800 dark:text-slate-200">{{ $correction->requester?->name ?? '-' }}</strong></span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-xs">
                    <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3.5 border border-slate-200 dark:border-slate-800 space-y-1">
                        <p class="font-semibold uppercase tracking-wider text-slate-400 text-[10px]">Data Sebelumnya</p>
                        <p><strong>Nominal:</strong> Rp {{ number_format($correction->old_values['amount'] ?? 0, 0, ',', '.') }}</p>
                        <p><strong>Tanggal:</strong> {{ $correction->old_values['transaction_date'] ?? '-' }}</p>
                        <p class="text-slate-600 dark:text-slate-300"><strong>Keterangan:</strong> {{ $correction->old_values['description'] ?? '-' }}</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 p-3.5 border border-emerald-200/70 dark:border-emerald-900/60 space-y-1">
                        <p class="font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 text-[10px]">Usulan Perubahan</p>
                        <p><strong>Nominal:</strong> Rp {{ number_format($correction->new_values['amount'] ?? 0, 0, ',', '.') }}</p>
                        <p><strong>Tanggal:</strong> {{ $correction->new_values['transaction_date'] ?? '-' }}</p>
                        <p class="text-slate-700 dark:text-slate-200"><strong>Keterangan:</strong> {{ $correction->new_values['description'] ?? '-' }}</p>
                    </div>
                </div>

                <div class="text-xs text-slate-600 dark:text-slate-300">
                    <strong>Alasan Koreksi:</strong> {{ $correction->reason }}
                </div>

                @if($correction->review_notes)
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        <strong>Catatan Reviewer ({{ $correction->reviewer?->name ?? '-' }}):</strong> {{ $correction->review_notes }}
                    </div>
                @endif

                @if(auth()->user()->isAdministrator() && $correction->isPending())
                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-800 pt-3">
                        <button type="button"
                                onclick="document.getElementById('reject-corr-{{ $correction->id }}').classList.remove('hidden'); document.getElementById('reject-corr-{{ $correction->id }}').classList.add('flex');"
                                class="rounded-xl border border-rose-300 dark:border-rose-800 px-3.5 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                            Tolak
                        </button>
                        <form method="POST" action="{{ route('admin.corrections.approve', $correction) }}">
                            @csrf
                            <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800">
                                Setujui & Terapkan
                            </button>
                        </form>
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
                @endif
            </div>
        @empty
            <x-empty-state title="Belum ada pengajuan koreksi" description="Tidak ada data koreksi transaksi untuk filter yang dipilih." />
        @endforelse
    </div>

    @if($corrections->hasPages())
        <div>{{ $corrections->links() }}</div>
    @endif
</div>
@endsection
