<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Cash Flow','subtitle' => 'Pergerakan uang masuk & keluar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Cash Flow','subtitle' => 'Pergerakan uang masuk & keluar']); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <?php echo $__env->make('partials.period-filter', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="seg">
        <span class="px-2 py-1.5 text-[11px] font-semibold muted">Tampilan:</span>
        <?php $__currentLoopData = ['day' => 'Harian', 'week' => 'Mingguan', 'month' => 'Bulanan', 'year' => 'Tahunan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(request()->fullUrlWithQuery(['view' => $k])); ?>" class="<?php echo e($gran === $k ? 'on' : ''); ?>"><?php echo e($l); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Saldo Awal','value' => rupiah($opening),'tone' => 'slate','icon' => '◐','hint' => $start->translatedFormat('d M Y')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Saldo Awal','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($opening)),'tone' => 'slate','icon' => '◐','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($start->translatedFormat('d M Y'))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Total Masuk','value' => rupiah($summary['income']),'tone' => 'green','icon' => '↓','hint' => 'rata-rata '.rupiah($avgIn, true).' / '.['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Masuk','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['income'])),'tone' => 'green','icon' => '↓','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('rata-rata '.rupiah($avgIn, true).' / '.['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Total Keluar','value' => rupiah($summary['expense']),'tone' => 'red','icon' => '↑','hint' => 'rata-rata '.rupiah($avgOut, true).' / '.['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Keluar','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['expense'])),'tone' => 'red','icon' => '↑','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('rata-rata '.rupiah($avgOut, true).' / '.['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Saldo Akhir','value' => rupiah($closing),'tone' => 'indigo','icon' => '◑','change' => \App\Services\FinanceService::change($closing, $opening)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Saldo Akhir','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($closing)),'tone' => 'indigo','icon' => '◑','change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\App\Services\FinanceService::change($closing, $opening))]); ?>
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
</div>

<div class="card mt-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><div class="card-title">Uang Masuk vs Keluar</div><div class="muted text-xs">Batang = arus kas, garis = arus bersih</div></div>
        <div class="flex gap-4 text-xs">
            <?php if($best): ?><div><span class="muted">Terbaik:</span> <b class="amount-in"><?php echo e($best['label']); ?> (<?php echo e(rupiah($best['value'], true)); ?>)</b></div><?php endif; ?>
            <?php if($worst): ?><div><span class="muted">Terendah:</span> <b class="amount-out"><?php echo e($worst['label']); ?> (<?php echo e(rupiah($worst['value'], true)); ?>)</b></div><?php endif; ?>
        </div>
    </div>
    <div class="mt-4 h-80"><canvas id="flowChart"></canvas></div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="card-title">Saldo Berjalan</div>
        <div class="muted text-xs">Total saldo seluruh rekening di akhir setiap <?php echo e(['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran]); ?></div>
        <div class="mt-4 h-64"><canvas id="balChart"></canvas></div>
    </div>
    <div class="card">
        <div class="card-title">Pola Pengeluaran Mingguan</div>
        <div class="muted text-xs">Total pengeluaran per hari dalam seminggu</div>
        <div class="mt-4 h-64"><canvas id="dowChart"></canvas></div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-1">
        <div class="card-title">Arus per Rekening</div>
        <div class="mt-4 space-y-4">
            <?php $maxAcc = max(1, $byAccount->max(fn ($a) => max($a['in'], $a['out']))); ?>
            <?php $__currentLoopData = $byAccount; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="mb-1 flex justify-between text-sm"><span class="font-semibold"><?php echo e($a['name']); ?></span><span class="<?php echo e($a['in'] - $a['out'] >= 0 ? 'amount-in' : 'amount-out'); ?> text-xs font-bold"><?php echo e(rupiah($a['in'] - $a['out'], true)); ?></span></div>
                    <div class="flex h-2 gap-1"><div class="rounded-full bg-emerald-500" style="width: <?php echo e($a['in'] / $maxAcc * 50); ?>%"></div><div class="rounded-full bg-rose-500" style="width: <?php echo e($a['out'] / $maxAcc * 50); ?>%"></div></div>
                    <div class="muted mt-1 flex justify-between text-[11px]"><span>Masuk <?php echo e(rupiah($a['in'], true)); ?></span><span>Keluar <?php echo e(rupiah($a['out'], true)); ?></span></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div class="card !p-0 xl:col-span-2">
        <div class="px-5 pt-5 card-title">Rincian per Periode</div>
        <div class="mt-3 max-h-[420px] overflow-auto scrollbar-thin">
            <table class="table">
                <thead class="sticky top-0"><tr><th>Periode</th><th class="text-right">Masuk</th><th class="text-right">Keluar</th><th class="text-right">Bersih</th><th class="text-right">Saldo</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = array_reverse(array_keys($series['labels'])); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($series['income'][$i] == 0 && $series['expense'][$i] == 0) continue; ?>
                    <tr>
                        <td class="font-medium"><?php echo e($series['labels'][$i]); ?></td>
                        <td class="amount-in text-right"><?php echo e(rupiah($series['income'][$i])); ?></td>
                        <td class="amount-out text-right"><?php echo e(rupiah($series['expense'][$i])); ?></td>
                        <td class="text-right font-bold <?php echo e($series['net'][$i] >= 0 ? 'amount-in' : 'amount-out'); ?>"><?php echo e(rupiah($series['net'][$i])); ?></td>
                        <td class="text-right"><?php echo e(rupiah($series['balance'][$i])); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script type="module">
    const s = <?php echo json_encode($series, 15, 512) ?>;
    makeChart(document.getElementById('flowChart'), () => ({
        data: { labels: s.labels, datasets: [
            { type: 'bar', label: 'Masuk', data: s.income, backgroundColor: '#10b981', borderRadius: 6, maxBarThickness: 28 },
            { type: 'bar', label: 'Keluar', data: s.expense.map(v => -v), backgroundColor: '#f43f5e', borderRadius: 6, maxBarThickness: 28 },
            { type: 'line', label: 'Bersih', data: s.net, borderColor: '#6366f1', backgroundColor: '#6366f1', tension: .35, pointRadius: 2, borderWidth: 2.5 },
        ] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top', align: 'end' }, tooltip: { callbacks: { label: (c) => ` ${c.dataset.label}: ${rupiah(Math.abs(c.raw))}` } } },
            scales: { x: { stacked: true, grid: { display: false }, ticks: { maxTicksLimit: 16 } }, y: { ...moneyAxis, stacked: false } } },
    }));
    makeChart(document.getElementById('balChart'), () => ({
        type: 'line',
        data: { labels: s.labels, datasets: [{ label: 'Saldo', data: s.balance, borderColor: '#8b5cf6', backgroundColor: (c) => gradient(c, '#8b5cf6', .3), fill: true, tension: .35, pointRadius: 0, borderWidth: 2.5 }] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } }, y: moneyAxis } },
    }));
    makeChart(document.getElementById('dowChart'), () => ({
        type: 'bar',
        data: { labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'], datasets: [{ label: 'Pengeluaran', data: <?php echo json_encode($weekday, 15, 512) ?>, backgroundColor: (c) => { const d = c.dataset.data; const m = Math.max(...d); return d[c.dataIndex] === m ? '#f43f5e' : '#f43f5e55'; }, borderRadius: 8 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: moneyAxis } },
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/cashflow/index.blade.php ENDPATH**/ ?>