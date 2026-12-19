<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Filter -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Riwayat & Antrean Koreksi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Koreksi transaksi Approved diproses secara atomik setelah disetujui Administrator.</p>
        </div>
        <div class="flex items-center gap-2">
            <?php $__currentLoopData = ['' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('corrections.index', $val ? ['status' => $val] : [])); ?>"
                   class="rounded-xl px-3.5 py-2 text-xs font-semibold transition <?php echo e(request('status', '') === $val ? 'bg-emerald-700 text-white' : 'border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800'); ?>">
                    <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $corrections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $correction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2.5">
                        <a href="<?php echo e(route('transactions.show', $correction->transaction_id)); ?>" class="font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                            <?php echo e($correction->transaction?->transaction_code ?? '-'); ?>

                        </a>
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $correction->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($correction->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                        <span class="text-xs text-slate-500"><?php echo e($correction->created_at?->format('d/m/Y H:i')); ?></span>
                    </div>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Diajukan oleh <strong class="text-slate-800 dark:text-slate-200"><?php echo e($correction->requester?->name ?? '-'); ?></strong></span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-xs">
                    <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3.5 border border-slate-200 dark:border-slate-800 space-y-1">
                        <p class="font-semibold uppercase tracking-wider text-slate-400 text-[10px]">Data Sebelumnya</p>
                        <p><strong>Nominal:</strong> Rp <?php echo e(number_format($correction->old_values['amount'] ?? 0, 0, ',', '.')); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo e($correction->old_values['transaction_date'] ?? '-'); ?></p>
                        <p class="text-slate-600 dark:text-slate-300"><strong>Keterangan:</strong> <?php echo e($correction->old_values['description'] ?? '-'); ?></p>
                    </div>
                    <div class="rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 p-3.5 border border-emerald-200/70 dark:border-emerald-900/60 space-y-1">
                        <p class="font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 text-[10px]">Usulan Perubahan</p>
                        <p><strong>Nominal:</strong> Rp <?php echo e(number_format($correction->new_values['amount'] ?? 0, 0, ',', '.')); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo e($correction->new_values['transaction_date'] ?? '-'); ?></p>
                        <p class="text-slate-700 dark:text-slate-200"><strong>Keterangan:</strong> <?php echo e($correction->new_values['description'] ?? '-'); ?></p>
                    </div>
                </div>

                <div class="text-xs text-slate-600 dark:text-slate-300">
                    <strong>Alasan Koreksi:</strong> <?php echo e($correction->reason); ?>

                </div>

                <?php if($correction->review_notes): ?>
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        <strong>Catatan Reviewer (<?php echo e($correction->reviewer?->name ?? '-'); ?>):</strong> <?php echo e($correction->review_notes); ?>

                    </div>
                <?php endif; ?>

                <?php if(auth()->user()->isAdministrator() && $correction->isPending()): ?>
                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-800 pt-3">
                        <button type="button"
                                onclick="document.getElementById('reject-corr-<?php echo e($correction->id); ?>').classList.remove('hidden'); document.getElementById('reject-corr-<?php echo e($correction->id); ?>').classList.add('flex');"
                                class="rounded-xl border border-rose-300 dark:border-rose-800 px-3.5 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                            Tolak
                        </button>
                        <form method="POST" action="<?php echo e(route('admin.corrections.approve', $correction)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800">
                                Setujui & Terapkan
                            </button>
                        </form>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal2cfaf2d8c559a20e3495c081df2d0b10 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2cfaf2d8c559a20e3495c081df2d0b10 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-modal','data' => ['id' => 'reject-corr-' . $correction->id,'title' => 'Tolak Pengajuan Koreksi','message' => 'Tolak pengajuan koreksi untuk transaksi ' . ($correction->transaction?->transaction_code ?? '') . '?','action' => route('admin.corrections.reject', $correction),'confirmText' => 'Tolak Koreksi','confirmColor' => 'rose','reasonField' => 'review_notes','reasonLabel' => 'Catatan Penolakan','reasonRequired' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('reject-corr-' . $correction->id),'title' => 'Tolak Pengajuan Koreksi','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Tolak pengajuan koreksi untuk transaksi ' . ($correction->transaction?->transaction_code ?? '') . '?'),'action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.corrections.reject', $correction)),'confirmText' => 'Tolak Koreksi','confirmColor' => 'rose','reasonField' => 'review_notes','reasonLabel' => 'Catatan Penolakan','reasonRequired' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2cfaf2d8c559a20e3495c081df2d0b10)): ?>
<?php $attributes = $__attributesOriginal2cfaf2d8c559a20e3495c081df2d0b10; ?>
<?php unset($__attributesOriginal2cfaf2d8c559a20e3495c081df2d0b10); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2cfaf2d8c559a20e3495c081df2d0b10)): ?>
<?php $component = $__componentOriginal2cfaf2d8c559a20e3495c081df2d0b10; ?>
<?php unset($__componentOriginal2cfaf2d8c559a20e3495c081df2d0b10); ?>
<?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'Belum ada pengajuan koreksi','description' => 'Tidak ada data koreksi transaksi untuk filter yang dipilih.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Belum ada pengajuan koreksi','description' => 'Tidak ada data koreksi transaksi untuk filter yang dipilih.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>

    <?php if($corrections->hasPages()): ?>
        <div><?php echo e($corrections->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Pengajuan Koreksi', 'pageTitle' => 'Daftar Pengajuan Koreksi Transaksi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/corrections/index.blade.php ENDPATH**/ ?>