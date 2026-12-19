<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Filter -->
    <form method="GET" action="<?php echo e(route('admin.audit-logs.index')); ?>" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari user, aktivitas, alasan..."
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <input type="text" name="activity" value="<?php echo e(request('activity')); ?>" placeholder="Filter aktivitas"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <input type="text" name="event" value="<?php echo e(request('event')); ?>" placeholder="Filter event keamanan"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <select name="severity" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                <option value="">Semua severity</option>
                <option value="info" <?php if(request('severity') === 'info'): echo 'selected'; endif; ?>>Info</option>
                <option value="warning" <?php if(request('severity') === 'warning'): echo 'selected'; endif; ?>>Warning</option>
                <option value="critical" <?php if(request('severity') === 'critical'): echo 'selected'; endif; ?>>Critical</option>
            </select>
            <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <div class="flex gap-2">
                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>"
                       class="min-w-0 flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                <button type="submit" class="rounded-xl bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-800">Filter</button>
                <a href="<?php echo e(route('admin.audit-logs.index')); ?>" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300">Reset</a>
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
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-500"><?php echo e($log->created_at?->format('d/m/Y H:i:s')); ?></td>
                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-slate-900 dark:text-white"><?php echo e($log->user_name ?? 'Sistem'); ?></td>
                            <td class="whitespace-nowrap px-5 py-3 font-mono font-semibold text-emerald-700 dark:text-emerald-400"><?php echo e($log->activity); ?></td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <span class="font-mono text-[11px] text-slate-500"><?php echo e($log->event ?? $log->activity); ?></span>
                                <?php
                                    $severityClass = match ($log->severity) {
                                        'critical' => 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
                                        'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                                        default => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300',
                                    };
                                ?>
                                <span class="ml-1 rounded px-1.5 py-0.5 text-[10px] font-semibold uppercase <?php echo e($severityClass); ?>"><?php echo e($log->severity ?? 'info'); ?></span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-500">
                                <?php echo e($log->object_type ? class_basename($log->object_type) . ' #' . $log->object_id : '-'); ?>

                            </td>
                            <td class="px-5 py-3 max-w-md text-slate-600 dark:text-slate-300">
                                <?php if($log->reason): ?>
                                    <p class="font-medium"><?php echo e($log->reason); ?></p>
                                <?php endif; ?>
                                <?php if($log->new_values): ?>
                                    <p class="text-[11px] text-slate-400 truncate"><?php echo e(json_encode($log->new_values, JSON_UNESCAPED_UNICODE)); ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 font-mono text-[11px] text-slate-400">
                                <div><?php echo e($log->ip_address ?? '-'); ?></div>
                                <div class="text-[10px] text-slate-400" title="<?php echo e($log->hash); ?>"><?php echo e($log->hash ? substr($log->hash, 0, 12) . '…' : 'tanpa hash'); ?></div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="p-6"><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'Belum ada log aktivitas']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Belum ada log aktivitas']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($logs->hasPages()): ?>
            <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3"><?php echo e($logs->links()); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['title' => 'Audit Trail', 'pageTitle' => 'Log Aktivitas Sistem (Audit Trail)'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/admin/audit-logs/index.blade.php ENDPATH**/ ?>