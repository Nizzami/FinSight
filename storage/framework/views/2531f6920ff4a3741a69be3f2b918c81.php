<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Budgeting','subtitle' => 'Anggaran per kategori vs pengeluaran aktual']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Budgeting','subtitle' => 'Anggaran per kategori vs pengeluaran aktual']); ?>
<?php
    $chartRows = $rows->map(fn ($r) => ['name' => $r['budget']->category->name, 'budget' => $r['budget']->amount, 'spent' => $r['spent'], 'state' => $r['state']])->values();
    $pctAll = $totalBudget > 0 ? round($totalSpent / $totalBudget * 100, 1) : 0; ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex items-center gap-2"><input type="month" name="month" value="<?php echo e($ref->format('Y-m')); ?>" class="input !w-auto" onchange="this.form.submit()"></form>
    <button @click="$dispatch('open-modal', 'budget-new')" class="btn-primary">+ Anggaran</button>
</div>

<div class="grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-1">
        <div class="card-title">Total Anggaran Bulanan</div>
        <div class="muted text-xs"><?php echo e($ref->translatedFormat('F Y')); ?></div>
        <div class="relative mx-auto mt-4 h-48 w-48"><canvas id="gauge"></canvas>
            <div class="pointer-events-none absolute inset-0 grid place-items-center pt-10 text-center"><div><div class="text-3xl font-extrabold"><?php echo e($pctAll); ?>%</div><div class="muted text-xs">terpakai</div></div></div></div>
        <div class="mt-2 grid grid-cols-2 gap-3 text-center">
            <div class="card-flat p-3"><div class="muted text-[11px] uppercase">Terpakai</div><div class="font-bold"><?php echo e(rupiah($totalSpent, true)); ?></div></div>
            <div class="card-flat p-3"><div class="muted text-[11px] uppercase">Sisa</div><div class="font-bold <?php echo e($totalBudget - $totalSpent < 0 ? 'amount-out' : 'amount-in'); ?>"><?php echo e(rupiah($totalBudget - $totalSpent, true)); ?></div></div>
        </div>
    </div>
    <div class="card xl:col-span-2">
        <div class="card-title">Anggaran vs Aktual</div>
        <div class="mt-4 h-72"><canvas id="bva"></canvas></div>
    </div>
</div>

<div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $b = $r['budget']; $col = ['over' => '#f43f5e', 'warning' => '#f59e0b', 'safe' => '#10b981'][$r['state']]; ?>
        <div class="card">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3"><div class="grid h-10 w-10 place-items-center rounded-xl text-lg" style="background: <?php echo e($b->category->color); ?>1f"><?php echo e($b->category->icon); ?></div>
                    <div><div class="font-bold"><?php echo e($b->category->name); ?></div><div class="muted text-xs"><?php echo e($b->period === 'monthly' ? 'Bulanan' : 'Tahunan'); ?> · alert <?php echo e($b->alert_threshold); ?>%</div></div></div>
                <span class="<?php echo e(['over' => 'badge-red', 'warning' => 'badge-amber', 'safe' => 'badge-green'][$r['state']]); ?>"><?php echo e(['over' => 'Melebihi', 'warning' => 'Waspada', 'safe' => 'Aman'][$r['state']]); ?></span>
            </div>
            <div class="mt-4 flex items-end justify-between"><div class="text-xl font-extrabold"><?php echo e(rupiah($r['spent'])); ?></div><div class="muted text-sm">/ <?php echo e(rupiah($b->amount)); ?></div></div>
            <div class="progress relative mt-2 !h-2.5">
                <div style="width: <?php echo e(min(100, $r['percent'])); ?>%; background: <?php echo e($col); ?>"></div>
                <span class="absolute top-0 h-full w-0.5 bg-slate-400" style="left: <?php echo e($b->alert_threshold); ?>%"></span>
            </div>
            <div class="mt-2 flex justify-between text-xs"><span class="font-semibold" style="color: <?php echo e($col); ?>"><?php echo e($r['percent']); ?>%</span>
                <span class="muted"><?php echo e($r['remaining'] >= 0 ? 'Sisa '.rupiah($r['remaining'], true) : 'Lebih '.rupiah(-$r['remaining'], true)); ?></span></div>
            <?php if($r['projected'] > $b->amount && $r['state'] !== 'over'): ?>
                <div class="mt-3 rounded-lg bg-amber-500/10 px-3 py-2 text-xs text-amber-700 dark:text-amber-300">📈 Proyeksi akhir periode <?php echo e(rupiah($r['projected'], true)); ?> — berisiko melebihi anggaran.</div>
            <?php endif; ?>
            <div class="mt-4 flex gap-2 border-t border-theme pt-3">
                <a href="<?php echo e(route('transactions.index', ['category_id' => $b->category_id, 'period' => $b->period === 'yearly' ? 'yearly' : 'monthly'])); ?>" class="btn-ghost btn-sm flex-1">Transaksi</a>
                <button @click="$dispatch('open-modal', 'budget-<?php echo e($b->id); ?>')" class="btn-ghost btn-sm flex-1">Edit</button>
                <form method="POST" action="<?php echo e(route('budgets.destroy', $b)); ?>" onsubmit="return confirm('Hapus anggaran?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'budget-'.e($b->id).'','title' => 'Edit Anggaran '.e($b->category->name).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'budget-'.e($b->id).'','title' => 'Edit Anggaran '.e($b->category->name).'']); ?>
            <form method="POST" action="<?php echo e(route('budgets.update', $b)); ?>" class="space-y-4"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <input type="hidden" name="category_id" value="<?php echo e($b->category_id); ?>">
                <div><label class="label">Jumlah</label><input type="number" name="amount" value="<?php echo e($b->amount); ?>" class="input" required></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="label">Periode</label><select name="period" class="input"><option value="monthly" <?php if($b->period === 'monthly'): echo 'selected'; endif; ?>>Bulanan</option><option value="yearly" <?php if($b->period === 'yearly'): echo 'selected'; endif; ?>>Tahunan</option></select></div>
                    <div><label class="label">Alert pada (%)</label><input type="number" name="alert_threshold" value="<?php echo e($b->alert_threshold); ?>" min="10" max="100" class="input"></div>
                </div>
                <button class="btn-primary w-full">Simpan</button>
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

