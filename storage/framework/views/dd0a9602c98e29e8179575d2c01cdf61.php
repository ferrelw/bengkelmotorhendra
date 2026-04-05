<?php
$items = ['SERVIS BERKALA', 'GANTI OLI MESIN', 'TUNE-UP', 'BORE UP MESIN', 'GANTI KAMPAS REM', 'PERBAIKAN KELISTRIKAN', 'SPAREPART ORIGINAL', 'SERVICE CVT'];
?>

<div class="ticker" aria-hidden="true">
    <div class="ticker-track">
        <?php $__currentLoopData = array_merge($items, $items); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="ticker-item"><?php echo e($item); ?> <span class="sep">✦</span></span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php /**PATH C:\code\hendra-motor\resources\views/sections/ticker.blade.php ENDPATH**/ ?>