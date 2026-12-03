<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Utang & Piutang','subtitle' => 'Pantau tagihan klien, utang perusahaan, jatuh tempo & status pembayaran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Utang & Piutang','subtitle' => 'Pantau tagihan klien, utang perusahaan, jatuh tempo & status pembayaran']); ?>
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Piutang Belum Tertagih','value' => rupiah($summary['receivable']),'tone' => 'green','icon' => '📥','hint' => 'Telat: '.rupiah($summary['overdue_receivable'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Piutang Belum Tertagih','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['receivable'])),'tone' => 'green','icon' => '📥','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Telat: '.rupiah($summary['overdue_receivable']))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Utang Belum Dibayar','value' => rupiah($summary['payable']),'tone' => 'red','icon' => '📤','hint' => 'Telat: '.rupiah($summary['overdue_payable'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Utang Belum Dibayar','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['payable'])),'tone' => 'red','icon' => '📤','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Telat: '.rupiah($summary['overdue_payable']))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Posisi Bersih','value' => rupiah($summary['receivable'] - $summary['payable']),'tone' => 'indigo','icon' => '⚖','hint' => 'Piutang − utang']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Posisi Bersih','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['receivable'] - $summary['payable'])),'tone' => 'indigo','icon' => '⚖','hint' => 'Piutang − utang']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Jatuh Tempo ≤ 14 Hari','value' => $summary['upcoming']->count().' tagihan','tone' => 'amber','icon' => '⏰','hint' => rupiah($summary['upcoming']->sum('remaining'))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Jatuh Tempo ≤ 14 Hari','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($summary['upcoming']->count().' tagihan'),'tone' => 'amber','icon' => '⏰','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(rupiah($summary['upcoming']->sum('remaining')))]); ?>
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

