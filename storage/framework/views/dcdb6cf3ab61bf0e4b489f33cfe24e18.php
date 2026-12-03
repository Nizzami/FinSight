<?php $g = $g ?? new \App\Models\Goal(['type' => 'savings', 'color' => '#10b981']); ?>
<div class="grid gap-4 sm:grid-cols-2" x-data="{ type: '<?php echo e($g->type); ?>' }">
    <div class="sm:col-span-2"><label class="label">Jenis Target</label>
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
            <?php $__currentLoopData = \App\Models\Goal::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="card-flat cursor-pointer p-3 text-center text-xs font-semibold has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-500/10"><input type="radio" name="type" value="<?php echo e($k); ?>" x-model="type" class="sr-only" <?php if($g->type === $k): echo 'checked'; endif; ?>><div class="text-xl"><?php echo e($t['icon']); ?></div><?php echo e($t['label']); ?></label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div></div>
    <div class="sm:col-span-2"><label class="label">Nama Target</label><input name="name" value="<?php echo e($g->name); ?>" class="input" required placeholder="mis. Dana darurat 6 bulan"></div>
    <div><label class="label">Nominal Target</label><input type="number" step="any" name="target_amount" value="<?php echo e($g->target_amount); ?>" class="input" required></div>
    <div><label class="label">Tenggat</label><input type="date" name="deadline" value="<?php echo e($g->deadline?->toDateString()); ?>" class="input"></div>
    <div x-show="type !== 'profit'"><label class="label">Hubungkan Rekening</label><select name="account_id" class="input"><option value="">— lacak manual —</option><?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>" <?php if($g->account_id == $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div x-show="type !== 'profit'"><label class="label">Dana Terkumpul (manual)</label><input type="number" step="any" name="current_amount" value="<?php echo e($g->current_amount); ?>" class="input"></div>
    <div x-show="type === 'profit'" class="card-flat p-3 text-xs sm:col-span-2">🎯 Progres target profit dihitung otomatis dari laba bersih tahun berjalan.</div>
    <div><label class="label">Warna</label><input type="color" name="color" value="<?php echo e($g->color); ?>" class="input h-[42px] !p-1"></div>
    <div class="sm:col-span-2"><label class="label">Catatan</label><textarea name="notes" rows="2" class="input"><?php echo e($g->notes); ?></textarea></div>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/goals/_form.blade.php ENDPATH**/ ?>