<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'value',
    'subtext' => null,
    'tone' => 'emerald', // emerald, green, navy, gold, red, slate
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'label',
    'value',
    'subtext' => null,
    'tone' => 'emerald', // emerald, green, navy, gold, red, slate
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $toneMap = [
        'emerald' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border-emerald-200/70 dark:border-emerald-800/60',
        'green' => 'bg-green-50 text-green-700 dark:bg-green-950/60 dark:text-green-300 border-green-200/70 dark:border-green-800/60',
        'navy' => 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-200 border-slate-200 dark:border-slate-700',
        'gold' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border-amber-200/70 dark:border-amber-800/60',
        'red' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300 border-rose-200/70 dark:border-rose-800/60',
        'slate' => 'bg-slate-50 text-slate-700 dark:bg-slate-800/60 dark:text-slate-300 border-slate-200 dark:border-slate-700',
    ];
    $iconClass = $toneMap[$tone] ?? $toneMap['emerald'];
?>

<div <?php echo e($attributes->merge(['class' => 'rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-5 shadow-sm transition hover:shadow-md'])); ?>>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400"><?php echo e($label); ?></p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white truncate"><?php echo e($value); ?></p>
            <?php if($subtext): ?>
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400"><?php echo e($subtext); ?></p>
            <?php endif; ?>
        </div>
        <?php if(isset($icon)): ?>
            <div class="shrink-0 rounded-xl border p-2.5 <?php echo e($iconClass); ?>">
                <?php echo e($icon); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\uas keamanan\E-Kas-Masjid\resources\views/components/stat-card.blade.php ENDPATH**/ ?>