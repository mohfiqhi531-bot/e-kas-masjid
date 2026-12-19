<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Header & Action -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Seluruh Transaksi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola pencatatan, filter status, dan pantau persetujuan transaksi kas masjid.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php if(auth()->user()->isAdministrator()): ?>
                <a href="<?php echo e(route('transactions.index', array_merge(request()->except('page', 'trashed'), ['trashed' => request()->boolean('trashed') ? null : 1]))); ?>"
                   class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-semibold transition <?php echo e(request()->boolean('trashed') ? 'border-amber-500 bg-amber-50 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300' : 'border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800'); ?>">
                    <?php echo e(request()->boolean('trashed') ? 'Kembali ke Transaksi Aktif' : 'Lihat Arsip Terhapus'); ?>

                </a>
            <?php endif; ?>
            <a href="<?php echo e(route('transactions.create')); ?>"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Catat Transaksi
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="<?php echo e(route('transactions.index')); ?>" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <?php if(request()->boolean('trashed')): ?>
            <input type="hidden" name="trashed" value="1">
        <?php endif; ?>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Cari Kode / Keterangan</label>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Contoh: TRX-2026 atau Infaq..."
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Jenis</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="pemasukan" <?php if(request('type') === 'pemasukan'): echo 'selected'; endif; ?>>Pemasukan</option>
                    <option value="pengeluaran" <?php if(request('type') === 'pengeluaran'): echo 'selected'; endif; ?>>Pengeluaran</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>Menunggu (Pending)</option>
                    <option value="approved" <?php if(request('status') === 'approved'): echo 'selected'; endif; ?>>Disetujui (Approved)</option>
                    <option value="rejected" <?php if(request('status') === 'rejected'): echo 'selected'; endif; ?>>Ditolak (Rejected)</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-emerald-600 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if((string) request('category_id') === (string) $category->id): echo 'selected'; endif; ?>>
                            <?php echo e($category->name); ?> (<?php echo e(ucfirst($category->type)); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Filter
                </button>
                <a href="<?php echo e(route('transactions.index')); ?>" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Reset
                </a>
            </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-4 pt-3 border-t border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-500">Dari:</span>
                <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs">
                <span class="text-slate-500">s/d</span>
                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300 cursor-pointer">
                <input type="checkbox" name="mine" value="1" <?php if(request()->boolean('mine')): echo 'checked'; endif; ?> class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                Hanya transaksi yang saya catat
            </label>
        </div>
    </form>

    <!-- Table -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Kode</th>
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-left">Keterangan</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-right">Nominal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-600 dark:text-slate-300"><?php echo e($tx->transaction_date->format('d/m/Y')); ?></td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <a href="<?php echo e(route('transactions.show', $tx->id)); ?>" class="font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                                    <?php echo e($tx->transaction_code); ?>

                                </a>
                                <?php if($tx->pending_corrections_count > 0): ?>
                                    <span class="ml-1 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800">
                                        <?php echo e($tx->pending_corrections_count); ?> Koreksi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <span class="font-medium text-slate-900 dark:text-white"><?php echo e($tx->category?->name ?? '-'); ?></span>
                            </td>
                            <td class="px-5 py-3 max-w-xs truncate text-slate-600 dark:text-slate-300"><?php echo e($tx->description); ?></td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $tx->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tx->status)]); ?>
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
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-semibold <?php echo e($tx->type === 'pemasukan' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'); ?>">
                                <?php echo e($tx->type === 'pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($tx->amount, 0, ',', '.')); ?>

                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-xs font-semibold space-x-2">
                                <a href="<?php echo e(route('transactions.show', $tx->id)); ?>" class="text-emerald-700 dark:text-emerald-400 hover:underline">Detail</a>
                                <?php if($tx->isPending() && (auth()->user()->isAdministrator() || $tx->created_by === auth()->id())): ?>
                                    <a href="<?php echo e(route('transactions.edit', $tx)); ?>" class="text-amber-600 dark:text-amber-400 hover:underline">Edit</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="p-6">
                                <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'Tidak ada transaksi ditemukan','description' => 'Coba ubah kata kunci pencarian atau filter Anda.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tidak ada transaksi ditemukan','description' => 'Coba ubah kata kunci pencarian atau filter Anda.']); ?>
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
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($transactions->hasPages()): ?>
            <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3">
                <?php echo e($transactions->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(auth()->user()->isAdministrator() ? 'layouts.admin' : 'layouts.bendahara', ['title' => 'Daftar Transaksi', 'pageTitle' => 'Manajemen Transaksi Kas'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/transactions/index.blade.php ENDPATH**/ ?>