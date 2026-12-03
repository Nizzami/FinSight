<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Overview','subtitle' => 'Ringkasan kondisi keuangan · '.e($period->label()).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Overview','subtitle' => 'Ringkasan kondisi keuangan · '.e($period->label()).'']); ?>
<?php
    $hc = ['emerald' => '#10b981', 'teal' => '#14b8a6', 'amber' => '#f59e0b', 'rose' => '#f43f5e'][$health['color']];
    $circ = 2 * pi() * 52;
?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <div class="text-sm muted"><?php echo e(now()->translatedFormat('l, d F Y')); ?></div>
        <div class="text-2xl font-extrabold tracking-tight">Halo, <?php echo e(explode(' ', auth()->user()->name)[0]); ?> 👋</div>
    </div>
    <?php echo $__env->make('partials.period-filter', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<div class="grid gap-5 xl:grid-cols-3">
    
    <div class="glow relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 p-6 text-white shadow-2xl shadow-indigo-600/25 xl:col-span-2 animate-in">
        <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative flex flex-wrap items-start justify-between gap-6">
            <div>
                <div class="text-sm font-medium text-indigo-100">Total Saldo · <?php echo e($accounts->where('is_active', true)->count()); ?> rekening</div>
                <div class="mt-2 text-4xl font-extrabold tracking-tight sm:text-5xl"><?php echo e(rupiah($balance)); ?></div>
                <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                    <?php if($changes['balance'] !== null): ?>
                        <span class="rounded-full bg-white/20 px-2.5 py-0.5 font-semibold"><?php echo e($changes['balance'] >= 0 ? '▲' : '▼'); ?> <?php echo e(number_format(abs($changes['balance']), 1, ',', '.')); ?>%</span>
                    <?php endif; ?>
                    <span class="text-indigo-100">sejak awal periode</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-2xl bg-white/12 px-4 py-3 backdrop-blur"><div class="text-indigo-100 text-xs">Piutang aktif</div><div class="mt-0.5 font-bold"><?php echo e(rupiah($debts['receivable'], true)); ?></div></div>
                <div class="rounded-2xl bg-white/12 px-4 py-3 backdrop-blur"><div class="text-indigo-100 text-xs">Utang aktif</div><div class="mt-0.5 font-bold"><?php echo e(rupiah($debts['payable'], true)); ?></div></div>
                <div class="rounded-2xl bg-white/12 px-4 py-3 backdrop-blur"><div class="text-indigo-100 text-xs">Runway kas</div><div class="mt-0.5 font-bold"><?php echo e($health['runway']); ?> bulan</div></div>
                <div class="rounded-2xl bg-white/12 px-4 py-3 backdrop-blur"><div class="text-indigo-100 text-xs">Posisi bersih</div><div class="mt-0.5 font-bold"><?php echo e(rupiah($balance + $debts['receivable'] - $debts['payable'], true)); ?></div></div>
            </div>
        </div>
        <div class="relative mt-6 flex gap-3 overflow-x-auto pb-1 scrollbar-thin">
            <?php $__currentLoopData = $accounts->where('is_active', true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="min-w-[150px] rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                    <div class="flex items-center gap-2 text-xs text-indigo-100"><span><?php echo e($a->icon); ?></span><span class="truncate"><?php echo e($a->name); ?></span></div>
                    <div class="mt-1 font-bold <?php echo e($a->current_balance < 0 ? 'text-rose-200' : ''); ?>"><?php echo e(rupiah($a->current_balance, true)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="card flex flex-col animate-in">
        <div class="flex items-center justify-between">
            <div class="card-title">Kondisi Keuangan</div>
            <a href="<?php echo e(route('assistant.index')); ?>" class="badge-indigo">Analisis AI →</a>
        </div>
        <div class="mt-3 flex items-center gap-5">
            <div class="relative h-32 w-32 shrink-0">
                <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90">
                    <circle cx="60" cy="60" r="52" fill="none" stroke="currentColor" class="text-slate-500/15" stroke-width="11"/>
                    <circle cx="60" cy="60" r="52" fill="none" stroke="<?php echo e($hc); ?>" stroke-width="11" stroke-linecap="round" stroke-dasharray="<?php echo e($circ); ?>" stroke-dashoffset="<?php echo e($circ * (1 - $health['score'] / 100)); ?>" style="transition: stroke-dashoffset 1s"/>
                </svg>
                <div class="absolute inset-0 grid place-items-center text-center">
                    <div><div class="text-3xl font-extrabold"><?php echo e($health['score']); ?></div><div class="muted text-[10px] font-semibold uppercase">dari 100</div></div>
                </div>
            </div>
            <div class="min-w-0 flex-1 space-y-2 text-sm">
                <div class="text-lg font-bold" style="color: <?php echo e($hc); ?>"><?php echo e($health['label']); ?></div>
                <div class="flex justify-between"><span class="muted">Margin bersih</span><b><?php echo e($health['savings_rate']); ?>%</b></div>
                <div class="flex justify-between"><span class="muted">Likuiditas</span><b><?php echo e($health['liquidity']); ?>×</b></div>
                <div class="flex justify-between"><span class="muted">Budget on-track</span><b><?php echo e($health['budget_ok']); ?>%</b></div>
            </div>
        </div>
        <p class="muted mt-auto pt-4 text-xs">Dihitung dari runway kas, margin 3 bulan terakhir, rasio aset lancar terhadap utang, dan kepatuhan anggaran.</p>
    </div>
</div>

<div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Pemasukan','value' => rupiah($summary['income']),'change' => $changes['income'],'tone' => 'green','icon' => '↓']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pemasukan','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['income'])),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($changes['income']),'tone' => 'green','icon' => '↓']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Pengeluaran','value' => rupiah($summary['expense']),'change' => $changes['expense'],'invert' => true,'tone' => 'red','icon' => '↑']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pengeluaran','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['expense'])),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($changes['expense']),'invert' => true,'tone' => 'red','icon' => '↑']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Profit Bersih','value' => rupiah($summary['profit']),'change' => $changes['profit'],'tone' => 'indigo','icon' => '★']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Profit Bersih','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['profit'])),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($changes['profit']),'tone' => 'indigo','icon' => '★']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Margin Profit','value' => number_format($summary['margin'], 1, ',', '.').'%','tone' => 'amber','icon' => '%','hint' => $summary['count'].' transaksi pada periode ini']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Margin Profit','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($summary['margin'], 1, ',', '.').'%'),'tone' => 'amber','icon' => '%','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($summary['count'].' transaksi pada periode ini')]); ?>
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

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div><div class="card-title">Arus Kas</div><div class="muted text-xs">Uang masuk, keluar & saldo berjalan</div></div>
            <a href="<?php echo e(route('cashflow', $period->query())); ?>" class="text-xs font-semibold text-indigo-500 hover:underline">Detail cash flow →</a>
        </div>
        <div class="mt-4 h-72"><canvas id="cashChart"></canvas></div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between">
            <div><div class="card-title">Pengeluaran per Kategori</div><div class="muted text-xs"><?php echo e($period->label()); ?></div></div>
            <a href="<?php echo e(route('categories.index', $period->query())); ?>" class="text-xs font-semibold text-indigo-500 hover:underline">Semua →</a>
        </div>
        <?php if($categories->isEmpty()): ?>
            <div class="muted grid h-64 place-items-center text-sm">Belum ada pengeluaran</div>
        <?php else: ?>
            <div class="relative mx-auto mt-3 h-44 w-44">
                <canvas id="catChart"></canvas>
                <div class="pointer-events-none absolute inset-0 grid place-items-center text-center"><div><div class="muted text-[10px] font-semibold uppercase">Total</div><div class="text-sm font-extrabold"><?php echo e(rupiah($summary['expense'], true)); ?></div></div></div>
            </div>
            <div class="mt-4 space-y-2.5">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: <?php echo e($c['color']); ?>"></span>
                        <span class="flex-1 truncate"><?php echo e($c['icon']); ?> <?php echo e($c['name']); ?></span>
                        <span class="muted text-xs"><?php echo e($c['percent']); ?>%</span>
                        <span class="w-24 text-right font-semibold"><?php echo e(rupiah($c['total'], true)); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-2 xl:grid-cols-4">
    <div class="card lg:col-span-2">
        <div class="card-title">Tren 6 Bulan</div>
        <div class="muted text-xs">Pemasukan vs pengeluaran vs profit</div>
        <div class="mt-4 h-64"><canvas id="histChart"></canvas></div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between"><div class="card-title">Anggaran Bulan Ini</div><a href="<?php echo e(route('budgets.index')); ?>" class="text-xs font-semibold text-indigo-500">Kelola →</a></div>
        <div class="mt-4 space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $col = ['over' => 'bg-rose-500', 'warning' => 'bg-amber-500', 'safe' => 'bg-emerald-500'][$b['state']]; ?>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-sm"><span class="truncate font-medium"><?php echo e($b['budget']->category->icon); ?> <?php echo e($b['budget']->category->name); ?></span><span class="text-xs font-bold <?php echo e($b['state'] === 'over' ? 'text-rose-500' : ($b['state'] === 'warning' ? 'text-amber-500' : 'muted')); ?>"><?php echo e($b['percent']); ?>%</span></div>
                    <div class="progress"><div class="<?php echo e($col); ?>" style="width: <?php echo e(min(100, $b['percent'])); ?>%"></div></div>
                    <div class="muted mt-1 text-[11px]"><?php echo e(rupiah($b['spent'], true)); ?> / <?php echo e(rupiah($b['budget']->amount, true)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="muted py-8 text-center text-sm">Belum ada anggaran. <a href="<?php echo e(route('budgets.index')); ?>" class="text-indigo-500">Buat sekarang</a></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between"><div class="card-title">Jatuh Tempo Terdekat</div><a href="<?php echo e(route('debts.index')); ?>" class="text-xs font-semibold text-indigo-500">Semua →</a></div>
        <div class="mt-3 divide-theme">
            <?php $__empty_1 = true; $__currentLoopData = $debts['upcoming']->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-3 py-2.5">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-xs font-bold <?php echo e($d->type === 'receivable' ? 'bg-emerald-500/12 text-emerald-500' : 'bg-rose-500/12 text-rose-500'); ?>"><?php echo e($d->type === 'receivable' ? 'AR' : 'AP'); ?></div>
                    <div class="min-w-0 flex-1"><div class="truncate text-sm font-semibold"><?php echo e($d->contact_name); ?></div>
                        <div class="text-[11px] <?php echo e($d->days_to_due < 0 ? 'text-rose-500 font-semibold' : 'muted'); ?>"><?php echo e($d->days_to_due < 0 ? 'Telat '.abs($d->days_to_due).' hari' : ($d->days_to_due === 0 ? 'Hari ini' : $d->days_to_due.' hari lagi')); ?></div></div>
                    <div class="text-right text-sm font-bold"><?php echo e(rupiah($d->remaining, true)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="muted py-8 text-center text-sm">Tidak ada tagihan dalam 14 hari 🎉</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card !p-0 xl:col-span-2">
        <div class="flex items-center justify-between px-5 pt-5"><div class="card-title">Transaksi Terbaru</div><a href="<?php echo e(route('transactions.index')); ?>" class="text-xs font-semibold text-indigo-500">Lihat semua →</a></div>
        <div class="mt-3 overflow-x-auto">
            <table class="table">
                <tbody>
                <?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo $__env->make('partials.tx-row', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="muted hidden whitespace-nowrap text-xs md:table-cell"><?php echo e($t->date->translatedFormat('d M Y')); ?></td>
                        <td class="hidden md:table-cell"><span class="badge-slate"><?php echo e($t->payment_method_label); ?></span></td>
                        <td class="whitespace-nowrap text-right font-bold <?php echo e($t->type === 'income' ? 'amount-in' : ($t->type === 'expense' ? 'amount-out' : 'text-sky-500')); ?>"><?php echo e($t->type === 'income' ? '+' : ($t->type === 'expense' ? '−' : '')); ?><?php echo e(rupiah($t->amount)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-title">Aksi Cepat</div>
        <div class="mt-4 grid grid-cols-2 gap-3">
            <?php $__currentLoopData = [
                [route('transactions.create', ['type' => 'income']), '💰', 'Catat Pemasukan', 'from-emerald-500/15'],
                [route('transactions.create', ['type' => 'expense']), '💸', 'Catat Pengeluaran', 'from-rose-500/15'],
                [route('receipts.scan'), '🧾', 'Scan Struk', 'from-violet-500/15'],
                [route('transactions.create', ['type' => 'transfer']), '⇄', 'Transfer Antar Rekening', 'from-sky-500/15'],
                [route('reports.index'), '📄', 'Ekspor Laporan', 'from-amber-500/15'],
                [route('assistant.index'), '🤖', 'Tanya AI', 'from-indigo-500/15'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $ic, $lbl, $g]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($href); ?>" class="card-flat group bg-gradient-to-br <?php echo e($g); ?> to-transparent p-4 transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="text-2xl transition group-hover:scale-110"><?php echo e($ic); ?></div>
                    <div class="mt-2 text-xs font-semibold leading-tight"><?php echo e($lbl); ?></div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script type="module">
    const s = <?php echo json_encode($series, 15, 512) ?>;
    const h = <?php echo json_encode($history, 15, 512) ?>;
    const cats = <?php echo json_encode($categories->values(), 15, 512) ?>;

    makeChart(document.getElementById('cashChart'), () => ({
        data: {
            labels: s.labels,
            datasets: [
                { type: 'bar', label: 'Pemasukan', data: s.income, backgroundColor: '#10b981', borderRadius: 6, maxBarThickness: 18, order: 2 },
                { type: 'bar', label: 'Pengeluaran', data: s.expense, backgroundColor: '#f43f5e', borderRadius: 6, maxBarThickness: 18, order: 3 },
                { type: 'line', label: 'Saldo', data: s.balance, borderColor: '#6366f1', backgroundColor: (c) => gradient(c, '#6366f1', .18), fill: true, tension: .35, pointRadius: 0, borderWidth: 2.5, yAxisID: 'y1', order: 1 },
            ],
        },
        options: {
            maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top', align: 'end' } },
            scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 12 } }, y: moneyAxis, y1: { ...moneyAxis, position: 'right', grid: { display: false } } },
        },
    }));

    if (cats.length) makeChart(document.getElementById('catChart'), () => ({
        type: 'doughnut',
        data: { labels: cats.map(c => c.name), datasets: [{ data: cats.map(c => c.total), backgroundColor: cats.map(c => c.color), borderWidth: 0, hoverOffset: 6 }] },
        options: { cutout: '74%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ` ${c.label}: ${rupiah(c.raw)}` } } } },
    }));

    makeChart(document.getElementById('histChart'), () => ({
        data: {
            labels: h.map(m => m.month),
            datasets: [
                { type: 'bar', label: 'Pemasukan', data: h.map(m => m.income), backgroundColor: '#10b981cc', borderRadius: 8, maxBarThickness: 26 },
                { type: 'bar', label: 'Pengeluaran', data: h.map(m => m.expense), backgroundColor: '#f43f5ecc', borderRadius: 8, maxBarThickness: 26 },
                { type: 'line', label: 'Profit', data: h.map(m => m.profit), borderColor: '#6366f1', backgroundColor: '#6366f1', tension: .4, pointRadius: 4, pointBackgroundColor: '#fff', pointBorderWidth: 2.5, borderWidth: 2.5 },
            ],
        },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'top', align: 'end' } }, scales: { x: { grid: { display: false } }, y: moneyAxis } },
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/dashboard.blade.php ENDPATH**/ ?>