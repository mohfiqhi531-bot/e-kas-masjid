@props([
    'id',
    'title',
    'message',
    'action',
    'method' => 'POST',
    'confirmText' => 'Konfirmasi',
    'confirmColor' => 'emerald', // emerald | rose | amber
    'reasonField' => null,
    'reasonLabel' => 'Alasan',
    'reasonRequired' => false,
])

@php
    $btnClass = match($confirmColor) {
        'rose' => 'bg-rose-600 hover:bg-rose-700 focus:ring-rose-500',
        'amber' => 'bg-amber-600 hover:bg-amber-700 focus:ring-amber-500',
        default => 'bg-emerald-700 hover:bg-emerald-800 focus:ring-emerald-600',
    };
@endphp

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xl">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $message }}</p>

        <form method="POST" action="{{ $action }}" class="mt-4 space-y-4">
            @csrf
            @if(!in_array(strtoupper($method), ['GET', 'POST']))
                @method($method)
            @endif

            @if($reasonField)
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                        {{ $reasonLabel }} @if($reasonRequired)<span class="text-rose-500">*</span>@endif
                    </label>
                    <textarea name="{{ $reasonField }}" rows="3" @if($reasonRequired) required minlength="5" @endif
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                        placeholder="Tuliskan alasan secara jelas..."></textarea>
                </div>
            @endif

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('{{ $id }}').classList.add('hidden'); document.getElementById('{{ $id }}').classList.remove('flex');"
                    class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Batal
                </button>
                <button type="submit"
                    class="rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-2 {{ $btnClass }}">
                    {{ $confirmText }}
                </button>
            </div>
        </form>
    </div>
</div>
