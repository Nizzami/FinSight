
<?php
    $sign = $t->type === 'income' ? '+' : ($t->type === 'expense' ? '-' : '');
    $cls = $t->type === 'income' ? 'amount-in' : ($t->type === 'expense' ? 'amount-out' : 'text-sky-500');
    $color = $t->type === 'transfer' ? '#0ea5e9' : ($t->category->color ?? '#94a3b8');
?>
<div class="flex min-w-0 items-center gap-3">
    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-base" style="background: <?php echo e($color); ?>1f; color: <?php echo e($color); ?>"><?php echo e($t->type === 'transfer' ? '⇄' : ($t->category->icon ?? '•')); ?></div>
    <div class="min-w-0">
        <a href="<?php echo e(route('transactions.show', $t)); ?>" class="block truncate font-semibold hover:text-indigo-500"><?php echo e($t->description); ?></a>
        <div class="muted truncate text-xs">
            <?php echo e($t->type === 'transfer' ? $t->account->name.' → '.($t->toAccount->name ?? '?') : ($t->category->name ?? 'Tanpa kategori').' · '.$t->account->name); ?>

            <?php if($t->attachment_path): ?> · 📎 <?php endif; ?>
            <?php if($t->recurring_transaction_id): ?> · 🔁 <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/partials/tx-row.blade.php ENDPATH**/ ?>