<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Saldo Kas Masjid','value' => 'Rp ' . number_format($summary['current_balance'], 0, ',', '.'),'subtext' => 'Saldo resmi terverifikasi','tone' => 'emerald']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Saldo Kas Masjid','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp ' . number_format($summary['current_balance'], 0, ',', '.')),'subtext' => 'Saldo resmi terverifikasi','tone' => 'emerald']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Total Pemasukan','value' => 'Rp ' . number_format($summary['total_income'], 0, ',', '.'),'subtext' => 'Seluruh pemasukan Approved','tone' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Pemasukan','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp ' . number_format($summary['total_income'], 0, ',', '.')),'subtext' => 'Seluruh pemasukan Approved','tone' => 'green']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Total Pengeluaran','value' => 'Rp ' . number_format($summary['total_expense'], 0, ',', '.'),'subtext' => 'Seluruh pengeluaran Approved','tone' => 'red']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Pengeluaran','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp ' . number_format($summary['total_expense'], 0, ',', '.')),'subtext' => 'Seluruh pengeluaran Approved','tone' => 'red']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Surplus / Defisit Bulan Ini','value' => 'Rp ' . number_format($monthlySummary['net_period'], 0, ',', '.'),'subtext' => 'Masuk: Rp ' . number_format($monthlySummary['total_income'], 0, ',', '.'),'tone' => 'gold']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Surplus / Defisit Bulan Ini','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp ' . number_format($monthlySummary['net_period'], 0, ',', '.')),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Masuk: Rp ' . number_format($monthlySummary['total_income'], 0, ',', '.')),'tone' => 'gold']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    <!-- Chart + Ringkasan Kategori Bulan Ini -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Grafik Keuangan Tahun <?php echo e($year); ?></h2>
            <div class="h-72">
                <canvas id="jamaahChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm space-y-5">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pemasukan Bulan Ini</h3>
                <ul class="mt-2.5 space-y-2 text-xs">
                    <?php $__empty_1 = true; $__currentLoopData = $incomeBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="flex items-center justify-between text-slate-600 dark:text-slate-300">
                            <span><?php echo e($row->category->name ?? '-'); ?></span>
                            <span class="font-semibold text-emerald-700 dark:text-emerald-400">Rp <?php echo e(number_format($row->total_amount, 0, ',', '.')); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-slate-400">Belum ada pemasukan bulan ini.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="border-t border-slate-200 dark:border-slate-800 pt-4">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pengeluaran Bulan Ini</h3>
                <ul class="mt-2.5 space-y-2 text-xs">
                    <?php $__empty_1 = true; $__currentLoopData = $expenseBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="flex items-center justify-between text-slate-600 dark:text-slate-300">
                            <span><?php echo e($row->category->name ?? '-'); ?></span>
                            <span class="font-semibold text-rose-600 dark:text-rose-400">Rp <?php echo e(number_format($row->total_amount, 0, ',', '.')); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-slate-400">Belum ada pengeluaran bulan ini.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Riwayat Transaksi Dipublikasikan</h2>
            <a href="<?php echo e(route('jamaah.transactions.index')); ?>" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Kode</th>
                        <th class="px-6 py-3 text-left">Kategori</th>
                        <th class="px-6 py-3 text-left">Keterangan</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    <?php $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-6 py-3 text-slate-600 dark:text-slate-300"><?php echo e($tx->transaction_date->format('d/m/Y')); ?></td>
                            <td class="whitespace-nowrap px-6 py-3 font-mono text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                <a href="<?php echo e(route('jamaah.transactions.show', $tx)); ?>" class="hover:underline"><?php echo e($tx->transaction_code); ?></a>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3"><?php echo e($tx->category->name); ?></td>
                            <td class="px-6 py-3 max-w-xs truncate text-slate-600 dark:text-slate-300"><?php echo e($tx->description); ?></td>
                            <td class="whitespace-nowrap px-6 py-3 text-right font-semibold <?php echo e($tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'); ?>">
                                <?php echo e($tx->type === 'pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($tx->amount, 0, ',', '.')); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const ctx = document.getElementById('jamaahChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartData['labels'], 15, 512) ?>,
                datasets: [
                    { label: 'Pemasukan', data: <?php echo json_encode($chartData['income'], 15, 512) ?>, borderColor: '#059669', backgroundColor: 'rgba(5, 150, 105, 0.12)', fill: true, tension: 0.35 },
                    { label: 'Pengeluaran', data: <?php echo json_encode($chartData['expense'], 15, 512) ?>, borderColor: '#D4A853', backgroundColor: 'rgba(212, 168, 83, 0.12)', fill: true, tension: 0.35 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.jamaah', ['title' => 'Dashboard Jamaah', 'pageTitle' => 'Dashboard Transparansi Jamaah'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/jamaah/dashboard.blade.php ENDPATH**/ ?>