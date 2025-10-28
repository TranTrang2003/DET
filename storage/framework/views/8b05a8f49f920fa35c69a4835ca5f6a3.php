<div class="position-relative" id="notification-bell" data-count="<?php echo e($count); ?>">
    <i class="fas fa-bell fa-lg"></i>
    <?php if($count > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?php echo e($count > 9 ? '9+' : $count); ?>

        </span>
    <?php endif; ?>
</div><?php /**PATH C:\xampp\htdocs\DET\resources\views/components/thongbao-uv.blade.php ENDPATH**/ ?>