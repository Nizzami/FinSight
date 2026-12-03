<?php $editing = $t->exists; ?>
<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => $editing ? 'Edit Transaksi' : 'Transaksi Baru','subtitle' => 'Catat pemasukan, pengeluaran, atau transfer antar rekening']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($editing ? 'Edit Transaksi' : 'Transaksi Baru'),'subtitle' => 'Catat pemasukan, pengeluaran, atau transfer antar rekening']); ?>
<form method="POST" enctype="multipart/form-data" action="<?php echo e($editing ? route('transactions.update', $t) : route('transactions.store')); ?>"
      x-data="{ type: '<?php echo e(old('type', $t->type)); ?>', file: null, preview: null }" class="mx-auto grid max-w-5xl gap-5 lg:grid-cols-3">
    <?php echo csrf_field(); ?> <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <?php if(request('scanned')): ?><input type="hidden" name="scanned_attachment" value="<?php echo e(request('scanned')); ?>"><?php endif; ?>

    <div class="card space-y-5 lg:col-span-2">
        <div class="grid grid-cols-3 gap-2 rounded-2xl bg-slate-500/10 p-1.5">
            <?php $__currentLoopData = ['expense' => ['💸', 'Pengeluaran', 'bg-rose-500'], 'income' => ['💰', 'Pemasukan', 'bg-emerald-500'], 'transfer' => ['⇄', 'Transfer', 'bg-sky-500']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$i, $l, $bg]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="<?php echo e($k); ?>" x-model="type" class="peer sr-only">
                    <div class="rounded-xl py-2.5 text-center text-sm font-semibold transition peer-checked:<?php echo e($bg); ?> peer-checked:text-white peer-checked:shadow-lg" :class="type === '<?php echo e($k); ?>' ? '<?php echo e($bg); ?> text-white shadow-lg' : 'muted'"><?php echo e($i); ?> <?php echo e($l); ?></div>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div x-data="moneyInput('<?php echo e(old('amount', $t->amount)); ?>')">
            <label class="label">Jumlah</label>
            <div class="relative">
                <span class="muted absolute left-4 top-1/2 -translate-y-1/2 text-lg font-bold">Rp</span>
                <input type="text" inputmode="numeric" x-model="display" class="input !py-4 pl-14 text-2xl font-extrabold" placeholder="0" required>
                <input type="hidden" name="amount" :value="raw">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><label class="label">Deskripsi</label><input name="description" value="<?php echo e(old('description', $t->description)); ?>" class="input" required placeholder="mis. Pembayaran invoice klien, Beli ATK…"></div>
            <div><label class="label">Tanggal</label><input type="date" name="date" value="<?php echo e(old('date', optional($t->date)->toDateString() ?? $t->date)); ?>" class="input" required></div>
            <div><label class="label">Metode Pembayaran</label>
                <select name="payment_method" class="input"><?php $__currentLoopData = \App\Models\Transaction::PAYMENT_METHODS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('payment_method', $t->payment_method) === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label" x-text="type === 'transfer' ? 'Dari Rekening' : 'Rekening'">Rekening</label>
                <select name="account_id" class="input" required><?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>" <?php if(old('account_id', $t->account_id) == $a->id): echo 'selected'; endif; ?>><?php echo e($a->icon); ?> <?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div x-show="type === 'transfer'" x-cloak><label class="label">Ke Rekening</label>
                <select name="to_account_id" class="input" :disabled="type !== 'transfer'"><option value="">— pilih —</option><?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>" <?php if(old('to_account_id', $t->to_account_id) == $a->id): echo 'selected'; endif; ?>><?php echo e($a->icon); ?> <?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div x-show="type !== 'transfer'"><label class="label">Kategori</label>
                <select name="category_id" class="input" :disabled="type === 'transfer'">
                    <option value="">Tanpa kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" data-type="<?php echo e($c->type); ?>" x-show="type === '<?php echo e($c->type); ?>'" <?php if(old('category_id', $t->category_id) == $c->id): echo 'selected'; endif; ?>><?php echo e($c->icon); ?> <?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></div>
            <div><label class="label">No. Referensi / Invoice</label><input name="reference" value="<?php echo e(old('reference', $t->reference)); ?>" class="input" placeholder="opsional"></div>
            <div class="sm:col-span-2"><label class="label">Catatan</label><textarea name="notes" rows="3" class="input" placeholder="opsional"><?php echo e(old('notes', $t->notes)); ?></textarea></div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="card">
            <div class="card-title">Bukti Transaksi</div>
            <p class="muted mt-1 text-xs">Nota, invoice, atau bukti transfer (JPG/PNG/PDF, maks 5MB).</p>
            <label class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-theme p-6 text-center transition hover:border-indigo-500 hover:bg-indigo-500/5">
                <input type="file" name="attachment" accept="image/*,application/pdf" class="sr-only" @change="file = $event.target.files[0]; preview = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null">
                <template x-if="preview"><img :src="preview" class="mb-3 max-h-48 rounded-xl object-contain"></template>
                <div class="text-3xl" x-show="!preview">📎</div>
                <div class="mt-2 text-sm font-semibold" x-text="file ? file.name : 'Klik untuk unggah'"></div>
            </label>
            <?php if(request('scanned')): ?>
                <div class="badge-green mt-3">✓ Foto struk hasil scan akan dilampirkan</div>
            <?php endif; ?>
            <?php if($editing && $t->attachment_path): ?>
                <div class="card-flat mt-4 p-3 text-sm">
                    <a href="<?php echo e($t->attachment_url); ?>" target="_blank" class="font-semibold text-indigo-500">📄 <?php echo e($t->attachment_name); ?></a>
                    <label class="mt-2 flex items-center gap-2 text-xs text-rose-500"><input type="checkbox" name="remove_attachment" value="1"> Hapus lampiran</label>
                </div>
            <?php endif; ?>
        </div>
        <div class="card space-y-3">
            <button class="btn-primary w-full !py-3"><?php echo e($editing ? 'Simpan Perubahan' : 'Simpan Transaksi'); ?></button>
            <a href="<?php echo e(url()->previous() === url()->current() ? route('transactions.index') : url()->previous()); ?>" class="btn-ghost w-full">Batal</a>
        </div>
        <div class="card-flat p-4 text-xs muted">💡 Ingin mencatat tagihan rutin? Gunakan <a href="<?php echo e(route('recurring.index')); ?>" class="font-semibold text-indigo-500">Transaksi Berulang</a> agar tercatat otomatis.</div>
    </div>
</form>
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/transactions/form.blade.php ENDPATH**/ ?>