<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Kategori','subtitle' => 'Analisis pengeluaran & pemasukan per kategori']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Kategori','subtitle' => 'Analisis pengeluaran & pemasukan per kategori']); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        <div class="seg">
            <a href="<?php echo e(request()->fullUrlWithQuery(['type' => 'expense'])); ?>" class="<?php echo e($type === 'expense' ? 'on' : ''); ?>">💸 Pengeluaran</a>
            <a href="<?php echo e(request()->fullUrlWithQuery(['type' => 'income'])); ?>" class="<?php echo e($type === 'income' ? 'on' : ''); ?>">💰 Pemasukan</a>
        </div>
        <?php echo $__env->make('partials.period-filter', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <button @click="$dispatch('open-modal', 'manage-cat')" class="btn-ghost">⚙ Kelola Kategori</button>
</div>

<div class="grid gap-5 xl:grid-cols-5">
    <div class="card xl:col-span-2">
        <div class="card-title">Komposisi <?php echo e($type === 'expense' ? 'Pengeluaran' : 'Pemasukan'); ?></div>
        <div class="muted text-xs"><?php echo e($period->label()); ?> · total <?php echo e(rupiah($total)); ?></div>
        <?php if($rows->isEmpty()): ?>
            <div class="muted grid h-72 place-items-center text-sm">Tidak ada data pada periode ini</div>
        <?php else: ?>
            <div class="mx-auto mt-4 h-72 max-w-xs"><canvas id="pie"></canvas></div>
        <?php endif; ?>
    </div>
    <div class="card xl:col-span-3">
        <div class="card-title">Peringkat Kategori</div>
        <div class="muted text-xs">Dibandingkan periode sebelumnya</div>
        <div class="mt-4 space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-4">
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-lg" style="background: <?php echo e($c['color']); ?>1f"><?php echo e($c['icon']); ?></div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <a href="<?php echo e(route('transactions.index', $period->query() + ['category_id' => $c['category_id']])); ?>" class="truncate font-semibold hover:text-indigo-500"><?php echo e($c['name']); ?></a>
                            <span class="font-bold"><?php echo e(rupiah($c['total'])); ?></span>
                        </div>
                        <div class="progress mt-1.5"><div style="width: <?php echo e($c['percent']); ?>%; background: <?php echo e($c['color']); ?>"></div></div>
                        <div class="muted mt-1 flex justify-between text-[11px]">
                            <span><?php echo e($c['percent']); ?>% · <?php echo e($c['count']); ?> transaksi</span>
                            <?php if($c['change'] !== null): ?>
                                <?php $up = $c['change'] > 0; $bad = $type === 'expense' ? $up : ! $up; ?>
                                <span class="<?php echo e($bad ? 'text-rose-500' : 'text-emerald-500'); ?> font-semibold"><?php echo e($up ? '▲' : '▼'); ?> <?php echo e(abs($c['change'])); ?>% vs <?php echo e(rupiah($c['previous'], true)); ?></span>
                            <?php else: ?><span class="badge-indigo">baru</span><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="muted py-10 text-center text-sm">Belum ada data.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-5">
    <div class="card xl:col-span-3">
        <div class="card-title">Tren 6 Bulan — Top 5 Kategori</div>
        <div class="mt-4 h-72"><canvas id="trend"></canvas></div>
    </div>
    <div class="card !p-0 xl:col-span-2">
        <div class="px-5 pt-5 card-title"><?php echo e($type === 'expense' ? 'Pengeluaran' : 'Pemasukan'); ?> Terbesar</div>
        <div class="mt-3 divide-theme">
            <?php $__currentLoopData = $largest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('transactions.show', $t)); ?>" class="flex items-center gap-3 px-5 py-3 hover:bg-indigo-500/5">
                    <span class="text-lg"><?php echo e($t->category->icon ?? '•'); ?></span>
                    <div class="min-w-0 flex-1"><div class="truncate text-sm font-semibold"><?php echo e($t->description); ?></div><div class="muted text-[11px]"><?php echo e($t->date->translatedFormat('d M')); ?> · <?php echo e($t->category->name ?? '-'); ?></div></div>
                    <span class="text-sm font-bold <?php echo e($type === 'expense' ? 'amount-out' : 'amount-in'); ?>"><?php echo e(rupiah($t->amount, true)); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'manage-cat','title' => 'Kelola Kategori','width' => 'max-w-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'manage-cat','title' => 'Kelola Kategori','width' => 'max-w-2xl']); ?>
    <form method="POST" action="<?php echo e(route('categories.store')); ?>" class="grid grid-cols-12 gap-2">
        <?php echo csrf_field(); ?>
        <input name="icon" class="input col-span-2 text-center" placeholder="🏷️" maxlength="4">
        <input name="name" class="input col-span-4" placeholder="Nama kategori" required>
        <select name="type" class="input col-span-3"><option value="expense">Pengeluaran</option><option value="income">Pemasukan</option></select>
        <input type="color" name="color" value="#6366f1" class="input col-span-1 !p-1 h-[42px]">
        <button class="btn-primary col-span-2">Tambah</button>
    </form>
    <div class="mt-5 max-h-96 overflow-y-auto divide-theme scrollbar-thin">
        <?php $__currentLoopData = $allCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <form method="POST" action="<?php echo e(route('categories.update', $c)); ?>" class="grid grid-cols-12 items-center gap-2 py-2">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <input name="icon" value="<?php echo e($c->icon); ?>" class="input col-span-2 !py-1.5 text-center">
                <input name="name" value="<?php echo e($c->name); ?>" class="input col-span-4 !py-1.5">
                <select name="type" class="input col-span-2 !py-1.5 text-xs"><option value="expense" <?php if($c->type === 'expense'): echo 'selected'; endif; ?>>Keluar</option><option value="income" <?php if($c->type === 'income'): echo 'selected'; endif; ?>>Masuk</option></select>
                <input type="color" name="color" value="<?php echo e($c->color); ?>" class="input col-span-1 !p-1 h-9">
                <span class="muted col-span-1 text-center text-[11px]"><?php echo e($c->transactions_count); ?>×</span>
                <button class="btn-ghost btn-sm col-span-1">💾</button>
                <button form="del-cat-<?php echo e($c->id); ?>" class="btn-ghost btn-sm col-span-1 text-rose-500">🗑</button>
            </form>
            <form id="del-cat-<?php echo e($c->id); ?>" method="POST" action="<?php echo e(route('categories.destroy', $c)); ?>" onsubmit="return confirm('Hapus kategori <?php echo e($c->name); ?>?')" class="hidden"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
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
    const rows = <?php echo json_encode($rows->values(), 15, 512) ?>;
    const trend = <?php echo json_encode($trend, 15, 512) ?>;
    if (rows.length) makeChart(document.getElementById('pie'), () => ({
        type: 'doughnut',
        data: { labels: rows.map(r => r.name), datasets: [{ data: rows.map(r => r.total), backgroundColor: rows.map(r => r.color), borderWidth: 0, hoverOffset: 8 }] },
        options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => ` ${c.label}: ${rupiah(c.raw)} (${rows[c.dataIndex].percent}%)` } } } },
    }));
    makeChart(document.getElementById('trend'), () => ({
        type: 'bar',
        data: { labels: trend.labels, datasets: trend.datasets.map(d => ({ label: d.label, data: d.data, backgroundColor: d.color, borderRadius: 4, maxBarThickness: 36 })) },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom' } }, scales: { x: { stacked: true, grid: { display: false } }, y: { ...moneyAxis, stacked: true } } },
    }));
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/categories/index.blade.php ENDPATH**/ ?>