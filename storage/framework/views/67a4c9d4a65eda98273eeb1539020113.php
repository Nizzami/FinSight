<?php if($paginator->hasPages()): ?>
    <nav class="flex items-center justify-between gap-3 text-sm">
        <div class="muted text-xs">Menampilkan <?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?> dari <?php echo e($paginator->total()); ?></div>
        <div class="seg">
            <?php if($paginator->onFirstPage()): ?><span class="px-3 py-1.5 text-xs opacity-40">‹</span><?php else: ?><a href="<?php echo e($paginator->previousPageUrl()); ?>">‹</a><?php endif; ?>
            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?><span class="px-2 py-1.5 text-xs opacity-50">…</span><?php endif; ?>
                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($url); ?>" class="<?php echo e($page == $paginator->currentPage() ? 'on' : ''); ?>"><?php echo e($page); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($paginator->hasMorePages()): ?><a href="<?php echo e($paginator->nextPageUrl()); ?>">›</a><?php else: ?><span class="px-3 py-1.5 text-xs opacity-40">›</span><?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH C:\laragon\www\finance-dashboard\resources\views/partials/pagination.blade.php ENDPATH**/ ?>