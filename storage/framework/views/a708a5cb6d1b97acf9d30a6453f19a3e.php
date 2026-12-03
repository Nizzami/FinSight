<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Transaksi Berulang','subtitle' => 'Tagihan & pemasukan rutin dicatat otomatis sesuai jadwal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Transaksi Berulang','subtitle' => 'Tagihan & pemasukan rutin dicatat otomatis sesuai jadwal']); ?>
<div class="grid gap-5 sm:grid-cols-3">
    <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Biaya Rutin / Bulan','value' => rupiah($monthlyExpense),'tone' => 'red','icon' => '🔁','hint' => $items->where('is_active', true)->where('type', 'expense')->count().' jadwal aktif']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Biaya Rutin / Bulan','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($monthlyExpense)),'tone' => 'red','icon' => '🔁','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($items->where('is_active', true)->where('type', 'expense')->count().' jadwal aktif')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Pemasukan Rutin / Bulan','value' => rupiah($monthlyIncome),'tone' => 'green','icon' => '💼','hint' => $items->where('is_active', true)->where('type', 'income')->count().' jadwal aktif']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pemasukan Rutin / Bulan','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($monthlyIncome)),'tone' => 'green','icon' => '💼','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($items->where('is_active', true)->where('type', 'income')->count().' jadwal aktif')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
    <div class="card flex flex-col justify-center gap-2">
        <button @click="$dispatch('open-modal', 'rec-new')" class="btn-primary">+ Jadwal Baru</button>
        <form method="POST" action="<?php echo e(route('recurring.run')); ?>"><?php echo csrf_field(); ?><button class="btn-ghost w-full">⚡ Proses jatuh tempo sekarang</button></form>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card !p-0 xl:col-span-2">
        <div class="overflow-x-auto">
            <table class="table">
                <thead><tr><th>Jadwal</th><th>Frekuensi</th><th>Berikutnya</th><th class="text-right">Jumlah</th><th></th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="<?php echo e($r->is_active ? '' : 'opacity-50'); ?>">
                        <td><div class="flex items-center gap-3"><div class="grid h-9 w-9 place-items-center rounded-xl" style="background: <?php echo e($r->category->color ?? '#94a3b8'); ?>1f"><?php echo e($r->category->icon ?? '🔁'); ?></div>
                            <div><div class="font-semibold"><?php echo e($r->description); ?></div><div class="muted text-xs"><?php echo e($r->category->name ?? '-'); ?> · <?php echo e($r->account->name); ?></div></div></div></td>
                        <td><span class="badge-indigo"><?php echo e($r->schedule_label); ?></span></td>
                        <td class="text-sm"><?php echo e($r->is_active ? $r->next_run_date->translatedFormat('d M Y') : 'Dijeda'); ?><div class="muted text-[11px]"><?php echo e($r->last_run_at ? 'terakhir '.$r->last_run_at->diffForHumans() : 'belum pernah'); ?></div></td>
                        <td class="text-right font-bold <?php echo e($r->type === 'income' ? 'amount-in' : 'amount-out'); ?>"><?php echo e(rupiah($r->amount)); ?></td>
                        <td class="whitespace-nowrap text-right">
                            <form method="POST" action="<?php echo e(route('recurring.toggle', $r)); ?>" class="inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn-ghost btn-sm" title="<?php echo e($r->is_active ? 'Jeda' : 'Aktifkan'); ?>"><?php echo e($r->is_active ? '⏸' : '▶'); ?></button></form>
                            <button @click="$dispatch('open-modal', 'rec-<?php echo e($r->id); ?>')" class="btn-ghost btn-sm">✎</button>
                            <form method="POST" action="<?php echo e(route('recurring.destroy', $r)); ?>" class="inline" onsubmit="return confirm('Hapus jadwal?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-title">📅 30 Hari ke Depan</div>
        <div class="muted text-xs">Total keluar <?php echo e(rupiah($upcoming->where('r.type', 'expense')->sum('r.amount'))); ?></div>
        <div class="mt-4 max-h-[480px] space-y-1 overflow-y-auto scrollbar-thin">
            <?php $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3 rounded-xl px-2 py-2 hover:bg-slate-500/5">
                    <div class="w-11 shrink-0 rounded-lg bg-indigo-500/10 py-1 text-center"><div class="text-[10px] font-semibold uppercase text-indigo-500"><?php echo e($u['date']->translatedFormat('M')); ?></div><div class="text-sm font-extrabold"><?php echo e($u['date']->day); ?></div></div>
                    <div class="min-w-0 flex-1 truncate text-sm"><?php echo e($u['r']->description); ?></div>
                    <div class="text-sm font-bold <?php echo e($u['r']->type === 'income' ? 'amount-in' : 'amount-out'); ?>"><?php echo e(rupiah($u['r']->amount, true)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'rec-'.e($r->id).'','title' => 'Edit Jadwal','width' => 'max-w-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'rec-'.e($r->id).'','title' => 'Edit Jadwal','width' => 'max-w-xl']); ?><form method="POST" action="<?php echo e(route('recurring.update', $r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <input type="hidden" name="is_active" value="<?php echo e($r->is_active ? 1 : 0); ?>"> <?php echo $__env->make('recurring._form', ['r' => $r], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Simpan</button></form> <?php echo $__env->renderComponent(); ?>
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
<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'rec-new','title' => 'Transaksi Berulang Baru','width' => 'max-w-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'rec-new','title' => 'Transaksi Berulang Baru','width' => 'max-w-xl']); ?><form method="POST" action="<?php echo e(route('recurring.store')); ?>"><?php echo csrf_field(); ?> <?php echo $__env->make('recurring._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Buat Jadwal</button></form> <?php echo $__env->renderComponent(); ?>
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/recurring/index.blade.php ENDPATH**/ ?>