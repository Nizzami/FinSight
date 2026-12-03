<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Scan Struk Belanja','subtitle' => 'Foto struk → data transaksi terisi otomatis']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Scan Struk Belanja','subtitle' => 'Foto struk → data transaksi terisi otomatis']); ?>
<div class="mx-auto max-w-6xl" x-data="receiptScanner({ uploadUrl: '<?php echo e(route('receipts.upload')); ?>', parseUrl: '<?php echo e(route('receipts.parse')); ?>', csrf: '<?php echo e(csrf_token()); ?>', defaultAccount: '<?php echo e($accounts->first()?->id); ?>' })">

    <div class="mb-5 flex items-center gap-3">
        <?php $__currentLoopData = ['upload' => '1. Unggah', 'processing' => '2. Baca otomatis', 'review' => '3. Periksa & simpan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center gap-2 text-sm font-semibold" :class="['upload','processing','review'].indexOf(step) >= <?php echo e(array_search($k, ['upload', 'processing', 'review'])); ?> ? 'text-indigo-500' : 'muted'">
                <span class="h-2.5 w-2.5 rounded-full" :class="['upload','processing','review'].indexOf(step) >= <?php echo e(array_search($k, ['upload', 'processing', 'review'])); ?> ? 'bg-indigo-500' : 'bg-slate-400/40'"></span><?php echo e($l); ?>

            </div>
            <?php if (! ($loop->last)): ?><div class="h-px flex-1 bg-slate-400/30"></div><?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div x-show="step === 'upload'" class="card">
        <label @dragover.prevent="drag = true" @dragleave.prevent="drag = false" @drop.prevent="drag = false; handle($event.dataTransfer.files[0])"
               :class="drag ? 'border-indigo-500 bg-indigo-500/5' : 'border-theme'"
               class="flex cursor-pointer flex-col items-center justify-center rounded-3xl border-2 border-dashed px-6 py-20 text-center transition hover:border-indigo-500 hover:bg-indigo-500/5">
            <input type="file" accept="image/*" capture="environment" class="sr-only" @change="handle($event.target.files[0])">
            <div class="grid h-20 w-20 place-items-center rounded-3xl bg-gradient-to-br from-violet-500 to-indigo-500 text-4xl shadow-xl shadow-indigo-500/30">🧾</div>
            <div class="mt-5 text-lg font-bold">Seret foto struk ke sini, atau klik untuk memilih</div>
            <div class="muted mt-1 text-sm">Di HP, kamera akan langsung terbuka. JPG/PNG/WebP, maks 8MB.</div>
            <div class="mt-5 flex flex-wrap justify-center gap-2 text-xs">
                <span class="badge-indigo"><?php echo e($gemini ? '✨ Gemini Vision AI' : '🔤 OCR Tesseract (di browser)'); ?></span>
                <span class="badge-slate">Deteksi merchant, tanggal, total, item & kategori</span>
            </div>
        </label>
        <p x-show="error" x-text="error" class="mt-3 text-sm text-rose-500"></p>
        <div class="mt-5 grid gap-3 text-sm sm:grid-cols-3">
            <div class="card-flat p-4">📸 <b>Foto tegak & terang</b><div class="muted text-xs">Hindari bayangan dan lipatan.</div></div>
            <div class="card-flat p-4">🔍 <b>Seluruh struk terlihat</b><div class="muted text-xs">Pastikan baris TOTAL ikut terfoto.</div></div>
            <div class="card-flat p-4">✍ <b>Selalu bisa dikoreksi</b><div class="muted text-xs">Hasil scan dapat diedit sebelum disimpan.</div></div>
        </div>
    </div>

    <div x-show="step !== 'upload'" x-cloak class="grid gap-5 lg:grid-cols-5">
        <div class="card lg:col-span-2">
            <div class="card-title">Foto Struk</div>
            <div class="relative mt-4 overflow-hidden rounded-2xl border border-theme bg-slate-500/5">
                <img :src="preview" class="max-h-[560px] w-full object-contain">
                <div x-show="step === 'processing'" class="absolute inset-0 grid place-items-center bg-slate-950/55 backdrop-blur-[2px]">
                    <div class="absolute inset-x-0 h-1 animate-[scan_1.8s_ease-in-out_infinite] bg-gradient-to-r from-transparent via-indigo-400 to-transparent shadow-[0_0_20px_#818cf8]"></div>
                    <div class="w-64 text-center text-white">
                        <div class="text-sm font-semibold" x-text="status"></div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/20"><div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-fuchsia-400 transition-all" :style="`width:${progress}%`"></div></div>
                        <div class="mt-1 text-xs text-slate-300" x-text="progress + '%'"></div>
                    </div>
                </div>
            </div>
            <button @click="reset()" class="btn-ghost mt-4 w-full">↺ Scan struk lain</button>
            <details x-show="ocrText" class="mt-3 text-xs"><summary class="muted cursor-pointer">Lihat teks OCR mentah</summary><pre class="card-flat mt-2 max-h-56 overflow-auto whitespace-pre-wrap p-3" x-text="ocrText"></pre></details>
        </div>

        <form x-show="step === 'review'" method="POST" action="<?php echo e(route('transactions.store')); ?>" class="card space-y-4 lg:col-span-3">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="type" value="expense">
            <input type="hidden" name="scanned_attachment" :value="stored">
            <input type="hidden" name="redirect_to" value="<?php echo e(route('transactions.index')); ?>">
            <div class="flex items-center justify-between">
                <div class="card-title">Hasil Scan</div>
                <span class="badge-green" x-show="engine" x-text="engine === 'gemini' ? '✨ Dibaca oleh Gemini AI' : '🔤 Dibaca oleh OCR'"></span>
            </div>
            <p x-show="error" x-text="error" class="rounded-xl bg-rose-500/10 px-3 py-2 text-sm text-rose-500"></p>
            <div x-data="{ get display() { return form.amount ? Number(form.amount).toLocaleString('id-ID') : '' }, set display(v) { form.amount = String(v).replace(/[^\d]/g, '') } }">
                <label class="label">Total</label>
                <div class="relative"><span class="muted absolute left-4 top-1/2 -translate-y-1/2 text-lg font-bold">Rp</span>
                    <input x-model="display" inputmode="numeric" class="input !py-4 pl-14 text-2xl font-extrabold" required></div>
                <input type="hidden" name="amount" :value="form.amount">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><label class="label">Deskripsi</label><input name="description" x-model="form.description" class="input" required></div>
                <div><label class="label">Tanggal</label><input type="date" name="date" x-model="form.date" class="input" required></div>
                <div><label class="label">Kategori</label><select name="category_id" x-model="form.category_id" class="input"><option value="">Tanpa kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->icon); ?> <?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label">Rekening</label><select name="account_id" x-model="form.account_id" class="input"><?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>"><?php echo e($a->icon); ?> <?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label">Metode</label><select name="payment_method" x-model="form.payment_method" class="input"><?php $__currentLoopData = \App\Models\Transaction::PAYMENT_METHODS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            </div>
            <div x-show="items.length">
                <label class="label">Item Terdeteksi (<span x-text="items.length"></span>)</label>
                <div class="card-flat max-h-48 overflow-y-auto divide-theme scrollbar-thin">
                    <template x-for="it in items"><div class="flex justify-between px-3 py-2 text-sm"><span><span x-show="it.qty > 1" x-text="it.qty + '× '"></span><span x-text="it.name"></span></span><b x-text="rupiah(it.price)"></b></div></template>
                </div>
            </div>
            <div><label class="label">Catatan</label><textarea name="notes" x-model="form.notes" rows="3" class="input"></textarea></div>
            <button class="btn-primary w-full !py-3">💾 Simpan sebagai Pengeluaran</button>
            <p class="muted text-center text-xs">Foto struk otomatis dilampirkan sebagai bukti transaksi.</p>
        </form>
    </div>
</div>
<style>@keyframes scan { 0% { top: 0 } 50% { top: calc(100% - 4px) } 100% { top: 0 } }</style>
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
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/receipts/scan.blade.php ENDPATH**/ ?>