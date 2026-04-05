<?php $__env->startSection('title', 'Bengkel Motor Hendra — Ahlinya Motor Anda'); ?>

<?php $__env->startSection('content'); ?>

    
    <?php echo $__env->make('sections.hero', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('sections.ticker', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('sections.layanan', ['layanan' => $layanan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('sections.keunggulan', ['keunggulan' => $keunggulan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('sections.testimoni', ['testimoni' => $testimoni], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('sections.kontak', ['pilihanLayanan' => $pilihanLayanan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Documents/hendra-motor/resources/views/home.blade.php ENDPATH**/ ?>