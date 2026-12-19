<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo e($title ?? 'E-Kas Masjid'); ?> — Sistem Transparansi Keuangan Masjid</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
                colors: {
                    emerald: {
                        600: '#059669',
                        700: '#047857',
                    },
                    navy: {
                        900: '#0F172A',
                    },
                    gold: {
                        500: '#D4A853',
                    }
                }
            }
        }
    }
</script>
<script>
    (function () {
        const saved = localStorage.getItem('ekas-theme');
        if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    })();
    function toggleDarkMode() {
        const html = document.documentElement;
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('ekas-theme', isDark ? 'dark' : 'light');
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<style>
    body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
</style>
<?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/components/app-head.blade.php ENDPATH**/ ?>