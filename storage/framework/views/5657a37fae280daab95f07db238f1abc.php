<?php $a = $a ?? new \App\Models\Account(['type' => 'bank', 'color' => '#6366f1', 'is_active' => true]); ?>
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2"><label class="label">Nama Rekening</label><input name="name" value="<?php echo e($a->name); ?>" class="input" required placeholder="mis. BCA Operasional"></div>
    <div><label class="label">Jenis</label><select name="type" class="input"><?php $__currentLoopData = \App\Models\Account::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($a->type === $k): echo 'selected'; endif; ?>><?php echo e(\App\Models\Account::ICONS[$k]); ?> <?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div><label class="label">Institusi</label><input name="institution" value="<?php echo e($a->institution); ?>" class="input" placeholder="BCA, GoPay, …"></div>
    <div><label class="label">No. Rekening</label><input name="account_number" value="<?php echo e($a->account_number); ?>" class="input" placeholder="opsional"></div>
    <div><label class="label">Warna</label><input type="color" name="color" value="<?php echo e($a->color); ?>" class="input h-[42px] !p-1"></div>
    <div><label class="label">Saldo Awal</label><input type="number" step="any" name="opening_balance" value="<?php echo e($a->opening_balance + 0); ?>" class="input"></div>
    <div><label class="label">Alert Saldo Minimum</label><input type="number" step="any" name="low_balance_threshold" value="<?php echo e($a->low_balance_threshold); ?>" class="input" placeholder="opsional"></div>
    <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" <?php if($a->is_active): echo 'checked'; endif; ?>> Rekening aktif</label>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/accounts/_form.blade.php ENDPATH**/ ?>