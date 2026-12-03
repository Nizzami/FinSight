<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Notifikasi','subtitle' => 'Financial alert: anggaran, jatuh tempo, saldo rendah, anomali & tagihan rutin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Notifikasi','subtitle' => 'Financial alert: anggaran, jatuh tempo, saldo rendah, anomali & tagihan rutin']); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="seg">
        <?php $__currentLoopData = ['' => 'Semua', 'budget' => 'Anggaran', 'due' => 'Jatuh Tempo', 'anomaly' => 'Anomali', 'low_balance' => 'Saldo', 'recurring' => 'Rutin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('alerts.index', ['type' => $k ?: null])); ?>" class="<?php echo e(request('type', '') === $k ? 'on' : ''); ?>"><?php echo e($l); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="flex gap-2">
        <form method="POST" action="<?php echo e(route('assistant.scan')); ?>"><?php echo csrf_field(); ?><button class="btn-ghost">🔍 Periksa sekarang</button></form>
        <form method="POST" action="<?php echo e(route('alerts.readAll')); ?>"><?php echo csrf_field(); ?><button class="btn-ghost">✓ Tandai semua dibaca</button></form>
    </div>
</div>
<div class="card !p-0 divide-theme">
    <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $st = ['danger' => ['bg-rose-500/12 text-rose-500', '🚨'], 'warning' => ['bg-amber-500/15 text-amber-500', '⚠️'], 'info' => ['bg-sky-500/12 text-sky-500', 'ℹ️']][$a->level] ?? ['bg-slate-500/10', '•']; ?>
        <div class="flex items-start gap-4 px-5 py-4 <?php echo e($a->read_at ? 'opacity-60' : ''); ?>">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl <?php echo e($st[0]); ?>"><?php echo e($st[1]); ?></div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2"><span class="font-semibold"><?php echo e($a->title); ?></span><?php if (! ($a->read_at)): ?><span class="h-2 w-2 rounded-full bg-indigo-500"></span><?php endif; ?></div>
                <div class="muted text-sm"><?php echo e($a->message); ?></div>
                <div class="muted mt-1 text-[11px]"><?php echo e($a->created_at->translatedFormat('d M Y H:i')); ?> · <?php echo e($a->created_at->diffForHumans()); ?></div>
            </div>
            <div class="flex gap-1">
                <?php if($a->link): ?><a href="<?php echo e(route('alerts.read', $a)); ?>" class="btn-ghost btn-sm">Buka</a><?php endif; ?>
                <form method="POST" action="<?php echo e(route('alerts.destroy', $a)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ghost btn-sm">✕</button></form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="py-16 text-center"><div class="text-4xl">🔔</div><div class="mt-2 font-semibold">Tidak ada notifikasi</div></div>
    <?php endif; ?>
</div>
<div class="mt-4"><?php echo e($alerts->links()); ?></div>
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/alerts/index.blade.php ENDPATH**/ ?>