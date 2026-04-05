<section class="services" id="layanan">
    <div class="services-header">
        <div>
            <p class="section-tag">✦ Apa yang kami kerjakan</p>
            <h2 class="section-title">LAYANAN <span>UNGGULAN</span></h2>
        </div>
        <p class="section-desc">
            Dari servis ringan hingga overhaul besar, semua dikerjakan oleh
            teknisi profesional dengan peralatan modern dan spare part berkualitas.
        </p>
    </div>

    <div class="services-grid">
        <?php $__currentLoopData = $layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="service-card">
            <div class="service-icon"><?php echo e($item['icon']); ?></div>
            <h3 class="service-name"><?php echo e($item['nama']); ?></h3>
            <p class="service-desc"><?php echo e($item['desc']); ?></p>
            <span class="service-price"><?php echo e($item['harga']); ?></span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php /**PATH /Users/macbook/Documents/hendra-motor/resources/views/sections/layanan.blade.php ENDPATH**/ ?>