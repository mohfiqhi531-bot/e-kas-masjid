<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <?php echo $__env->make('components.app-head', ['title' => $title ?? 'Transparansi Kas Masjid'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 dark:bg-[#0F172A] dark:text-slate-100 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 dark:border-slate-800 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="<?php echo e(route('public.home')); ?>" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                    </svg>
                </div>
                <div>
                    <span class="block text-base font-bold tracking-tight text-slate-900 dark:text-white">E-Kas Masjid</span>
                    <span class="block text-[11px] font-medium text-emerald-700 dark:text-emerald-400">Portal Transparansi Publik</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="<?php echo e(route('public.home')); ?>" class="<?php echo e(request()->routeIs('public.home') ? 'text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700'); ?>">Ringkasan Kas</a>
                <a href="<?php echo e(route('public.transactions.index')); ?>" class="<?php echo e(request()->routeIs('public.transactions.*') ? 'text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700'); ?>">Transaksi Publik</a>
                <a href="<?php echo e(route('reports.index')); ?>" class="<?php echo e(request()->routeIs('reports.*') ? 'text-emerald-700 dark:text-emerald-400 font-semibold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700'); ?>">Laporan Keuangan</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button type="button" onclick="toggleDarkMode()" aria-label="Ubah Tema"
                    class="rounded-xl border border-slate-200 dark:border-slate-700 p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </button>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route(auth()->user()->dashboardRouteName())); ?>"
                        class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                        Dashboard
                    </a>
                <?php else: ?>
                    <div class="hidden items-center gap-1.5 sm:flex">
                        <a href="<?php echo e(route('login.role', ['role' => 'jamaah'])); ?>"
                            class="rounded-xl bg-emerald-700 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                            Jamaah
                        </a>
                        <a href="<?php echo e(route('login.role', ['role' => 'bendahara'])); ?>"
                            class="rounded-xl bg-sky-700 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-sky-800 transition">
                            Bendahara
                        </a>
                        <a href="<?php echo e(route('login.role', ['role' => 'admin'])); ?>"
                            class="rounded-xl bg-violet-700 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-violet-800 transition">
                            Admin
                        </a>
                    </div>

                    <details class="relative sm:hidden">
                        <summary class="list-none cursor-pointer rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                            Masuk
                        </summary>
                        <div class="absolute right-0 z-50 mt-2 w-44 rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                            <a href="<?php echo e(route('login.role', ['role' => 'jamaah'])); ?>"
                                class="block rounded-lg px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-slate-800">
                                Masuk sebagai Jamaah
                            </a>
                            <a href="<?php echo e(route('login.role', ['role' => 'bendahara'])); ?>"
                                class="block rounded-lg px-3 py-2 text-xs font-semibold text-sky-700 hover:bg-sky-50 dark:text-sky-400 dark:hover:bg-slate-800">
                                Masuk sebagai Bendahara
                            </a>
                            <a href="<?php echo e(route('login.role', ['role' => 'admin'])); ?>"
                                class="block rounded-lg px-3 py-2 text-xs font-semibold text-violet-700 hover:bg-violet-50 dark:text-violet-400 dark:hover:bg-slate-800">
                                Masuk sebagai Admin
                            </a>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <?php echo $__env->make('components.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="mt-16 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
            <p>&copy; <?php echo e(date('Y')); ?> E-Kas Masjid — Sistem Informasi Manajemen dan Transparansi Keuangan Masjid.</p>
            <p>Seluruh saldo resmi dihitung dari transaksi berstatus Approved.</p>
        </div>
    </footer>

    <?php echo $__env->make('components.session-guard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/layouts/public.blade.php ENDPATH**/ ?>