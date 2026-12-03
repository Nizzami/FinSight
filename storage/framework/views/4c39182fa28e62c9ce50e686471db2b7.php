<?php
    use App\Services\Period;
    $shift = function (int $dir) use ($period) {
        $d = $period->start->copy();
        $d = match ($period->type) { 'daily' => $d->addDays($dir), 'weekly' => $d->addWeeks($dir), 'yearly' => $d->addYears($dir), default => $d->addMonthsNoOverflow($dir) };
        return request()->fullUrlWithQuery(['period' => $period->type, 'date' => $d->toDateString(), 'start' => null, 'end' => null, 'page' => null]);
    };
?>
<div x-data="{ custom: <?php echo e($period->type === 'custom' ? 'true' : 'false'); ?> }" class="flex flex-wrap items-center gap-2">
    <div class="seg">
        <?php $__currentLoopData = Period::OPTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($k === 'custom'): ?>
                <button type="button" @click="custom = !custom" class="<?php echo e($period->type === 'custom' ? 'on' : ''); ?>"><?php echo e($label); ?></button>
            <?php else: ?>
                <a href="<?php echo e(request()->fullUrlWithQuery(['period' => $k, 'date' => null, 'start' => null, 'end' => null, 'page' => null])); ?>" class="<?php echo e($period->type === $k ? 'on' : ''); ?>"><?php echo e($label); ?></a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($period->type !== 'custom'): ?>
        <div class="seg items-center">
            <a href="<?php echo e($shift(-1)); ?>" title="Sebelumnya">‹</a>
            <span class="px-2 text-xs font-semibold"><?php echo e($period->label()); ?></span>
            <a href="<?php echo e($shift(1)); ?>" title="Berikutnya">›</a>
        </div>
    <?php else: ?>
        <span class="badge-indigo !py-1.5"><?php echo e($period->label()); ?></span>
    <?php endif; ?>
    <form x-show="custom" x-cloak method="GET" class="flex flex-wrap items-center gap-2">
        <?php $__currentLoopData = request()->except(['period', 'start', 'end', 'date', 'page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($v)): ?><input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>"><?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <input type="hidden" name="period" value="custom">
        <input type="date" name="start" value="<?php echo e($period->start->toDateString()); ?>" class="input !w-auto !py-1.5 text-xs">
        <span class="muted text-xs">s/d</span>
        <input type="date" name="end" value="<?php echo e($period->end->toDateString()); ?>" class="input !w-auto !py-1.5 text-xs">
        <button class="btn-primary btn-sm">Terapkan</button>
    </form>
</div>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/partials/period-filter.blade.php ENDPATH**/ ?>