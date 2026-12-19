@extends(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Detail Transaksi', 'pageTitle' => 'Detail Transaksi ' . $transaction->transaction_code])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <span class="font-mono text-sm font-bold text-emerald-700 dark:text-emerald-400">{{ $transaction->transaction_code }}</span>
            <x-status-badge :status="$transaction->status" />
            <x-status-badge :status="$transaction->type" />
            @if($transaction->trashed())
                <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Dihapus Sementara</span>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('transactions.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                Kembali
            </a>

            @if(!$transaction->trashed() && $transaction->isPending() && (auth()->user()->isAdministrator() || $transaction->created_by === auth()->id()))
                <a href="{{ route('transactions.edit', $transaction) }}" class="rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-700">
                    Edit Transaksi
                </a>
            @endif

            @if(!$transaction->trashed() && $transaction->isApproved())
                <a href="{{ route('corrections.create', $transaction) }}" class="rounded-xl bg-slate-800 dark:bg-slate-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-900">
                    Ajukan Koreksi
                </a>
            @endif

            @if(auth()->user()->isAdministrator())
                @if($transaction->trashed())
                    <form method="POST" action="{{ route('admin.transactions.restore', $transaction->id) }}">
                        @csrf
                        <button type="submit" class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-800">
                            Pulihkan Transaksi
                        </button>
                    </form>
                @else
                    @if($transaction->isPending())
                        <form method="POST" action="{{ route('admin.transactions.approve', $transaction) }}">
                            @csrf
                            <button type="submit" class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-800">
                                Setujui
                            </button>
                        </form>
                        <button type="button"
                                onclick="document.getElementById('reject-tx-modal').classList.remove('hidden'); document.getElementById('reject-tx-modal').classList.add('flex');"
                                class="rounded-xl bg-rose-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                            Tolak
                        </button>
                    @endif
                    <button type="button"
                            onclick="document.getElementById('delete-tx-modal').classList.remove('hidden'); document.getElementById('delete-tx-modal').classList.add('flex');"
                            class="rounded-xl border border-rose-300 dark:border-rose-800 px-3.5 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                        Hapus (Soft Delete)
                    </button>
                @endif
            @endif
        </div>
    </div>

    <!-- Detail Card -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 dark:border-slate-800 pb-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nominal Transaksi</p>
                <p class="mt-1 text-3xl font-extrabold {{ $transaction->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                    {{ $transaction->type === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                </p>
            </div>
            <div class="text-sm text-slate-600 dark:text-slate-300 sm:text-right">
                <p><span class="text-slate-400">Tanggal:</span> <strong class="text-slate-900 dark:text-white">{{ $transaction->transaction_date->translatedFormat('d F Y') }}</strong></p>
                <p><span class="text-slate-400">Kategori:</span> <strong class="text-slate-900 dark:text-white">{{ $transaction->category?->name ?? '-' }}</strong></p>
            </div>
        </div>

        <div>
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan</h3>
            <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-200">{{ $transaction->description }}</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-xs border-t border-slate-200 dark:border-slate-800 pt-5">
            <div>
                <span class="text-slate-400">Dicatat Oleh:</span>
                <p class="mt-0.5 font-semibold text-slate-900 dark:text-white">{{ $transaction->creator?->name ?? '-' }} ({{ $transaction->created_at?->format('d/m/Y H:i') }})</p>
            </div>
            <div>
                <span class="text-slate-400">Visibilitas Publik:</span>
                <p class="mt-0.5 font-semibold text-slate-900 dark:text-white">
                    {{ $transaction->is_published ? 'Dipublikasikan ke Jamaah' : 'Internal (Tidak Dipublikasikan)' }}
                    • {{ $transaction->is_proof_public ? 'Bukti Publik' : 'Bukti Internal' }}
                </p>
            </div>
            @if($transaction->approver)
                <div>
                    <span class="text-slate-400">Diproses Oleh:</span>
                    <p class="mt-0.5 font-semibold text-slate-900 dark:text-white">{{ $transaction->approver->name }} ({{ $transaction->approved_at?->format('d/m/Y H:i') }})</p>
                </div>
            @endif
            @if($transaction->rejection_reason)
                <div class="sm:col-span-2 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900 p-3 text-rose-700 dark:text-rose-300">
                    <strong>Alasan Penolakan:</strong> {{ $transaction->rejection_reason }}
                </div>
            @endif
            @if($transaction->trashed())
                <div class="sm:col-span-2 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900 p-3 text-amber-800 dark:text-amber-300">
                    <strong>Dihapus Oleh:</strong> {{ $transaction->deleter?->name ?? '-' }} ({{ $transaction->deleted_at?->format('d/m/Y H:i') }}) —
                    <strong>Alasan:</strong> {{ $transaction->deletion_reason }}
                </div>
            @endif
        </div>

        @if($transaction->proof_path)
            <div class="border-t border-slate-200 dark:border-slate-800 pt-5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Lampiran Bukti Transaksi</h3>
                <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('transactions.proof.signed', now()->addMinutes(10), ['id' => $transaction->id]) }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/40 px-4 py-2.5 text-xs font-semibold text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Lihat / Unduh Bukti ({{ $transaction->proof_original_name ?? 'Berkas' }})
                </a>
            </div>
        @endif
    </div>

    <!-- Riwayat Koreksi -->
    @if($transaction->corrections->isNotEmpty())
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Riwayat Pengajuan Koreksi</h3>
            <div class="space-y-3">
                @foreach($transaction->corrections as $corr)
                    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-4 text-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-slate-900 dark:text-white">Diajukan oleh {{ $corr->requester?->name ?? '-' }} • {{ $corr->created_at?->format('d/m/Y H:i') }}</span>
                            <x-status-badge :status="$corr->status" />
                        </div>
                        <p class="text-slate-600 dark:text-slate-300"><strong>Alasan:</strong> {{ $corr->reason }}</p>
                        @if($corr->review_notes)
                            <p class="text-slate-500 dark:text-slate-400"><strong>Catatan Reviewer ({{ $corr->reviewer?->name ?? '-' }}):</strong> {{ $corr->review_notes }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@if(auth()->user()->isAdministrator() && !$transaction->trashed())
    @if($transaction->isPending())
        <x-confirm-modal
            id="reject-tx-modal"
            title="Tolak Transaksi"
            :message="'Anda akan menolak transaksi ' . $transaction->transaction_code . '. Berikan alasan penolakan.'"
            :action="route('admin.transactions.reject', $transaction)"
            confirmText="Tolak Transaksi"
            confirmColor="rose"
            reasonField="rejection_reason"
            reasonLabel="Alasan Penolakan"
            :reasonRequired="true"
        />
    @endif

    <x-confirm-modal
        id="delete-tx-modal"
        title="Hapus Transaksi (Soft Delete)"
        :message="'Transaksi ' . $transaction->transaction_code . ' akan dipindahkan ke arsip terhapus dan tidak dihitung dalam saldo.'"
        :action="route('admin.transactions.destroy', $transaction)"
        method="DELETE"
        confirmText="Hapus Transaksi"
        confirmColor="rose"
        reasonField="deletion_reason"
        reasonLabel="Alasan Penghapusan"
        :reasonRequired="true"
    />
@endif
@endsection
