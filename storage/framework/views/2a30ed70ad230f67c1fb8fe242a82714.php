<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'value', 'change' => null, 'invert' => false, 'icon' => '', 'tone' => 'indigo', 'hint' => null]));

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

foreach (array_filter((['label', 'value', 'change' => null, 'invert' => false, 'icon' => '', 'tone' => 'indigo', 'hint' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $tones = ['indigo' => 'bg-indigo-500/12 text-indigo-500', 'green' => 'bg-emerald-500/12 text-emerald-500', 'red' => 'bg-rose-500/12 text-rose-500', 'amber' => 'bg-amber-500/15 text-amber-500', 'cyan' => 'bg-cyan-500/12 text-cyan-500', 'violet' => 'bg-violet-500/12 text-violet-500'];
    $good = $change === null ? null : ($invert ? $change <= 0 : $change >= 0);
?>
<div <?php echo e($attributes->merge(['class' => 'card animate-in'])); ?>>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="muted text-xs font-semibold uppercase tracking-wider"><?php echo e($label); ?></div>
            <div class="mt-2 truncate text-xl font-extrabold tracking-tight 2xl:text-2xl"><?php echo e($value); ?></div>
        </div>
        <div class="stat-icon <?php echo e($tones[$tone] ?? $tones['indigo']); ?>"><?php echo $icon; ?></div>
    </div>
    <div class="mt-3 flex items-center gap-2 text-xs">
        <?php if($change !== null): ?>
            <span class="<?php echo e($good ? 'badge-green' : 'badge-red'); ?>"><?php echo e($change >= 0 ? '▲' : '▼'); ?> <?php echo e(number_format(abs($change), 1, ',', '.')); ?>%</span>
            <span class="muted">vs periode lalu</span>
        <?php elseif($hint): ?>
            <span class="muted"><?php echo e($hint); ?></span>
        <?php else: ?>
            <span class="muted">—</span>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/components/stat.blade.php ENDPATH**/ ?>