<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'title', 'width' => 'max-w-lg']));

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

foreach (array_filter((['name', 'title', 'width' => 'max-w-lg']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div x-data="{ open: false }" x-on:open-modal.window="if ($event.detail === '<?php echo e($name); ?>' || $event.detail?.name === '<?php echo e($name); ?>') open = true" x-on:close-modal.window="open = false" x-on:keydown.escape.window="open = false" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" @click="open = false"></div>
    <div class="flex min-h-full items-end justify-center p-4 sm:items-center">
        <div x-show="open" x-transition class="card relative w-full <?php echo e($width); ?> !p-0">
            <div class="flex items-center justify-between border-b border-theme px-6 py-4">
                <h3 class="text-base font-bold"><?php echo e($title); ?></h3>
                <button type="button" @click="open = false" class="muted rounded-lg p-1 hover:bg-slate-500/10">✕</button>
            </div>
            <div class="px-6 py-5"><?php echo e($slot); ?></div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/components/modal.blade.php ENDPATH**/ ?>