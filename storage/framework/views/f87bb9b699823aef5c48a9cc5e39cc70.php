<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'Masuk']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => 'Masuk']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title); ?> · <?php echo e(config('app.name')); ?></title>
    <script>try { const t = localStorage.getItem('theme'); if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); } catch (e) {}</script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen font-sans antialiased">
<div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-[#0b1020] p-12 text-white lg:flex lg:flex-col">
        <div class="absolute inset-0 bg-[radial-gradient(700px_400px_at_10%_10%,rgba(99,102,241,.45),transparent),radial-gradient(600px_400px_at_90%_90%,rgba(16,185,129,.25),transparent)]"></div>
        <div class="relative flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/></svg></div>
            <span class="text-xl font-extrabold"><?php echo e(config('app.name')); ?></span>
        </div>
        <div class="relative mt-auto max-w-md">
            <h2 class="text-4xl font-extrabold leading-tight tracking-tight">Kendalikan keuangan bisnis dengan <span class="bg-gradient-to-r from-indigo-300 to-emerald-300 bg-clip-text text-transparent">insight berbasis AI.</span></h2>
            <p class="mt-4 text-slate-300">Cash flow real-time, anggaran cerdas, deteksi anomali, laporan siap ekspor — semua dalam satu dashboard.</p>
            <div class="mt-10 grid grid-cols-3 gap-4">
                <?php $__currentLoopData = [['📊', 'Cash Flow'], ['🤖', 'AI Insight'], ['🧾', 'Scan Struk']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$i, $l]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur"><div class="text-2xl"><?php echo e($i); ?></div><div class="mt-2 text-sm font-semibold"><?php echo e($l); ?></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <div class="flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-sm"><?php echo e($slot); ?></div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/components/guest-layout.blade.php ENDPATH**/ ?>