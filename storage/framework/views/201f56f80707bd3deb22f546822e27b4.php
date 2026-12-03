<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Transaksi','subtitle' => 'Semua pemasukan, pengeluaran & transfer · '.e($period->label()).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Transaksi','subtitle' => 'Semua pemasukan, pengeluaran & transfer · '.e($period->label()).'']); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <?php echo $__env->make('partials.period-filter', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex gap-2">
        <a href="<?php echo e(route('transactions.export', request()->query())); ?>" class="btn-ghost">⬇ Excel</a>
        <a href="<?php echo e(route('receipts.scan')); ?>" class="btn-ghost">🧾 Scan Struk</a>
        <a href="<?php echo e(route('transactions.create')); ?>" class="btn-primary">+ Tambah</a>
    </div>
</div>

<div class="mb-5 grid gap-4 sm:grid-cols-3">
    <div class="card !py-4"><div class="muted text-xs font-semibold uppercase">Pemasukan</div><div class="amount-in mt-1 text-xl font-extrabold"><?php echo e(rupiah($totals['income'] ?? 0)); ?></div></div>
    <div class="card !py-4"><div class="muted text-xs font-semibold uppercase">Pengeluaran</div><div class="amount-out mt-1 text-xl font-extrabold"><?php echo e(rupiah($totals['expense'] ?? 0)); ?></div></div>
    <div class="card !py-4"><div class="muted text-xs font-semibold uppercase">Selisih</div><div class="mt-1 text-xl font-extrabold"><?php echo e(rupiah(($totals['income'] ?? 0) - ($totals['expense'] ?? 0))); ?></div></div>
</div>

<div class="card !p-0">
    <form method="GET" class="grid gap-3 border-b border-theme p-4 md:grid-cols-6">
        <?php $__currentLoopData = ['period', 'date', 'start', 'end']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(request($k)): ?><input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e(request($k)); ?>"><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="relative md:col-span-2">
            <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari deskripsi, referensi, catatan…" class="input pl-9">
            <svg class="muted absolute left-3 top-3 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
        </div>
        <select name="type" class="input" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            <?php $__currentLoopData = \App\Models\Transaction::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('type') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="category_id" class="input" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(request('category_id') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->icon); ?> <?php echo e($c->name); ?> (<?php echo e($c->type === 'income' ? 'masuk' : 'keluar'); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="account_id" class="input" onchange="this.form.submit()">
            <option value="">Semua rekening</option>
            <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>" <?php if(request('account_id') == $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="payment_method" class="input" onchange="this.form.submit()">
            <option value="">Semua metode</option>
            <?php $__currentLoopData = \App\Models\Transaction::PAYMENT_METHODS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('payment_method') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="flex items-center gap-4 md:col-span-6">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="has_attachment" value="1" <?php if(request('has_attachment')): echo 'checked'; endif; ?> onchange="this.form.submit()"> Hanya yang ada bukti 📎</label>
            <?php if(request()->hasAny(['q', 'type', 'category_id', 'account_id', 'payment_method', 'has_attachment'])): ?>
                <a href="<?php echo e(route('transactions.index', $period->query())); ?>" class="text-xs font-semibold text-rose-500">✕ Reset filter</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th>Transaksi</th><th>Tanggal</th><th>Metode</th><th>Bukti</th><th class="text-right">Jumlah</th><th></th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo $__env->make('partials.tx-row', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                    <td class="whitespace-nowrap text-sm"><?php echo e($t->date->translatedFormat('d M Y')); ?></td>
                    <td><span class="badge-slate"><?php echo e($t->payment_method_label); ?></span><?php if($t->reference): ?><div class="muted mt-1 text-[11px]"><?php echo e($t->reference); ?></div><?php endif; ?></td>
                    <td>
                        <?php if($t->attachment_path): ?>
                            <a href="<?php echo e($t->attachment_url); ?>" target="_blank" class="badge-indigo hover:underline">📎 <?php echo e($t->attachment_is_image ? 'Foto' : 'PDF'); ?></a>
                        <?php else: ?><span class="muted text-xs">—</span><?php endif; ?>
                    </td>
                    <td class="whitespace-nowrap text-right font-bold <?php echo e($t->type === 'income' ? 'amount-in' : ($t->type === 'expense' ? 'amount-out' : 'text-sky-500')); ?>"><?php echo e($t->type === 'income' ? '+' : ($t->type === 'expense' ? '−' : '')); ?><?php echo e(rupiah($t->amount)); ?></td>
                    <td class="whitespace-nowrap text-right">
                        <div x-data="{ o: false }" class="relative inline-block" @click.outside="o=false">
                            <button @click="o=!o" class="muted rounded-lg px-2 py-1 hover:bg-slate-500/10">⋯</button>
                            <div x-show="o" x-cloak x-transition class="card absolute right-0 z-10 mt-1 w-40 !p-1.5 text-left text-sm">
                                <a href="<?php echo e(route('transactions.show', $t)); ?>" class="block rounded-lg px-3 py-2 hover:bg-slate-500/10">Detail</a>
                                <a href="<?php echo e(route('transactions.edit', $t)); ?>" class="block rounded-lg px-3 py-2 hover:bg-slate-500/10">Edit</a>
                                <form method="POST" action="<?php echo e(route('transactions.destroy', $t)); ?>" onsubmit="return confirm('Hapus transaksi ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="w-full rounded-lg px-3 py-2 text-left text-rose-500 hover:bg-rose-500/10">Hapus</button></form>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="py-16 text-center"><div class="text-4xl">🗂️</div><div class="mt-2 font-semibold">Tidak ada transaksi</div><div class="muted text-sm">Ubah filter atau periode, atau tambahkan transaksi baru.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="border-t border-theme p-4"><?php echo e($transactions->links()); ?></div>
</div>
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/transactions/index.blade.php ENDPATH**/ ?>