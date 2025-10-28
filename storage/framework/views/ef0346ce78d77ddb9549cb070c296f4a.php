<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('tieu_de'); ?> - Công Ty Dệt May </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('trang_chu')); ?>">
                <i class="fas fa-building me-2"></i>Chào mừng bạn !!!
            </a>
            <div class="ms-auto">
                <a href="<?php echo e(route('dang_nhap')); ?>" class="btn btn-outline-light me-2">
                    <i class="fas fa-sign-in-alt me-1"></i> Đăng Nhập
                </a>
                <a href="<?php echo e(route('dang_ky')); ?>" class="btn btn-light">
                    <i class="fas fa-user-plus me-1"></i> Đăng Ký
                </a>
            </div>
        </div>
    </nav>

    <?php echo $__env->yieldContent('noi_dung'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('js/main.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/layouts/app.blade.php ENDPATH**/ ?>