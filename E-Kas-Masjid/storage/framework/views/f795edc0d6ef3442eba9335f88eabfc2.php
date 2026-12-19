<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <?php echo $__env->make('components.app-head', ['title' => $title ?? 'Panel Bendahara — E-Kas Masjid'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 dark:bg-[#0F172A] dark:text-slate-100 antialiased">
<div class="flex min-h-screen">
    <!-- Sidebar Bendahara -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full lg:translate-x-0 transition-transform bg-[#0F172A] text-slate-100 flex flex-col border-r border-slate-800">
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-800">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <span class="block text-sm font-bold text-white">E-Kas Masjid</span>
                <span class="block text-[11px] font-semibold text-[#D4A853]">Workspace Bendahara</span>
            </div>
        </div>

        <nav class="flex-1 space-y-1 px-3 py-4 text-sm font-medium">
            <a href="<?php echo e(route('bendahara.dashboard')); ?>"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 <?php echo e(request()->routeIs('bendahara.dashboard') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800'); ?>">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                Dashboard Bendahara
            </a>

            <a href="<?php echo e(route('transactions.create')); ?>"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 <?php echo e(request()->routeIs('transactions.create') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800'); ?>">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Catat Transaksi
            </a>

            <a href="<?php echo e(route('transactions.index')); ?>"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 <?php echo e(request()->routeIs('transactions.index', 'transactions.show', 'transactions.edit') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800'); ?>">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                Daftar Transaksi
            </a>

            <a href="<?php echo e(route('corrections.index')); ?>"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 <?php echo e(request()->routeIs('corrections.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800'); ?>">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                Pengajuan Koreksi
            </a>

            <?php if(\App\Models\SystemSetting::getValue('bendahara_can_manage_categories', false)): ?>
                <a href="<?php echo e(route('categories.index')); ?>"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 <?php echo e(request()->routeIs('categories.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800'); ?>">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                    Kategori Kas
                </a>
            <?php endif; ?>

            <a href="<?php echo e(route('reports.index')); ?>"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 <?php echo e(request()->routeIs('reports.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800'); ?>">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Laporan Keuangan
            </a>
        </nav>

        <div class="border-t border-slate-800 p-4">
            <div class="mb-3">
                <p class="text-xs font-semibold text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                <p class="text-[11px] text-emerald-400">Bendahara Masjid</p>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full rounded-xl border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-rose-900/50 hover:border-rose-700 transition">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-white/90 dark:bg-slate-900/90 backdrop-blur px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="lg:hidden rounded-lg p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <h1 class="text-base font-bold text-slate-900 dark:text-white"><?php echo e($pageTitle ?? 'Panel Bendahara'); ?></h1>
            </div>
            <button type="button" onclick="toggleDarkMode()" aria-label="Ubah Tema" class="rounded-xl border border-slate-200 dark:border-slate-700 p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                <svg class="h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </button>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <?php echo $__env->make('components.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<?php echo $__env->make('components.session-guard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/layouts/bendahara.blade.php ENDPATH**/ ?>