<div class="mt-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
        <div class="seg">
            <a href="<?php echo e(route('debts.index', ['tab' => 'receivable'])); ?>" class="<?php echo e($tab === 'receivable' ? 'on' : ''); ?>">📥 Piutang</a>
            <a href="<?php echo e(route('debts.index', ['tab' => 'payable'])); ?>" class="<?php echo e($tab === 'payable' ? 'on' : ''); ?>">📤 Utang</a>
        </div>
        <div class="seg">
            <?php $__currentLoopData = ['' => 'Semua', 'overdue' => 'Jatuh Tempo', 'unpaid' => 'Belum Dibayar', 'partial' => 'Sebagian', 'paid' => 'Lunas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('debts.index', ['tab' => $tab, 'status' => $k ?: null])); ?>" class="<?php echo e(($status ?? '') === $k ? 'on' : ''); ?>"><?php echo e($l); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <button @click="$dispatch('open-modal', 'debt-new')" class="btn-primary">+ Catat <?php echo e($tab === 'receivable' ? 'Piutang' : 'Utang'); ?></button>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-4">
    <div class="space-y-3 xl:col-span-3">
        <?php $__empty_1 = true; $__currentLoopData = $debts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $badge = ['paid' => 'badge-green', 'overdue' => 'badge-red', 'partial' => 'badge-amber', 'unpaid' => 'badge-slate'][$d->status];
                $pct = $d->amount > 0 ? round($d->paid_amount / $d->amount * 100) : 0;
            ?>
            <div class="card !p-4" x-data="{ open: false }">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl text-xs font-extrabold <?php echo e($d->type === 'receivable' ? 'bg-emerald-500/12 text-emerald-500' : 'bg-rose-500/12 text-rose-500'); ?>"><?php echo e(strtoupper(substr($d->contact_name, 0, 2))); ?></div>
                    <div class="min-w-[180px] flex-1">
                        <div class="flex flex-wrap items-center gap-2"><span class="font-bold"><?php echo e($d->contact_name); ?></span><span class="<?php echo e($badge); ?>"><?php echo e($d->status_label); ?></span><?php if($d->attachment_path): ?><a href="<?php echo e(route('attachments.show', ['type' => 'debt', 'id' => $d->id])); ?>" target="_blank" class="badge-indigo">📎 Invoice</a><?php endif; ?></div>
                        <div class="muted text-xs"><?php echo e($d->invoice_number ? $d->invoice_number.' · ' : ''); ?><?php echo e($d->description); ?></div>
                        <div class="mt-2 flex items-center gap-3"><div class="progress max-w-xs"><div class="<?php echo e($d->status === 'paid' ? 'bg-emerald-500' : 'bg-indigo-500'); ?>" style="width: <?php echo e($pct); ?>%"></div></div><span class="muted text-[11px]"><?php echo e($pct); ?>% terbayar</span></div>
                    </div>
                    <div class="text-sm">
                        <div class="muted text-[11px] uppercase">Jatuh tempo</div>
                        <div class="font-semibold"><?php echo e($d->due_date->translatedFormat('d M Y')); ?></div>
                        <?php if($d->status !== 'paid'): ?><div class="text-[11px] font-semibold <?php echo e($d->days_to_due < 0 ? 'text-rose-500' : ($d->days_to_due <= 7 ? 'text-amber-500' : 'muted')); ?>"><?php echo e($d->days_to_due < 0 ? 'telat '.abs($d->days_to_due).' hari' : ($d->days_to_due === 0 ? 'hari ini' : $d->days_to_due.' hari lagi')); ?></div><?php endif; ?>
                    </div>
                    <div class="w-36 text-right">
                        <div class="muted text-[11px] uppercase">Sisa</div>
                        <div class="text-lg font-extrabold"><?php echo e(rupiah($d->remaining)); ?></div>
                        <div class="muted text-[11px]">dari <?php echo e(rupiah($d->amount)); ?></div>
                    </div>
                    <div class="flex gap-1.5">
                        <?php if($d->remaining > 0): ?><button @click="$dispatch('open-modal', 'pay-<?php echo e($d->id); ?>')" class="btn-success btn-sm"><?php echo e($d->type === 'receivable' ? 'Terima' : 'Bayar'); ?></button><?php endif; ?>
                        <button @click="open = !open" class="btn-ghost btn-sm">Riwayat</button>
                        <button @click="$dispatch('open-modal', 'debt-<?php echo e($d->id); ?>')" class="btn-ghost btn-sm">✎</button>
                        <form method="POST" action="<?php echo e(route('debts.destroy', $d)); ?>" onsubmit="return confirm('Hapus data ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
                    </div>
                </div>
                <div x-show="open" x-cloak class="mt-4 border-t border-theme pt-3">
                    <?php $__empty_2 = true; $__currentLoopData = $d->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                        <div class="flex justify-between py-1.5 text-sm"><span><?php echo e($p->date->translatedFormat('d M Y')); ?> · <?php echo e($p->account->name ?? '-'); ?> <span class="muted"><?php echo e($p->notes); ?></span></span><b class="amount-in"><?php echo e(rupiah($p->amount)); ?></b></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?><div class="muted text-sm">Belum ada pembayaran.</div><?php endif; ?>
                </div>
            </div>
            <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'pay-'.e($d->id).'','title' => ''.e($d->type === 'receivable' ? 'Terima Pembayaran dari' : 'Bayar Utang ke').' '.e($d->contact_name).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'pay-'.e($d->id).'','title' => ''.e($d->type === 'receivable' ? 'Terima Pembayaran dari' : 'Bayar Utang ke').' '.e($d->contact_name).'']); ?>
                <form method="POST" action="<?php echo e(route('debts.pay', $d)); ?>" class="space-y-4"><?php echo csrf_field(); ?>
                    <div class="card-flat p-3 text-sm">Sisa tagihan: <b><?php echo e(rupiah($d->remaining)); ?></b></div>
                    <div><label class="label">Jumlah</label><input type="number" step="any" name="amount" value="<?php echo e($d->remaining); ?>" max="<?php echo e($d->remaining); ?>" class="input" required></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="label">Tanggal</label><input type="date" name="date" value="<?php echo e(today()->toDateString()); ?>" class="input" required></div>
                        <div><label class="label"><?php echo e($d->type === 'receivable' ? 'Masuk ke' : 'Dibayar dari'); ?></label><select name="account_id" class="input"><?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>"><?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    </div>
                    <div><label class="label">Catatan</label><input name="notes" class="input"></div>
                    <p class="muted text-xs">Transaksi <?php echo e($d->type === 'receivable' ? 'pemasukan' : 'pengeluaran'); ?> akan dibuat otomatis di rekening terpilih.</p>
                    <button class="btn-success w-full">Simpan Pembayaran</button>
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
            <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'debt-'.e($d->id).'','title' => 'Edit '.e($d->type_label).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'debt-'.e($d->id).'','title' => 'Edit '.e($d->type_label).'']); ?>
                <form method="POST" action="<?php echo e(route('debts.update', $d)); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('debts._form', ['d' => $d], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Simpan</button></form>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card py-16 text-center"><div class="text-4xl">🤝</div><div class="mt-2 font-semibold">Tidak ada data</div></div>
        <?php endif; ?>
    </div>
    <div class="card h-fit">
        <div class="card-title">Aging <?php echo e($tab === 'receivable' ? 'Piutang' : 'Utang'); ?></div>
        <div class="muted text-xs">Umur tagihan berdasarkan keterlambatan</div>
        <div class="mt-4 h-56"><canvas id="aging"></canvas></div>
        <div class="mt-4 space-y-2 text-sm">
            <?php $__currentLoopData = $aging; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="flex justify-between"><span class="muted"><?php echo e($k); ?></span><b><?php echo e(rupiah($v, true)); ?></b></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'debt-new','title' => 'Catat Utang / Piutang']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'debt-new','title' => 'Catat Utang / Piutang']); ?>
    <form method="POST" action="<?php echo e(route('debts.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php echo $__env->make('debts._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="btn-primary mt-5 w-full">Simpan</button></form>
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
    const a = <?php echo json_encode($aging, 15, 512) ?>;
    makeChart(document.getElementById('aging'), () => ({
        type: 'bar',
        data: { labels: Object.keys(a), datasets: [{ label: 'Nilai', data: Object.values(a), backgroundColor: ['#10b981', '#f59e0b', '#f97316', '#ef4444', '#991b1b'], borderRadius: 8 }] },
        options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: moneyAxis, y: { grid: { display: false } } } },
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/debts/index.blade.php ENDPATH**/ ?>