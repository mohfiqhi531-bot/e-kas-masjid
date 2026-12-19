@extends(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Ajukan Koreksi', 'pageTitle' => 'Ajukan Koreksi Transaksi'])

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengajuan Koreksi {{ $transaction->transaction_code }}</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Perubahan pada transaksi Approved memerlukan persetujuan Administrator.</p>
        </div>
        <a href="{{ route('transactions.show', $transaction->id) }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 p-4 text-xs space-y-1">
        <p class="font-semibold uppercase tracking-wider text-slate-400 text-[10px]">Data Saat Ini</p>
        <p><strong>Jenis:</strong> {{ ucfirst($transaction->type) }} • <strong>Kategori:</strong> {{ $transaction->category?->name ?? '-' }}</p>
        <p><strong>Nominal:</strong> Rp {{ number_format($transaction->amount, 0, ',', '.') }} • <strong>Tanggal:</strong> {{ $transaction->transaction_date->format('d/m/Y') }}</p>
        <p class="text-slate-600 dark:text-slate-300"><strong>Keterangan:</strong> {{ $transaction->description }}</p>
    </div>

    <form method="POST" action="{{ route('corrections.store', $transaction) }}"
          class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Kategori Baru <span class="text-rose-500">*</span></label>
                <select name="category_id" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $transaction->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Nominal Baru (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" name="amount" value="{{ old('amount', (float) $transaction->amount) }}" min="100" step="0.01" required
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Tanggal Transaksi Baru <span class="text-rose-500">*</span></label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', $transaction->transaction_date->toDateString()) }}" max="{{ now()->toDateString() }}" required
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Keterangan Baru <span class="text-rose-500">*</span></label>
            <textarea name="description" rows="3" required minlength="5"
                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">{{ old('description', $transaction->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Alasan Pengajuan Koreksi <span class="text-rose-500">*</span></label>
            <textarea name="reason" rows="3" required minlength="10" placeholder="Jelaskan alasan koreksi minimal 10 karakter..."
                      class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">{{ old('reason') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('transactions.show', $transaction->id) }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                Kirim Pengajuan Koreksi
            </button>
        </div>
    </form>
</div>
@endsection
