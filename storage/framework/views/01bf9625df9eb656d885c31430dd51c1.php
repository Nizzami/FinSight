<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Laporan Keuangan','subtitle' => 'Laba rugi, neraca, arus kas · ekspor PDF & Excel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Laporan Keuangan','subtitle' => 'Laba rugi, neraca, arus kas · ekspor PDF & Excel']); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <?php echo $__env->make('partials.period-filter', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex gap-2">
        <a href="<?php echo e(route('reports.export', ['format' => 'pdf'] + $period->query())); ?>" class="btn-ghost">📄 Ekspor PDF</a>
        <a href="<?php echo e(route('reports.export', ['format' => 'xlsx'] + $period->query())); ?>" class="btn-success">📊 Ekspor Excel</a>
    </div>
</div>

<div class="seg mb-5">
    <?php $__currentLoopData = ['pl' => 'Laba Rugi', 'bs' => 'Neraca', 'cf' => 'Arus Kas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(request()->fullUrlWithQuery(['tab' => $k])); ?>" class="<?php echo e($tab === $k ? 'on' : ''); ?>"><?php echo e($l); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="mb-5 border-b border-theme pb-4 text-center">
            <div class="text-lg font-extrabold"><?php echo e(auth()->user()->company_name ?? auth()->user()->name); ?></div>
            <div class="font-semibold"><?php echo e(['pl' => 'Laporan Laba Rugi', 'bs' => 'Neraca', 'cf' => 'Laporan Arus Kas'][$tab]); ?></div>
            <div class="muted text-sm"><?php echo e($tab === 'bs' ? 'Per '.$bs['as_of']->translatedFormat('d F Y') : 'Periode '.$period->label()); ?></div>
        </div>

        <?php if($tab === 'pl'): ?>
            <?php echo $__env->make('reports._pl', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($tab === 'bs'): ?>
            <div class="grid gap-8 md:grid-cols-2">
                <div>
                    <div class="mb-2 text-xs font-bold uppercase tracking-wider text-indigo-500">Aset</div>
                    <?php $__currentLoopData = $bs['assets']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mt-3 text-sm font-semibold"><?php echo e($group); ?></div>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="flex justify-between py-1 pl-3 text-sm"><span class="muted"><?php echo e($i['name']); ?></span><span><?php echo e(rupiah($i['amount'])); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <div class="mt-3 flex justify-between border-t-2 border-theme pt-2 font-extrabold"><span>Total Aset</span><span><?php echo e(rupiah($bs['total_assets'])); ?></span></div>
                </div>
                <div>
                    <div class="mb-2 text-xs font-bold uppercase tracking-wider text-rose-500">Liabilitas</div>
                    <?php $__empty_1 = true; $__currentLoopData = $bs['liabilities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="flex justify-between py-1 pl-3 text-sm"><span class="muted"><?php echo e($i['name']); ?></span><span><?php echo e(rupiah($i['amount'])); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="muted text-sm">—</div><?php endif; ?>
                    <div class="mt-3 flex justify-between border-t border-theme pt-2 font-bold"><span>Total Liabilitas</span><span><?php echo e(rupiah($bs['total_liabilities'])); ?></span></div>
                    <div class="mb-2 mt-6 text-xs font-bold uppercase tracking-wider text-emerald-500">Ekuitas</div>
                    <div class="flex justify-between py-1 pl-3 text-sm"><span class="muted">Modal & laba ditahan</span><span><?php echo e(rupiah($bs['equity'])); ?></span></div>
                    <div class="mt-3 flex justify-between border-t-2 border-theme pt-2 font-extrabold"><span>Total Liabilitas + Ekuitas</span><span><?php echo e(rupiah($bs['total_liabilities'] + $bs['equity'])); ?></span></div>
                </div>
            </div>
        <?php else: ?>
            <?php $labels = ['operating' => 'Aktivitas Operasi', 'investing' => 'Aktivitas Investasi', 'financing' => 'Aktivitas Pendanaan']; ?>
            <div class="flex justify-between py-2 text-sm font-semibold"><span>Saldo kas awal periode</span><span><?php echo e(rupiah($cf['opening'])); ?></span></div>
            <?php $__currentLoopData = $labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mt-4 text-xs font-bold uppercase tracking-wider text-indigo-500"><?php echo e($l); ?></div>
                <?php $__empty_1 = true; $__currentLoopData = $cf['sections'][$k]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="flex justify-between py-1 pl-3 text-sm"><span class="muted"><?php echo e($i['name']); ?></span><span class="<?php echo e($i['amount'] < 0 ? 'amount-out' : 'amount-in'); ?>"><?php echo e(rupiah($i['amount'])); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="muted pl-3 text-sm">—</div><?php endif; ?>
                <div class="mt-1 flex justify-between border-t border-theme pt-2 text-sm font-bold"><span>Arus kas bersih <?php echo e(strtolower($l)); ?></span><span><?php echo e(rupiah($cf['totals'][$k])); ?></span></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="mt-5 flex justify-between border-t-2 border-theme pt-3 font-bold"><span>Kenaikan (penurunan) kas</span><span class="<?php echo e($cf['net'] >= 0 ? 'amount-in' : 'amount-out'); ?>"><?php echo e(rupiah($cf['net'])); ?></span></div>
            <div class="flex justify-between py-2 text-base font-extrabold"><span>Saldo kas akhir periode</span><span><?php echo e(rupiah($cf['closing'])); ?></span></div>
        <?php endif; ?>
    </div>

    <div class="space-y-5">
        <div class="card">
            <div class="card-title">Ringkasan</div>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><span class="muted">Pendapatan</span><b class="amount-in"><?php echo e(rupiah($pl['total_income'])); ?></b></div>
                <div class="flex justify-between"><span class="muted">Beban</span><b class="amount-out"><?php echo e(rupiah($pl['total_expense'])); ?></b></div>
                <div class="flex justify-between"><span class="muted">Laba bersih</span><b><?php echo e(rupiah($pl['net'])); ?></b></div>
                <div class="flex justify-between"><span class="muted">Margin</span><b><?php echo e($pl['margin']); ?>%</b></div>
                <div class="flex justify-between border-t border-theme pt-3"><span class="muted">Total aset</span><b><?php echo e(rupiah($bs['total_assets'])); ?></b></div>
                <div class="flex justify-between"><span class="muted">Total liabilitas</span><b><?php echo e(rupiah($bs['total_liabilities'])); ?></b></div>
                <div class="flex justify-between"><span class="muted">Debt-to-asset</span><b><?php echo e($bs['total_assets'] > 0 ? round($bs['total_liabilities'] / $bs['total_assets'] * 100, 1) : 0); ?>%</b></div>
            </div>
        </div>
        <div class="card">
            <div class="card-title">Komposisi Beban</div>
            <div class="mt-3 h-56"><canvas id="expPie"></canvas></div>
        </div>
        <div class="card-flat p-4 text-xs muted">📦 File Excel berisi 4 sheet: Laba Rugi, Neraca, Arus Kas, dan daftar Transaksi lengkap periode ini.</div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script type="module">
    const e = <?php echo json_encode($pl['expense']->values(), 15, 512) ?>;
    if (e.length) makeChart(document.getElementById('expPie'), () => ({ type: 'pie', data: { labels: e.map(x => x.name), datasets: [{ data: e.map(x => x.total), backgroundColor: e.map(x => x.color), borderWidth: 0 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { font: { size: 10 } } }, tooltip: { callbacks: { label: (c) => ` ${c.label}: ${rupiah(c.raw)}` } } } } }));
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/reports/index.blade.php ENDPATH**/ ?>