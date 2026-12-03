<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Target Keuangan','subtitle' => 'Tabungan, dana darurat, investasi & target profit bisnis']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Target Keuangan','subtitle' => 'Tabungan, dana darurat, investasi & target profit bisnis']); ?>
<?php $overall = $totalTarget > 0 ? round($totalProgress / $totalTarget * 100, 1) : 0; ?>
<div class="mb-5 grid gap-5 lg:grid-cols-3">
    <div class="glow relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-600 p-6 text-white shadow-xl shadow-emerald-500/20 lg:col-span-2">
        <div class="text-sm text-emerald-50">Total progres seluruh target dana</div>
        <div class="mt-2 text-4xl font-extrabold"><?php echo e(rupiah($totalProgress)); ?> <span class="text-lg font-semibold text-emerald-100">/ <?php echo e(rupiah($totalTarget)); ?></span></div>
        <div class="mt-4 h-3 overflow-hidden rounded-full bg-white/25"><div class="h-full rounded-full bg-white" style="width: <?php echo e(min(100, $overall)); ?>%"></div></div>
        <div class="mt-2 text-sm text-emerald-50"><?php echo e($overall); ?>% tercapai · <?php echo e($goals->count()); ?> target aktif</div>
    </div>
    <div class="card flex flex-col justify-center gap-3">
        <button @click="$dispatch('open-modal', 'goal-new')" class="btn-primary !py-3">+ Target Baru</button>
        <p class="muted text-center text-xs">Hubungkan target ke rekening (mis. reksa dana) agar progres ter-update otomatis dari saldo.</p>
    </div>
</div>

<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    <?php $__currentLoopData = $goals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $pct = $g->percent(); $prog = $g->progressAmount(); $need = $g->monthlyNeeded(); $circ = 2 * pi() * 40; ?>
        <div class="card">
            <div class="flex items-start gap-4">
                <div class="relative h-24 w-24 shrink-0">
                    <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90"><circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" class="text-slate-500/15" stroke-width="9"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="<?php echo e($g->color); ?>" stroke-width="9" stroke-linecap="round" stroke-dasharray="<?php echo e($circ); ?>" stroke-dashoffset="<?php echo e($circ * (1 - $pct / 100)); ?>"/></svg>
                    <div class="absolute inset-0 grid place-items-center"><div class="text-center"><div class="text-xl"><?php echo e($g->icon); ?></div><div class="text-xs font-extrabold"><?php echo e($pct); ?>%</div></div></div>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="badge-slate"><?php echo e($g->type_label); ?></span>
                    <div class="mt-1.5 font-bold leading-tight"><?php echo e($g->name); ?></div>
                    <div class="mt-1 text-lg font-extrabold"><?php echo e(rupiah($prog, true)); ?> <span class="muted text-xs font-medium">/ <?php echo e(rupiah($g->target_amount, true)); ?></span></div>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                <div class="card-flat p-2.5"><div class="muted">Tenggat</div><div class="font-semibold"><?php echo e($g->deadline ? $g->deadline->translatedFormat('d M Y') : '—'); ?></div></div>
                <div class="card-flat p-2.5"><div class="muted">Perlu / bulan</div><div class="font-semibold"><?php echo e($need !== null ? rupiah($need, true) : ($pct >= 100 ? 'Tercapai 🎉' : '—')); ?></div></div>
            </div>
            <div class="muted mt-2 text-[11px]"><?php echo e($g->type === 'profit' ? '⚡ Otomatis dari laba bersih '.now()->year : ($g->account ? '🔗 Terhubung ke '.$g->account->name : '✍ Dilacak manual')); ?></div>
            <div class="mt-4 flex gap-2 border-t border-theme pt-3">
                <?php if($g->type !== 'profit' && ! $g->account): ?><button @click="$dispatch('open-modal', 'contrib-<?php echo e($g->id); ?>')" class="btn-success btn-sm flex-1">+ Setor</button><?php endif; ?>
                <button @click="$dispatch('open-modal', 'goal-<?php echo e($g->id); ?>')" class="btn-ghost btn-sm flex-1">Edit</button>
                <form method="POST" action="<?php echo e(route('goals.destroy', $g)); ?>" onsubmit="return confirm('Hapus target?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'goal-'.e($g->id).'','title' => 'Edit Target']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'goal-'.e($g->id).'','title' => 'Edit Target']); ?><form method="POST" action="<?php echo e(route('goals.update', $g)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('goals._form', ['g' => $g], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Simpan</button></form> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'contrib-'.e($g->id).'','title' => 'Setor ke '.e($g->name).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'contrib-'.e($g->id).'','title' => 'Setor ke '.e($g->name).'']); ?>
            <form method="POST" action="<?php echo e(route('goals.contribute', $g)); ?>" class="space-y-4"><?php echo csrf_field(); ?>
                <div><label class="label">Jumlah (negatif untuk menarik)</label><input type="number" step="any" name="amount" class="input" required></div>
                <button class="btn-success w-full">Simpan</button>
            </form>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'goal-new','title' => 'Target Keuangan Baru','width' => 'max-w-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'goal-new','title' => 'Target Keuangan Baru','width' => 'max-w-xl']); ?><form method="POST" action="<?php echo e(route('goals.store')); ?>"><?php echo csrf_field(); ?> <?php echo $__env->make('goals._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Buat Target</button></form> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/goals/index.blade.php ENDPATH**/ ?>