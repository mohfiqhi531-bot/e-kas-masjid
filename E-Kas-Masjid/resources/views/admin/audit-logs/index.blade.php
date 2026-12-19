@extends('layouts.admin', ['title' => 'Audit Trail', 'pageTitle' => 'Log Aktivitas Sistem (Audit Trail)'])

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user, aktivitas, alasan..."
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <input type="text" name="activity" value="{{ request('activity') }}" placeholder="Filter aktivitas"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <input type="text" name="event" value="{{ request('event') }}" placeholder="Filter event keamanan"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <select name="severity" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                <option value="">Semua severity</option>
                <option value="info" @selected(request('severity') === 'info')>Info</option>
                <option value="warning" @selected(request('severity') === 'warning')>Warning</option>
                <option value="critical" @selected(request('severity') === 'critical')>Critical</option>
            </select>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <div class="flex gap-2">
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                       class="min-w-0 flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                <button type="submit" class="rounded-xl bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-800">Filter</button>
                <a href="{{ route('admin.audit-logs.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300">Reset</a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Waktu</th>
                        <th class="px-5 py-3 text-left">Pengguna</th>
                        <th class="px-5 py-3 text-left">Aktivitas</th>
                        <th class="px-5 py-3 text-left">Event / Severity</th>
                        <th class="px-5 py-3 text-left">Objek</th>
                        <th class="px-5 py-3 text-left">Alasan / Detail</th>
                        <th class="px-5 py-3 text-left">IP / Hash</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-slate-900 dark:text-white">{{ $log->user_name ?? 'Sistem' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 font-mono font-semibold text-emerald-700 dark:text-emerald-400">{{ $log->activity }}</td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <span class="font-mono text-[11px] text-slate-500">{{ $log->event ?? $log->activity }}</span>
                                @php
                                    $severityClass = match ($log->severity) {
                                        'critical' => 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
                                        'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                                        default => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300',
                                    };
                                @endphp
                                <span class="ml-1 rounded px-1.5 py-0.5 text-[10px] font-semibold uppercase {{ $severityClass }}">{{ $log->severity ?? 'info' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-500">
                                {{ $log->object_type ? class_basename($log->object_type) . ' #' . $log->object_id : '-' }}
                            </td>
                            <td class="px-5 py-3 max-w-md text-slate-600 dark:text-slate-300">
                                @if($log->reason)
                                    <p class="font-medium">{{ $log->reason }}</p>
                                @endif
                                @if($log->new_values)
                                    <p class="text-[11px] text-slate-400 truncate">{{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 font-mono text-[11px] text-slate-400">
                                <div>{{ $log->ip_address ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400" title="{{ $log->hash }}">{{ $log->hash ? substr($log->hash, 0, 12) . '…' : 'tanpa hash' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6"><x-empty-state title="Belum ada log aktivitas" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