<?php if($unbudgeted->isNotEmpty()): ?>
    <div class="card mt-5">
        <div class="card-title">⚠ Pengeluaran Tanpa Anggaran</div>
        <div class="muted text-xs">Kategori ini punya pengeluaran bulan ini tetapi belum dianggarkan</div>
        <div class="mt-4 flex flex-wrap gap-3">
            <?php $__currentLoopData = $unbudgeted; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button @click="$dispatch('open-modal', 'budget-new')" class="card-flat flex items-center gap-2 px-4 py-2.5 text-sm hover:border-indigo-500"><?php echo e($u['icon']); ?> <?php echo e($u['name']); ?> <b><?php echo e(rupiah($u['total'], true)); ?></b></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'budget-new','title' => 'Anggaran Baru']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'budget-new','title' => 'Anggaran Baru']); ?>
    <form method="POST" action="<?php echo e(route('budgets.store')); ?>" class="space-y-4" x-data="{ cat: '', suggest: <?php echo \Illuminate\Support\Js::from($suggest)->toHtml() ?> }"><?php echo csrf_field(); ?>
        <div><label class="label">Kategori Pengeluaran</label><select name="category_id" x-model="cat" class="input" required><option value="">— pilih —</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->icon); ?> <?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Jumlah</label><input type="number" name="amount" class="input" required x-ref="amt">
            <button type="button" x-show="cat && suggest[cat] > 0" @click="$refs.amt.value = suggest[cat]" class="mt-1.5 text-xs font-semibold text-indigo-500">💡 Gunakan rata-rata 3 bulan: <span x-text="rupiah(suggest[cat])"></span></button></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="label">Periode</label><select name="period" class="input"><option value="monthly">Bulanan</option><option value="yearly">Tahunan</option></select></div>
            <div><label class="label">Alert pada (%)</label><input type="number" name="alert_threshold" value="80" min="10" max="100" class="input"></div>
        </div>
        <button class="btn-primary w-full">Simpan Anggaran</button>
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

<?php $__env->startPush('scripts'); ?>
<script type="module">
    const rows = <?php echo json_encode($chartRows); ?>;
    makeChart(document.getElementById('bva'), () => ({
        type: 'bar',
        data: { labels: rows.map(r => r.name), datasets: [
            { label: 'Anggaran', data: rows.map(r => r.budget), backgroundColor: '#6366f133', borderColor: '#6366f1', borderWidth: 1.5, borderRadius: 6, maxBarThickness: 30 },
            { label: 'Aktual', data: rows.map(r => r.spent), backgroundColor: rows.map(r => ({ over: '#f43f5e', warning: '#f59e0b', safe: '#10b981' })[r.state]), borderRadius: 6, maxBarThickness: 30 },
        ] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'top', align: 'end' } }, scales: { x: { grid: { display: false } }, y: moneyAxis } },
    }));
    const p = <?php echo e(min(100, $pctAll)); ?>;
    makeChart(document.getElementById('gauge'), () => ({
        type: 'doughnut',
        data: { datasets: [{ data: [p, 100 - p], backgroundColor: [p >= 100 ? '#f43f5e' : p >= 80 ? '#f59e0b' : '#6366f1', '#94a3b822'], borderWidth: 0 }] },
        options: { rotation: -90, circumference: 180, cutout: '78%', plugins: { legend: { display: false }, tooltip: { enabled: false } } },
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/budgets/index.blade.php ENDPATH**/ ?>