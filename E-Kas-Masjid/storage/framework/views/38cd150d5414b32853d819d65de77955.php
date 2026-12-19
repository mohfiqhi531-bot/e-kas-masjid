<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Tambah Pengguna -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Tambah Pengguna Baru</h2>
        <form method="POST" action="<?php echo e(route('admin.users.store')); ?>" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Email *</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">No. HP</label>
                <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Role *</label>
                <select name="role" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    <option value="jamaah">Jamaah</option>
                    <option value="bendahara">Bendahara</option>
                    <option value="administrator">Administrator</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Password *</label>
                <input type="password" name="password" required minlength="10" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Tambah Pengguna
                </button>
            </div>
        </form>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama atau email..."
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
            <select name="role" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
                <option value="">Semua Role</option>
                <option value="administrator" <?php if(request('role') === 'administrator'): echo 'selected'; endif; ?>>Administrator</option>
                <option value="bendahara" <?php if(request('role') === 'bendahara'): echo 'selected'; endif; ?>>Bendahara</option>
                <option value="jamaah" <?php if(request('role') === 'jamaah'): echo 'selected'; endif; ?>>Jamaah</option>
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 dark:bg-slate-700 px-4 py-2 text-xs font-semibold text-white">Filter</button>
        </div>
    </form>

    <!-- Daftar Pengguna -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Nama</th>
                        <th class="px-5 py-3 text-left">Email / HP</th>
                        <th class="px-5 py-3 text-left">Role</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3 font-semibold text-slate-900 dark:text-white"><?php echo e($u->name); ?></td>
                            <td class="px-5 py-3 text-xs text-slate-600 dark:text-slate-300">
                                <div><?php echo e($u->email); ?></div>
                                <?php if($u->phone): ?><div class="text-slate-400"><?php echo e($u->phone); ?></div><?php endif; ?>
                            </td>
                            <td class="px-5 py-3">
                                <form method="POST" action="<?php echo e(route('admin.users.update-role', $u)); ?>" class="inline-flex items-center gap-1.5">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <select name="role" onchange="this.form.submit()" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs">
                                        <option value="jamaah" <?php if($u->role === 'jamaah'): echo 'selected'; endif; ?>>Jamaah</option>
                                        <option value="bendahara" <?php if($u->role === 'bendahara'): echo 'selected'; endif; ?>>Bendahara</option>
                                        <option value="administrator" <?php if($u->role === 'administrator'): echo 'selected'; endif; ?>>Administrator</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold <?php echo e($u->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'); ?>">
                                    <?php echo e($u->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <?php if($u->id !== auth()->id()): ?>
                                    <form method="POST" action="<?php echo e(route('admin.users.toggle-active', $u)); ?>" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="text-xs font-semibold <?php echo e($u->is_active ? 'text-rose-600 hover:underline' : 'text-emerald-700 hover:underline'); ?>">
                                            <?php echo e($u->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-xs text-slate-400">Akun Anda</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="p-6"><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'Tidak ada pengguna']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tidak ada pengguna']); ?>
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
        <?php if($users->hasPages()): ?>
            <div class="border-t border-slate-200 dark:border-slate-800 px-5 py-3"><?php echo e($users->links()); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['title' => 'Manajemen Pengguna', 'pageTitle' => 'Manajemen Pengguna & Hak Akses'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/admin/users/index.blade.php ENDPATH**/ ?>