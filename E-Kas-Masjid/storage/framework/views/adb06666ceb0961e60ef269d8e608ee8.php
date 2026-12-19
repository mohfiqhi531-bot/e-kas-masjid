<?php if(auth()->guard()->check()): ?>
    <?php
        $roleSlug = auth()->user()->isAdministrator()
            ? 'admin'
            : (auth()->user()->isBendahara() ? 'bendahara' : 'jamaah');
    ?>

    <div id="session-guard"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog" aria-modal="true" aria-labelledby="session-guard-title">
        <div class="w-full max-w-sm rounded-2xl border border-amber-200 bg-white p-6 shadow-2xl dark:border-amber-800/60 dark:bg-slate-900">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 id="session-guard-title" class="text-sm font-bold text-slate-900 dark:text-white">
                        Sesi akan berakhir
                    </h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        Tidak ada aktivitas terdeteksi. Anda akan keluar otomatis dalam
                        <span id="session-guard-countdown" class="font-bold text-amber-700 dark:text-amber-300">--</span>
                        detik.
                    </p>
                </div>
            </div>

            <div class="mt-5 flex gap-2">
                <button type="button" id="session-guard-extend"
                    class="flex-1 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                    Tetap Masuk
                </button>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="flex-1">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const idleTimeout = <?php echo e(auth()->user()?->isAdministrator() ? 900 : 1800); ?>;
            const warningAt = <?php echo e(auth()->user()?->isAdministrator() ? 720 : 1440); ?>;
            const keepAliveInterval = <?php echo e((int) config('security.session.keep_alive_interval', 15)); ?>;
            const keepAliveUrl = <?php echo json_encode(route('session.keep-alive'), 15, 512) ?>;
            const logoutUrl = <?php echo json_encode(route('logout'), 15, 512) ?>;
            const loginUrl = <?php echo json_encode(route('login.role', ['role' => $roleSlug]), 512) ?>;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

            const overlay = document.getElementById('session-guard');
            const countdown = document.getElementById('session-guard-countdown');
            const extendButton = document.getElementById('session-guard-extend');

            let lastActivity = Date.now();
            let lastKeepAlive = 0;
            let warningVisible = false;
            let loggingOut = false;

            function showWarning(seconds) {
                if (!overlay) {
                    return;
                }

                countdown.textContent = String(Math.max(0, seconds));
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
                warningVisible = true;
            }

            function hideWarning() {
                if (!overlay) {
                    return;
                }

                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                warningVisible = false;
            }

            function markActivity() {
                lastActivity = Date.now();

                if (warningVisible) {
                    hideWarning();
                }
            }

            function sendKeepAlive(force) {
                const now = Date.now();

                if (!force && now - lastKeepAlive < keepAliveInterval * 1000) {
                    return;
                }

                lastKeepAlive = now;

                fetch(keepAliveUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }).then(function (response) {
                    if (response.redirected || response.status === 401 || response.status === 419) {
                        window.location.href = loginUrl;
                    }
                }).catch(function () {
                    // Jaringan bermasalah; timer lokal tetap berjalan.
                });
            }

            function logoutNow() {
                if (loggingOut) {
                    return;
                }

                loggingOut = true;

                const form = document.createElement('form');
                form.method = 'POST';
                form.action = logoutUrl;

                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = csrf;
                form.appendChild(token);

                document.body.appendChild(form);
                form.submit();
            }

            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'input', 'click'].forEach(function (eventName) {
                window.addEventListener(eventName, function () {
                    markActivity();
                    sendKeepAlive(false);
                }, { passive: true });
            });

            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) {
                    markActivity();
                    sendKeepAlive(false);
                }
            });

            if (extendButton) {
                extendButton.addEventListener('click', function () {
                    markActivity();
                    sendKeepAlive(true);
                });
            }

            setInterval(function () {
                const idle = Date.now() - lastActivity;

                if (idle >= idleTimeout * 1000) {
                    logoutNow();

                    return;
                }

                if (idle >= warningAt * 1000) {
                    showWarning(Math.ceil((idleTimeout * 1000 - idle) / 1000));
                }
            }, 1000);
        })();
    </script>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/components/session-guard.blade.php ENDPATH**/ ?>