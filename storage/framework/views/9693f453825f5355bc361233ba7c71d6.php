<?php $d = $d ?? new \App\Models\Debt(['type' => $tab, 'issue_date' => today(), 'due_date' => today()->addDays(30)]); ?>
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2"><label class="label">Jenis</label>
        <div class="grid grid-cols-2 gap-2">
            <label class="card-flat flex cursor-pointer items-center gap-2 p-3 text-sm has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/10"><input type="radio" name="type" value="receivable" <?php if($d->type === 'receivable'): echo 'checked'; endif; ?>> 📥 Piutang (klien berutang)</label>
            <label class="card-flat flex cursor-pointer items-center gap-2 p-3 text-sm has-[:checked]:border-rose-500 has-[:checked]:bg-rose-500/10"><input type="radio" name="type" value="payable" <?php if($d->type === 'payable'): echo 'checked'; endif; ?>> 📤 Utang (kita berutang)</label>
        </div></div>
    <div><label class="label">Nama Klien / Vendor</label><input name="contact_name" value="<?php echo e($d->contact_name); ?>" class="input" required></div>
    <div><label class="label">No. Invoice / PO</label><input name="invoice_number" value="<?php echo e($d->invoice_number); ?>" class="input"></div>
    <div class="sm:col-span-2"><label class="label">Keterangan</label><input name="description" value="<?php echo e($d->description); ?>" class="input"></div>
    <div><label class="label">Jumlah Tagihan</label><input type="number" step="any" name="amount" value="<?php echo e($d->amount); ?>" class="input" required></div>
    <div><label class="label">Lampiran Invoice</label><input type="file" name="attachment" accept="image/*,application/pdf" class="input !py-2 text-xs"></div>
    <div><label class="label">Tanggal Terbit</label><input type="date" name="issue_date" value="<?php echo e($d->issue_date?->toDateString()); ?>" class="input" required></div>
    <div><label class="label">Jatuh Tempo</label><input type="date" name="due_date" value="<?php echo e($d->due_date?->toDateString()); ?>" class="input" required></div>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/debts/_form.blade.php ENDPATH**/ ?>