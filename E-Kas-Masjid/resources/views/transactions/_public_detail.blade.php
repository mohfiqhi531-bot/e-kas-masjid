<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route($backRoute) }}" class="text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">&larr; Kembali ke Daftar Transaksi</a>
        <x-status-badge :status="$transaction->status" />
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-200 dark:border-slate-800 pb-4">
            <div>
                <p class="font-mono text-xs font-semibold text-emerald-700 dark:text-emerald-400">{{ $transaction->transaction_code }}</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900 dark:text-white">{{ $transaction->category->name }}</h2>
            </div>
            <div class="text-left sm:text-right">
                <x-status-badge :status="$transaction->type" />
                <p class="mt-1 text-2xl font-extrabold {{ $transaction->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Transaksi</dt>
                <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $transaction->transaction_date->translatedFormat('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Disetujui Pada</dt>
                <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $transaction->approved_at?->translatedFormat('d F Y H:i') ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</dt>
                <dd class="mt-1 text-slate-700 dark:text-slate-300 leading-relaxed">{{ $transaction->description }}</dd>
            </div>
        </dl>

        @if($transaction->hasPublicProof())
            <div class="border-t border-slate-200 dark:border-slate-800 pt-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Bukti Transaksi Publik</p>
                @if(auth()->check() || config('security.privacy.allow_public_proof'))
                    <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('transactions.proof.signed', now()->addMinutes(10), ['id' => $transaction->id]) }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                        Lihat / Unduh Bukti ({{ $transaction->proof_original_name ?? 'Dokumen' }})
                    </a>
                @else
                    <p class="rounded-xl bg-slate-50 px-4 py-3 text-xs text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                        Bukti transaksi tersedia untuk pengguna yang masuk. Silakan masuk sebagai Jamaah untuk mengaksesnya.
                    </p>
                @endif
            </div>
        @endif
    </div>
</div>
