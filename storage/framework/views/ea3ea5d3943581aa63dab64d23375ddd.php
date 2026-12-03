<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Rekening','subtitle' => 'Multi-account: bank, kas, e-wallet, investasi & kartu kredit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rekening','subtitle' => 'Multi-account: bank, kas, e-wallet, investasi & kartu kredit']); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div><div class="muted text-xs font-semibold uppercase">Total Kekayaan Bersih</div><div class="text-3xl font-extrabold tracking-tight"><?php echo e(rupiah($total)); ?></div></div>
    <div class="flex gap-2">
        <a href="<?php echo e(route('transactions.create', ['type' => 'transfer'])); ?>" class="btn-ghost">⇄ Transfer</a>
        <button @click="$dispatch('open-modal', 'acc-new')" class="btn-primary">+ Rekening</button>
    </div>
</div>

<div class="mb-5 grid gap-4 sm:grid-cols-3 xl:grid-cols-6">
    <?php $__currentLoopData = $byType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card !p-4"><div class="text-xl"><?php echo e($t['icon']); ?></div><div class="muted mt-2 text-xs"><?php echo e($t['label']); ?> · <?php echo e($t['count']); ?></div><div class="font-extrabold <?php echo e($t['total'] < 0 ? 'amount-out' : ''); ?>"><?php echo e(rupiah($t['total'], true)); ?></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card group relative overflow-hidden <?php echo e($a->is_active ? '' : 'opacity-60'); ?>">
            <div class="absolute inset-x-0 top-0 h-1" style="background: <?php echo e($a->color); ?>"></div>
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="grid h-12 w-12 place-items-center rounded-2xl text-2xl" style="background: <?php echo e($a->color); ?>1f"><?php echo e($a->icon); ?></div>
                    <div><div class="font-bold"><?php echo e($a->name); ?></div><div class="muted text-xs"><?php echo e($a->type_label); ?><?php echo e($a->institution ? ' · '.$a->institution : ''); ?><?php echo e($a->account_number ? ' · '.$a->account_number : ''); ?></div></div>
                </div>
                <?php if (! ($a->is_active)): ?><span class="badge-slate">Nonaktif</span><?php endif; ?>
            </div>
            <div class="mt-5 text-2xl font-extrabold tracking-tight <?php echo e($a->current_balance < 0 ? 'amount-out' : ''); ?>"><?php echo e(rupiah($a->current_balance)); ?></div>
            <?php if($a->low_balance_threshold && $a->current_balance < $a->low_balance_threshold): ?>
                <div class="badge-amber mt-2">⚠ Di bawah minimum <?php echo e(rupiah($a->low_balance_threshold, true)); ?></div>
            <?php endif; ?>
            <div class="mt-3 h-14"><canvas class="spark" data-color="<?php echo e($a->color); ?>" data-values="<?php echo e(json_encode($spark[$a->id])); ?>"></canvas></div>
            <div class="mt-3 flex gap-2 border-t border-theme pt-3">
                <a href="<?php echo e(route('transactions.index', ['account_id' => $a->id, 'period' => 'yearly'])); ?>" class="btn-ghost btn-sm flex-1">Mutasi</a>
                <button @click="$dispatch('open-modal', 'acc-<?php echo e($a->id); ?>')" class="btn-ghost btn-sm flex-1">Edit</button>
                <form method="POST" action="<?php echo e(route('accounts.destroy', $a)); ?>" onsubmit="return confirm('Hapus/nonaktifkan rekening ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'acc-'.e($a->id).'','title' => 'Edit Rekening']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'acc-'.e($a->id).'','title' => 'Edit Rekening']); ?>
            <form method="POST" action="<?php echo e(route('accounts.update', $a)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('accounts._form', ['a' => $a], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Simpan</button></form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'acc-new','title' => 'Rekening Baru']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'acc-new','title' => 'Rekening Baru']); ?>
    <form method="POST" action="<?php echo e(route('accounts.store')); ?>"><?php echo csrf_field(); ?> <?php echo $__env->make('accounts._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Tambah Rekening</button></form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script type="module">
    document.querySelectorAll('canvas.spark').forEach(el => {
        const vals = JSON.parse(el.dataset.values), c = el.dataset.color;
        makeChart(el, () => ({ type: 'line', data: { labels: vals.map((_, i) => i), datasets: [{ data: vals, borderColor: c, backgroundColor: (x) => gradient(x, c, .25), fill: true, tension: .4, pointRadius: 0, borderWidth: 2 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } }, scales: { x: { display: false }, y: { display: false } } } }));
    });
</script>
<?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/accounts/index.blade.php ENDPATH**/ ?>