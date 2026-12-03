<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Dashboard'); ?> · <?php echo e(config('app.name')); ?></title>
    <script>
        try { const t = localStorage.getItem('theme'); if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); } catch (e) {}
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen font-sans antialiased" x-data="{ sidebar: false }">
<?php
    $nav = [
        'Utama' => [
            ['dashboard', 'Overview', 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z'],
            ['transactions.index', 'Transaksi', 'M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4'],
            ['receipts.scan', 'Scan Struk', 'M4 7V5a1 1 0 011-1h2M4 17v2a1 1 0 001 1h2m10-16h2a1 1 0 011 1v2m0 10v2a1 1 0 01-1 1h-2M7 12h10'],
            ['cashflow', 'Cash Flow', 'M3 17l6-6 4 4 8-8M14 7h7v7'],
            ['categories.index', 'Kategori', 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z'],
        ],
        'Perencanaan' => [
            ['budgets.index', 'Budgeting', 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
            ['goals.index', 'Target Keuangan', 'M12 8v8m-4-4h8M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['debts.index', 'Utang & Piutang', 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
            ['recurring.index', 'Transaksi Berulang', 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
        ],
        'Analisis' => [
            ['assistant.index', 'AI Assistant', 'M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5'],
            ['reports.index', 'Laporan', 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['accounts.index', 'Rekening', 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ['alerts.index', 'Notifikasi', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
        ],
    ];
?>


<div x-show="sidebar" x-cloak @click="sidebar=false" class="fixed inset-0 z-30 bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>
<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-[#0b1020] transition-transform duration-300 lg:translate-x-0">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(600px_300px_at_0%_0%,rgba(99,102,241,.25),transparent),radial-gradient(400px_300px_at_100%_100%,rgba(16,185,129,.10),transparent)]"></div>
    <div class="relative flex h-16 items-center gap-3 px-5">
        <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/></svg>
        </div>
        <div>
            <div class="text-[15px] font-extrabold tracking-tight text-white"><?php echo e(config('app.name')); ?></div>
            <div class="max-w-[150px] truncate text-[11px] text-slate-400"><?php echo e(auth()->user()->company_name ?? 'Financial Dashboard'); ?></div>
        </div>
    </div>
    <nav class="scrollbar-thin relative flex-1 overflow-y-auto px-3 pb-6">
        <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="nav-group"><?php echo e($group); ?></div>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $active = request()->routeIs($route) || request()->routeIs(\Illuminate\Support\Str::before($route, '.').'.*') && $route !== 'dashboard'; ?>
                <a href="<?php echo e(route($route)); ?>" class="nav-link <?php echo e($active ? 'active' : ''); ?>">
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($icon); ?>"/></svg>
                    <span class="flex-1"><?php echo e($label); ?></span>
                    <?php if($route === 'alerts.index' && ($unreadCount ?? 0)): ?>
                        <span class="rounded-full bg-rose-500 px-1.5 text-[10px] font-bold text-white"><?php echo e($unreadCount); ?></span>
                    <?php elseif($route === 'assistant.index'): ?>
                        <span class="rounded-md bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-1.5 py-px text-[9px] font-bold text-white">AI</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
    <div class="relative m-3 rounded-2xl border border-white/10 bg-white/5 p-3">
        <div class="flex items-center gap-3">
            <div class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-emerald-400 to-cyan-500 text-sm font-bold text-white"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
            <div class="min-w-0 flex-1">
                <div class="truncate text-sm font-semibold text-white"><?php echo e(auth()->user()->name); ?></div>
                <div class="truncate text-[11px] text-slate-400"><?php echo e(auth()->user()->email); ?></div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                <button title="Keluar" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button>
            </form>
        </div>
    </div>
</aside>

<div class="lg:pl-64">
    
    <header class="sticky top-0 z-20 border-b border-theme backdrop-blur-xl" style="background: color-mix(in srgb, var(--bg) 82%, transparent)">
        <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
            <button @click="sidebar=true" class="btn-ghost !p-2 lg:hidden"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-lg font-bold tracking-tight sm:text-xl"><?php echo e($title ?? 'Dashboard'); ?></h1>
                <?php if(isset($subtitle)): ?><p class="muted hidden truncate text-xs sm:block"><?php echo e($subtitle); ?></p><?php endif; ?>
            </div>

            <a href="<?php echo e(route('transactions.create')); ?>" class="btn-primary hidden !py-2 sm:inline-flex">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Transaksi
            </a>

            <button @click="$store.theme.toggle()" class="btn-ghost !p-2.5" title="Ganti tema">
                <svg x-show="!$store.theme.dark" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg x-show="$store.theme.dark" x-cloak class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>

            <div class="relative" x-data="{ open: false }" @click.outside="open=false">
                <button @click="open=!open" class="btn-ghost relative !p-2.5" title="Notifikasi">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <?php if($unreadCount ?? 0): ?>
                        <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-[var(--bg)]"><?php echo e($unreadCount > 9 ? '9+' : $unreadCount); ?></span>
                    <?php endif; ?>
                </button>
                <div x-show="open" x-cloak x-transition class="card absolute right-0 mt-2 w-[min(92vw,380px)] !p-0">
                    <div class="flex items-center justify-between border-b border-theme px-4 py-3">
                        <span class="font-semibold">Financial Alert</span>
                        <form method="POST" action="<?php echo e(route('alerts.readAll')); ?>"><?php echo csrf_field(); ?><button class="text-xs font-semibold text-indigo-500 hover:underline">Tandai dibaca</button></form>
                    </div>
                    <div class="divide-theme max-h-96 overflow-y-auto scrollbar-thin">
                        <?php $__empty_1 = true; $__currentLoopData = $unreadAlerts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('alerts.read', $a)); ?>" class="flex gap-3 px-4 py-3 hover:bg-indigo-500/5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full <?php echo e(['danger' => 'bg-rose-500', 'warning' => 'bg-amber-500', 'info' => 'bg-sky-500'][$a->level] ?? 'bg-slate-400'); ?>"></span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold leading-snug"><?php echo e($a->title); ?></div>
                                    <div class="muted mt-0.5 line-clamp-2 text-xs"><?php echo e($a->message); ?></div>
                                    <div class="muted mt-1 text-[10px]"><?php echo e($a->created_at->diffForHumans()); ?></div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="muted px-4 py-10 text-center text-sm">🎉 Tidak ada notifikasi baru</div>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo e(route('alerts.index')); ?>" class="block border-t border-theme py-2.5 text-center text-xs font-semibold text-indigo-500 hover:bg-indigo-500/5">Lihat semua</a>
                </div>
            </div>
        </div>
    </header>

    <main class="px-4 py-6 sm:px-6 lg:px-8">
        <?php if(session('success')): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" x-transition class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span class="flex-1"><?php echo e(session('success')); ?></span>
                <button @click="show=false" class="opacity-60 hover:opacity-100">✕</button>
            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-700 dark:text-rose-300">
                <div class="font-semibold">Periksa kembali isian Anda:</div>
                <ul class="ml-5 mt-1 list-disc"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <?php echo e($slot); ?>

    </main>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/layouts/app.blade.php ENDPATH**/ ?>